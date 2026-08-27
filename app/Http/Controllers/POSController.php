<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\Medicine;
use App\Models\Customer;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class POSController extends Controller
{
    public function index()
    {
        $customers = Customer::orderBy('name')->get();
        $setting   = Setting::get();
        $fastMovingMedicines = Medicine::active()
            ->notExpired()
            ->where('quantity', '>', 0)
            ->with('category')
            ->orderByDesc('quantity')
            ->take(12)
            ->get(['id', 'name', 'generic_name', 'barcode', 'rack_number', 'batch_no', 'sale_price', 'quantity', 'unit', 'category_id', 'manufacturer_name']);
        return view('pos.index', compact('customers', 'setting', 'fastMovingMedicines'));
    }

    /**
     * Live search for POS - returns JSON (supports Brand, Generic Name, Barcode & Rack)
     */
    public function search(Request $request)
    {
        $q = trim($request->get('q', ''));
        $generic = trim($request->get('generic', ''));

        $query = Medicine::active()
            ->notExpired()
            ->where('quantity', '>', 0);

        if ($generic !== '') {
            $query->where('generic_name', 'like', '%' . $generic . '%');
        } elseif ($q !== '') {
            $query->where(function ($sub) use ($q) {
                $sub->where('name', 'like', '%' . $q . '%')
                    ->orWhere('generic_name', 'like', '%' . $q . '%')
                    ->orWhere('barcode', 'like', '%' . $q . '%')
                    ->orWhere('rack_number', 'like', '%' . $q . '%')
                    ->orWhere('batch_no', 'like', '%' . $q . '%')
                    ->orWhere('manufacturer_name', 'like', '%' . $q . '%')
                    ->orWhere('description', 'like', '%' . $q . '%');
            });
        }

        $medicines = $query->with('category')
            ->take(30)
            ->get(['id', 'name', 'generic_name', 'barcode', 'rack_number', 'batch_no', 'sale_price', 'quantity', 'unit', 'category_id', 'manufacturer_name']);

        return response()->json($medicines);
    }

    /**
     * Process and save a sale
     */
    public function store(Request $request)
    {
        $request->validate([
            'items'              => 'required|array|min:1',
            'items.*.medicine_id'=> 'required|exists:medicines,id',
            'items.*.quantity'   => 'required|integer|min:1',
            'discount'           => 'nullable|numeric|min:0',
            'paid_amount'        => 'required|numeric|min:0',
            'payment_method'     => 'required|in:cash,card,credit',
            'customer_id'        => 'nullable|exists:customers,id',
        ]);

        DB::beginTransaction();
        try {
            $setting  = Setting::get();
            $subtotal = 0;
            $itemsToProcess = [];

            // Secure server-side validation & price calculation with row lock
            foreach ($request->items as $itemData) {
                $medicine = Medicine::where('id', $itemData['medicine_id'])->lockForUpdate()->first();
                if (!$medicine || $medicine->status !== 'active') {
                    DB::rollBack();
                    return back()->with('error', "Medicine not found or inactive.");
                }
                if ($medicine->is_expired) {
                    DB::rollBack();
                    return back()->with('error', "Medicine '{$medicine->name}' is expired and cannot be sold.");
                }
                if ($medicine->quantity < $itemData['quantity']) {
                    DB::rollBack();
                    return back()->with('error', "Insufficient stock for '{$medicine->name}'. Available: {$medicine->quantity} {$medicine->unit}.");
                }

                $itemPrice = $medicine->sale_price; // Always trust DB price over client input
                $itemSubtotal = $itemData['quantity'] * $itemPrice;
                $subtotal += $itemSubtotal;

                $itemsToProcess[] = [
                    'medicine'   => $medicine,
                    'quantity'   => $itemData['quantity'],
                    'sale_price' => $itemPrice,
                    'subtotal'   => $itemSubtotal,
                ];
            }

            // Strictly enforce Super Admin fixed default discount percentage from Settings
            $discountRate = (float)($setting->default_discount ?? 0);
            $discount     = round($subtotal * ($discountRate / 100));

            $taxRate    = (float)($setting->tax ?? 0);
            $taxAmount  = round(($subtotal - $discount) * ($taxRate / 100));
            $grandTotal = max(0, $subtotal - $discount + $taxAmount);

            $paidAmount = (float)$request->paid_amount;
            if ($request->payment_method === 'credit') {
                $paidAmount = 0;
            }
            $dueAmount = max(0, $grandTotal - $paidAmount);

            // BUG-02 FIX: Invoice number ab lock ke saath generate hota hai — race condition khatam
            $todayCount = Sale::whereDate('created_at', today())->lockForUpdate()->count();
            $invoiceNo  = $setting->invoice_prefix . '-' . date('Ymd') . '-' . str_pad($todayCount + 1, 4, '0', STR_PAD_LEFT);

            $customerId = $request->customer_id ?: null;
            $saleNotes  = $request->notes;

            if (!$customerId && $request->filled('customer_name')) {
                $cName = trim($request->customer_name);
                $existingCust = Customer::where('name', $cName)->first();
                if ($existingCust) {
                    $customerId = $existingCust->id;
                } else {
                    // Do NOT auto-create a Customer record in DB; store name for receipt printing
                    $saleNotes = $saleNotes ? ($cName . ' - ' . $saleNotes) : $cName;
                }
            }

            $sale = Sale::create([
                'customer_id'    => $customerId,
                'user_id'        => auth()->id(),
                'invoice_no'     => $invoiceNo,
                'subtotal'       => $subtotal,
                'discount'       => $discount,
                'tax'            => $taxAmount,
                'grand_total'    => $grandTotal,
                'paid_amount'    => $paidAmount,
                'due_amount'     => $dueAmount,
                'payment_method' => $request->payment_method,
                'status'         => $dueAmount > 0 ? 'pending' : 'completed',
                'notes'          => $saleNotes,
            ]);

            foreach ($itemsToProcess as $processed) {
                SaleItem::create([
                    'sale_id'     => $sale->id,
                    'medicine_id' => $processed['medicine']->id,
                    'quantity'    => $processed['quantity'],
                    'sale_price'  => $processed['sale_price'],
                    'subtotal'    => $processed['subtotal'],
                ]);

                // Safely decrement stock
                $processed['medicine']->decrement('quantity', $processed['quantity']);
            }

            // BUG-07 FIX: Credit limit check — customer limit se zyada uthaar nahi le sakta
            if ($dueAmount > 0 && $customerId) {
                $cust = Customer::find($customerId);
                if ($cust) {
                    $creditAvailable = max(0, $cust->credit_limit - $cust->credit_balance);
                    if ($dueAmount > $creditAvailable) {
                        DB::rollBack();
                        return back()->with('error', "Customer '{$cust->name}' ka credit limit exceed ho gaya hai. Available credit: ₨ " . number_format($creditAvailable, 2) . ". Due amount: ₨ " . number_format($dueAmount, 2))->withInput();
                    }
                    $cust->increment('credit_balance', $dueAmount);
                }
            }

            // Update active cashier shift total sales & transactions count
            $activeShift = \App\Models\Shift::where('user_id', auth()->id())->where('status', 'active')->first();
            if ($activeShift) {
                $activeShift->increment('total_sales', $grandTotal);
                $activeShift->increment('total_transactions');
            }

            DB::commit();
            return redirect()->route('pos.invoice', $sale)
                ->with('success', 'Sale completed successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Sale failed: ' . $e->getMessage())->withInput();
        }
    }

    /**
     * Print invoice for a sale
     */
    public function invoice(Sale $sale)
    {
        $sale->load(['customer', 'user', 'items.medicine']);
        $setting = Setting::get();
        return view('sales.invoice', compact('sale', 'setting'));
    }

    /**
     * Download PDF invoice for a sale
     */
    public function invoicePdf(Sale $sale)
    {
        $sale->load(['customer', 'user', 'items.medicine']);
        $setting = Setting::get();
        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('sales.invoice_pdf', compact('sale', 'setting'))->setPaper('a4', 'portrait');
        return $pdf->download('Invoice_' . $sale->invoice_no . '.pdf');
    }

    /**
     * Quick Customer Store for POS Modal
     */
    public function quickCustomerStore(Request $request)
    {
        $request->validate([
            'name'  => 'required|string|max:255',
            'phone' => 'nullable|string|max:20',
        ]);

        $customer = Customer::create([
            'name'           => $request->name,
            'phone'          => $request->phone,
            'credit_limit'   => 5000,
            'credit_balance' => 0,
        ]);

        return response()->json([
            'success'  => true,
            'customer' => $customer,
        ]);
    }

    /**
     * List sales (Salesman sees strictly own sales for shift closing verification, Admins see all)
     */
    public function salesIndex(Request $request)
    {
        $user = auth()->user();
        $isSalesman = $user->hasRole('Salesman') || (!$user->hasRole('Super Admin') && !$user->hasRole('Admin') && !$user->can('view reports'));

        $query = Sale::with(['customer', 'user']);

        // Salesman restriction: strictly view own sales only
        if ($isSalesman) {
            $query->where('user_id', $user->id);
        }

        if ($request->filled('search')) {
            $query->where('invoice_no', 'like', '%' . $request->search . '%');
        }
        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        // Active shift sales calculation for salesman shift closing
        $activeShift = $user->activeShift;
        $activeShiftSalesTotal = 0;
        $activeShiftSalesCount = 0;
        if ($activeShift) {
            $shiftSalesQuery = Sale::where('user_id', $user->id)
                ->where('created_at', '>=', $activeShift->start_time);
            $activeShiftSalesTotal = $shiftSalesQuery->sum('grand_total');
            $activeShiftSalesCount = $shiftSalesQuery->count();
        }

        $todaySalesTotal = Sale::when($isSalesman, fn($q) => $q->where('user_id', $user->id))
            ->whereDate('created_at', \Carbon\Carbon::today())
            ->sum('grand_total');

        $sales = $query->latest()->paginate(15)->withQueryString();

        return view('sales.index', compact(
            'sales',
            'isSalesman',
            'activeShift',
            'activeShiftSalesTotal',
            'activeShiftSalesCount',
            'todaySalesTotal'
        ));
    }
}

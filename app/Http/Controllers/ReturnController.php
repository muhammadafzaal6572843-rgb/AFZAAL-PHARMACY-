<?php

namespace App\Http\Controllers;

use App\Models\SaleReturn;
use App\Models\ReturnItem;
use App\Models\Sale;
use App\Models\Medicine;
use App\Models\Customer;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ReturnController extends Controller
{
    public function index(Request $request)
    {
        $query = SaleReturn::with(['sale', 'customer', 'user', 'items.medicine']);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('return_no', 'like', "%{$search}%")
                  ->orWhereHas('sale', fn($sq) => $sq->where('invoice_no', 'like', "%{$search}%"))
                  ->orWhereHas('customer', fn($cq) => $cq->where('name', 'like', "%{$search}%"));
            });
        }

        if ($request->filled('refund_method')) {
            $query->where('refund_method', $request->refund_method);
        }

        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        $returns = $query->latest()->paginate(15)->withQueryString();

        $totalRefundsToday = SaleReturn::whereDate('created_at', Carbon::today())->sum('total_refund_amount');
        $totalReturnsToday = SaleReturn::whereDate('created_at', Carbon::today())->count();

        return view('returns.index', compact('returns', 'totalRefundsToday', 'totalReturnsToday'));
    }

    public function create(Request $request)
    {
        $sale = null;
        if ($request->filled('sale_id')) {
            $sale = Sale::with(['items.medicine', 'customer'])->find($request->sale_id);
        } elseif ($request->filled('invoice_no')) {
            $sale = Sale::with(['items.medicine', 'customer'])->where('invoice_no', $request->invoice_no)->first();
        }

        return view('returns.create', compact('sale'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'sale_id'                => 'required|exists:sales,id',
            'items'                  => 'required|array|min:1',
            'items.*.medicine_id'    => 'required|exists:medicines,id',
            'items.*.quantity'       => 'required|integer|min:1',
            'items.*.unit_price'     => 'required|numeric|min:0',
            'refund_method'          => 'required|in:cash,credit,card',
            'reason'                 => 'nullable|string|max:500',
        ]);

        DB::beginTransaction();
        try {
            $sale = Sale::with('items')->where('id', $request->sale_id)->lockForUpdate()->first();
            if (!$sale) {
                DB::rollBack();
                return back()->with('error', 'Sale invoice not found.');
            }

            $setting  = Setting::get();
            // BUG-03 FIX: Return number lock ke saath — duplicate return_no nahi banega
            $todayReturnCount = SaleReturn::whereDate('created_at', Carbon::today())->lockForUpdate()->count();
            $returnNo = 'RET-' . date('Ymd') . '-' . str_pad($todayReturnCount + 1, 4, '0', STR_PAD_LEFT);

            $totalRefundAmount = 0;
            $itemsToProcess    = [];

            foreach ($request->items as $itemData) {
                $qty = (int)$itemData['quantity'];
                if ($qty <= 0) continue;

                $originalSaleItem = $sale->items->where('medicine_id', $itemData['medicine_id'])->first();
                if (!$originalSaleItem) {
                    DB::rollBack();
                    return back()->with('error', 'Medicine does not belong to the selected sale invoice.');
                }

                // Check already returned quantity for this sale & medicine
                $previousReturnedQty = ReturnItem::whereHas('return', fn($q) => $q->where('sale_id', $sale->id))
                    ->where('medicine_id', $itemData['medicine_id'])
                    ->sum('quantity');

                if (($previousReturnedQty + $qty) > $originalSaleItem->quantity) {
                    $maxAllowable = $originalSaleItem->quantity - $previousReturnedQty;
                    DB::rollBack();
                    return back()->with('error', "Cannot return more than purchased. Purchased: {$originalSaleItem->quantity}, Already returned: {$previousReturnedQty}, Max returnable now: {$maxAllowable}.");
                }

                $unitPrice     = (float)$itemData['unit_price'];
                $refundSubtotal= $qty * $unitPrice;
                $totalRefundAmount += $refundSubtotal;

                $itemsToProcess[] = [
                    'medicine_id'     => $itemData['medicine_id'],
                    'quantity'        => $qty,
                    'unit_price'      => $unitPrice,
                    'refund_subtotal' => $refundSubtotal,
                ];
            }

            if (empty($itemsToProcess)) {
                DB::rollBack();
                return back()->with('error', 'Please select at least one medicine item to return.');
            }

            // Round refund amount to nearest Rupee
            $totalRefundAmount = round($totalRefundAmount);

            // Strict Validation: Ensure total accumulated refunds do not exceed original sale invoice amount
            $previousRefundsTotal = SaleReturn::where('sale_id', $sale->id)->sum('total_refund_amount');
            if (($previousRefundsTotal + $totalRefundAmount) > $sale->grand_total) {
                $maxRefundable = max(0, $sale->grand_total - $previousRefundsTotal);
                DB::rollBack();
                return back()->with('error', "Total refund amount cannot exceed original sale invoice amount (₨ " . number_format($sale->grand_total, 2) . "). Maximum refundable remaining: ₨ " . number_format($maxRefundable, 2));
            }

            // Create Return Record
            $saleReturn = SaleReturn::create([
                'return_no'           => $returnNo,
                'sale_id'             => $sale->id,
                'customer_id'         => $sale->customer_id,
                'user_id'             => auth()->id(),
                'total_refund_amount' => $totalRefundAmount,
                'refund_method'       => $request->refund_method,
                'reason'              => $request->reason,
            ]);

            // Create Notification Alert for Admin
            \App\Models\SystemNotification::create([
                'type'    => 'return',
                'title'   => '⚠️ Medicine Return Alert (' . $returnNo . ')',
                'message' => 'Return ' . $returnNo . ' worth ₨ ' . number_format($totalRefundAmount, 2) . ' was processed by ' . (auth()->user()->name ?? 'Staff') . '.',
                'link'    => route('returns.show', $saleReturn->id),
                'is_read' => false,
            ]);

            // Create Return Items and Restore Medicine Stock
            foreach ($itemsToProcess as $processed) {
                ReturnItem::create([
                    'return_id'       => $saleReturn->id,
                    'medicine_id'     => $processed['medicine_id'],
                    'quantity'        => $processed['quantity'],
                    'unit_price'      => $processed['unit_price'],
                    'refund_subtotal' => $processed['refund_subtotal'],
                ]);

                // Restore Medicine Stock Quantity
                Medicine::where('id', $processed['medicine_id'])->increment('quantity', $processed['quantity']);
            }

            // BUG-08 FIX: Credit refund — ab zero balance par bhi kaam karta hai
            // Pehle outstanding due khatam karo, baaki credit balance se ghataao
            if ($request->refund_method === 'credit' && $sale->customer_id) {
                $customer = Customer::find($sale->customer_id);
                if ($customer) {
                    // Pehle outstanding credit balance se ghataao (agar hai toh)
                    $deductFromBalance = min($customer->credit_balance, $totalRefundAmount);
                    if ($deductFromBalance > 0) {
                        $customer->decrement('credit_balance', $deductFromBalance);
                    }
                    // Baaki refund amount ko credit_limit mein add karo (future purchases mein use hoga)
                    $remainingCredit = $totalRefundAmount - $deductFromBalance;
                    if ($remainingCredit > 0) {
                        $customer->increment('credit_limit', $remainingCredit);
                    }
                }
            }

            // Active cashier shift sales adjustment
            $activeShift = \App\Models\Shift::where('user_id', auth()->id())->where('status', 'active')->first();
            if ($activeShift && $request->refund_method === 'cash') {
                $activeShift->decrement('total_sales', min($activeShift->total_sales, $totalRefundAmount));
            }

            DB::commit();
            return redirect()->route('returns.show', $saleReturn)
                ->with('success', 'Medicine return processed successfully! Stock restored.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Failed to process return: ' . $e->getMessage())->withInput();
        }
    }

    public function show(SaleReturn $return)
    {
        $return->load(['sale', 'customer', 'user', 'items.medicine']);
        $setting = Setting::get();
        return view('returns.receipt', compact('return', 'setting'));
    }

    public function pdf(Request $request)
    {
        $query = SaleReturn::with(['sale', 'customer', 'user', 'items.medicine']);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('return_no', 'like', "%{$search}%")
                  ->orWhereHas('sale', fn($sq) => $sq->where('invoice_no', 'like', "%{$search}%"))
                  ->orWhereHas('customer', fn($cq) => $cq->where('name', 'like', "%{$search}%"));
            });
        }

        if ($request->filled('refund_method')) {
            $query->where('refund_method', $request->refund_method);
        }

        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        $returns = $query->latest()->get();
        $setting = Setting::get();

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('returns.pdf', compact('returns', 'setting'))->setPaper('a4', 'portrait');
        return $pdf->download('Medicine_Returns_Report_' . date('Y-m-d') . '.pdf');
    }
}

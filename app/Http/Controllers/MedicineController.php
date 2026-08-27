<?php

namespace App\Http\Controllers;

use App\Models\Medicine;
use App\Models\MedicineCategory;
use Illuminate\Http\Request;

class MedicineController extends Controller
{
    public function index(Request $request)
    {
        // BUG-06 FIX: ab sirf active medicines dikhti hain (inactive wali filter ho jaati hain)
        $query = Medicine::with('category')->active();

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('generic_name', 'like', '%' . $request->search . '%')
                  ->orWhere('barcode', 'like', '%' . $request->search . '%')
                  ->orWhere('batch_no', 'like', '%' . $request->search . '%')
                  ->orWhere('rack_number', 'like', '%' . $request->search . '%')
                  ->orWhere('manufacturer_name', 'like', '%' . $request->search . '%');
            });
        }

        // FEAT-01: Dedicated Generic Medicine Search — sirf generic_name mein search karo
        if ($request->filled('generic')) {
            $query->where('generic_name', 'like', '%' . $request->generic . '%');
        }

        if ($request->filled('rack')) {
            $query->where('rack_number', 'like', '%' . $request->rack . '%');
        }

        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        if ($request->filled('filter')) {
            if ($request->filter === 'low_stock') {
                $query->lowStock();
            } elseif ($request->filter === 'expired') {
                $query->expired();
            } elseif ($request->filter === 'expiring_soon') {
                $query->expiringSoon(30);
            } elseif ($request->filter === 'out_of_stock') {
                $query->outOfStock();
            }
        }

        $medicines   = $query->latest()->paginate(15)->withQueryString();
        $categories  = MedicineCategory::orderBy('name')->get();
        $lowStockCount   = Medicine::active()->lowStock()->count();
        $expiredCount    = Medicine::active()->expired()->count();
        $outOfStockCount = Medicine::active()->outOfStock()->count();

        return view('medicines.index', compact('medicines', 'categories', 'lowStockCount', 'expiredCount', 'outOfStockCount'));
    }

    public function create()
    {
        $categories = MedicineCategory::orderBy('name')->get();
        return view('medicines.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'category_id'       => 'required|exists:medicine_categories,id',
            'name'              => 'required|string|max:255',
            'generic_name'      => 'nullable|string|max:255',
            'manufacturer_name' => 'nullable|string|max:255',
            'barcode'           => 'nullable|string|unique:medicines,barcode',
            'batch_no'          => 'nullable|string|max:100',
            'rack_number'       => 'nullable|string|max:100',
            'unit'              => 'required|string|max:50',
            'purchase_price'    => 'required|numeric|min:0',
            'sale_price'        => 'required|numeric|min:0',
            'quantity'          => 'required|integer|min:0',
            'expiry_date'       => 'nullable|date',
            'reorder_level'     => 'required|integer|min:0',
            'description'       => 'nullable|string|max:500',
            'status'            => 'required|in:active,inactive',
        ]);

        Medicine::create($data);
        return redirect()->route('medicines.index')->with('success', 'Medicine added successfully.');
    }

    public function edit(Medicine $medicine)
    {
        $categories = MedicineCategory::orderBy('name')->get();
        return view('medicines.edit', compact('medicine', 'categories'));
    }

    public function update(Request $request, Medicine $medicine)
    {
        $data = $request->validate([
            'category_id'       => 'required|exists:medicine_categories,id',
            'name'              => 'required|string|max:255',
            'generic_name'      => 'nullable|string|max:255',
            'manufacturer_name' => 'nullable|string|max:255',
            'barcode'           => 'nullable|string|unique:medicines,barcode,' . $medicine->id,
            'batch_no'          => 'nullable|string|max:100',
            'rack_number'       => 'nullable|string|max:100',
            'unit'              => 'required|string|max:50',
            'purchase_price'    => 'required|numeric|min:0',
            'sale_price'        => 'required|numeric|min:0',
            'quantity'          => 'required|integer|min:0',
            'expiry_date'       => 'nullable|date',
            'reorder_level'     => 'required|integer|min:0',
            'description'       => 'nullable|string|max:500',
            'status'            => 'required|in:active,inactive',
        ]);

        $medicine->update($data);
        return redirect()->route('medicines.index')->with('success', 'Medicine updated successfully.');
    }

    public function destroy(Medicine $medicine)
    {
        if ($medicine->saleItems()->exists() || $medicine->purchaseItems()->exists()) {
            return back()->with('error', 'Cannot delete medicine because it has existing sales or purchase records. Mark it as Inactive instead.');
        }

        $medicine->delete();
        return back()->with('success', 'Medicine deleted successfully.');
    }

    public function quickStore(Request $request)
    {
        $data = $request->validate([
            'category_id'    => 'nullable|exists:medicine_categories,id',
            'name'           => 'required|string|max:255',
            'rack_number'    => 'nullable|string|max:100',
            'unit'           => 'nullable|string|max:50',
            'purchase_price' => 'required|numeric|min:0',
            'sale_price'     => 'nullable|numeric|min:0',
        ]);

        $defaultCategory = $data['category_id'] ?? MedicineCategory::first()?->id;
        if (!$defaultCategory) {
            $cat = MedicineCategory::create(['name' => 'General']);
            $defaultCategory = $cat->id;
        }

        $medicine = Medicine::create([
            'category_id'    => $defaultCategory,
            'name'           => $data['name'],
            'rack_number'    => $data['rack_number'] ?? null,
            'unit'           => $data['unit'] ?? 'Tablet/Pack',
            'purchase_price' => $data['purchase_price'],
            'sale_price'     => $data['sale_price'] ?? round($data['purchase_price'] * 1.2, 2),
            'quantity'       => 0,
            'reorder_level'  => 10,
            'status'         => 'active',
        ]);

        return response()->json([
            'success'  => true,
            'medicine' => [
                'id'             => $medicine->id,
                'name'           => $medicine->name,
                'rack_number'    => $medicine->rack_number,
                'purchase_price' => (float)$medicine->purchase_price,
                'unit'           => $medicine->unit,
            ]
        ]);
    }
}

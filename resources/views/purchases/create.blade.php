@extends('layouts.app')
@section('title', 'New Purchase')

@push('styles')
<style>
.item-row { display:grid; grid-template-columns: 2fr 1fr 1fr 1fr auto; gap:10px; align-items:end; margin-bottom:12px; background:var(--bg-card2); padding:14px; border-radius:12px; border:1px solid var(--border); }
#items-container { display:flex; flex-direction:column; gap:0; }
.subtotal-val { font-size:18px; font-weight:800; color:#34d399; }
</style>
@endpush

@section('content')
<div class="page-header">
    <div>
        <h2>Record New Purchase</h2>
        <p>Enter purchase details and medicines received</p>
    </div>
    <a href="{{ route('purchases.index') }}" class="btn btn-outline"><i class="fas fa-arrow-left"></i> Back</a>
</div>

<form method="POST" action="{{ route('purchases.store') }}" id="purchaseForm">
    @csrf
    <div class="grid grid-2" style="align-items:start">
        <!-- Left: Purchase Info -->
        <div class="card">
            <div class="card-header"><h3 class="card-title">Purchase Details</h3></div>
            <div class="form-group">
                <label class="form-label">Supplier *</label>
                <select name="supplier_id" class="form-control" required>
                    <option value="">Select Supplier</option>
                    @foreach($suppliers as $sup)
                    <option value="{{ $sup->id }}">{{ $sup->name }} {{ $sup->company ? '('.$sup->company.')' : '' }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group">
                <label class="form-label">Purchase Date *</label>
                <input type="date" name="purchase_date" class="form-control" value="{{ date('Y-m-d') }}" required>
            </div>
            <div class="form-group">
                <label class="form-label">Notes</label>
                <textarea name="notes" class="form-control" rows="3" placeholder="Optional notes..."></textarea>
            </div>
            <div style="background:var(--bg-card2);border:1px solid var(--border);border-radius:12px;padding:16px;margin-top:8px">
                <div style="font-size:13px;color:var(--text-muted);margin-bottom:6px">Grand Total</div>
                <div class="subtotal-val" id="grandTotalDisplay">₨ 0.00</div>
            </div>
            <div style="margin-top:20px;display:flex;gap:10px;justify-content:flex-end">
                <a href="{{ route('purchases.index') }}" class="btn btn-outline">Cancel</a>
                <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Save Purchase</button>
            </div>
        </div>

        <!-- Right: Medicine Items -->
        <div class="card">
            <div class="card-header" style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:8px">
                <h3 class="card-title">Medicine Items</h3>
                <div style="display:flex;gap:8px">
                    <button type="button" class="btn btn-warning btn-sm" onclick="openNewMedModal()">
                        <i class="fas fa-plus-circle"></i> + Create New Medicine
                    </button>
                    <button type="button" class="btn btn-primary btn-sm" onclick="addItem()">
                        <i class="fas fa-plus"></i> Add Item
                    </button>
                </div>
            </div>
            <div id="items-container"></div>
        </div>
    </div>
</form>

<!-- Quick Add New Medicine Modal -->
<div id="newMedModal" class="modal-overlay" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,0.6);z-index:999;align-items:center;justify-content:center">
    <div style="background:var(--bg-card);border:1px solid var(--border);border-radius:16px;width:100%;max-width:480px;padding:24px;box-shadow:var(--shadow-lg)">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:16px;border-bottom:1px solid var(--border);padding-bottom:12px">
            <h3 style="margin:0;font-size:16px;font-weight:700"><i class="fas fa-pills" style="color:var(--primary);margin-right:6px"></i> Add New Medicine to System</h3>
            <button type="button" onclick="closeNewMedModal()" style="background:none;border:none;color:var(--text-muted);font-size:18px;cursor:pointer">&times;</button>
        </div>
        <form id="quickMedForm" onsubmit="saveNewMedicine(event)">
            <div class="form-group" style="margin-bottom:12px">
                <label class="form-label">Medicine Name *</label>
                <input type="text" id="qm_name" class="form-control" placeholder="e.g. Panadol Extra 500mg" required>
            </div>
            <div class="form-group" style="margin-bottom:12px">
                <label class="form-label">Unit (e.g. Box, Strip, Bottle, Tablet) *</label>
                <input type="text" id="qm_unit" class="form-control" placeholder="e.g. Box / Pack" value="Pack" required>
            </div>
            <div class="grid grid-2" style="gap:12px;margin-bottom:16px">
                <div class="form-group" style="margin:0">
                    <label class="form-label">Purchase Price (₨) *</label>
                    <input type="number" id="qm_purchase_price" class="form-control" step="0.01" placeholder="0.00" required>
                </div>
                <div class="form-group" style="margin:0">
                    <label class="form-label">Sale Price (₨)</label>
                    <input type="number" id="qm_sale_price" class="form-control" step="0.01" placeholder="0.00">
                </div>
            </div>
            <div style="display:flex;justify-content:flex-end;gap:10px">
                <button type="button" onclick="closeNewMedModal()" class="btn btn-outline">Cancel</button>
                <button type="submit" class="btn btn-primary" id="btnSaveQuickMed"><i class="fas fa-check"></i> Save & Add to Purchase</button>
            </div>
        </form>
    </div>
</div>

<!-- Medicine data for JS -->
<script>
let medicines = @json($medicines);
let itemCount = 0;

function addItem(selectedMedId = null) {
    const container = document.getElementById('items-container');
    const i = itemCount++;
    const div = document.createElement('div');
    div.className = 'item-row';
    div.id = 'item_' + i;

    const opts = medicines.map(m => `<option value="${m.id}" data-price="${m.purchase_price}" data-unit="${m.unit}" ${selectedMedId == m.id ? 'selected' : ''}>${m.name} (${m.unit})</option>`).join('');

    div.innerHTML = `
        <div class="form-group" style="margin:0">
            <label class="form-label">Medicine</label>
            <select name="items[${i}][medicine_id]" class="form-control med-select" onchange="fillPrice(this, ${i})" required>
                <option value="">Select...</option>${opts}
            </select>
        </div>
        <div class="form-group" style="margin:0">
            <label class="form-label">Qty *</label>
            <input type="number" name="items[${i}][quantity]" class="form-control qty-input" min="1" placeholder="0" oninput="calcTotal()" required>
        </div>
        <div class="form-group" style="margin:0">
            <label class="form-label">Unit Price (₨)</label>
            <input type="number" name="items[${i}][purchase_price]" id="price_${i}" class="form-control price-input" step="0.01" placeholder="0.00" oninput="calcTotal()" required>
        </div>
        <div class="form-group" style="margin:0">
            <label class="form-label">Subtotal</label>
            <input type="text" id="sub_${i}" class="form-control" readonly placeholder="0.00" style="color:#34d399;font-weight:700">
        </div>
        <div style="padding-top:22px">
            <button type="button" class="btn btn-danger btn-sm btn-icon" onclick="removeItem(${i})"><i class="fas fa-trash"></i></button>
        </div>
    `;
    container.appendChild(div);

    if (selectedMedId) {
        const select = div.querySelector('.med-select');
        fillPrice(select, i);
    }
}

function fillPrice(sel, i) {
    const opt = sel.options[sel.selectedIndex];
    if (opt && opt.dataset.price) {
        document.getElementById('price_' + i).value = opt.dataset.price || '';
    }
    calcTotal();
}

function removeItem(i) {
    document.getElementById('item_' + i)?.remove();
    calcTotal();
}

function calcTotal() {
    let total = 0;
    document.querySelectorAll('.qty-input').forEach((qty) => {
        const priceInput = qty.closest('.item-row').querySelector('.price-input');
        const subInput   = qty.closest('.item-row').querySelector('[id^="sub_"]');
        const q = parseFloat(qty.value) || 0;
        const p = parseFloat(priceInput?.value) || 0;
        const sub = q * p;
        if (subInput) subInput.value = '₨ ' + sub.toFixed(2);
        total += sub;
    });
    document.getElementById('grandTotalDisplay').textContent = '₨ ' + total.toFixed(2);
}

function openNewMedModal() {
    document.getElementById('newMedModal').style.display = 'flex';
}
function closeNewMedModal() {
    document.getElementById('newMedModal').style.display = 'none';
}

function saveNewMedicine(e) {
    e.preventDefault();
    const btn = document.getElementById('btnSaveQuickMed');
    btn.disabled = true;
    btn.textContent = 'Saving...';

    const data = {
        name: document.getElementById('qm_name').value,
        unit: document.getElementById('qm_unit').value,
        purchase_price: document.getElementById('qm_purchase_price').value,
        sale_price: document.getElementById('qm_sale_price').value,
        _token: '{{ csrf_token() }}'
    };

    fetch('{{ route("medicines.quick-store") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify(data)
    })
    .then(r => r.json())
    .then(res => {
        btn.disabled = false;
        btn.innerHTML = '<i class="fas fa-check"></i> Save & Add to Purchase';
        if (res.success) {
            medicines.push(res.medicine);
            // Refresh options on all existing selects
            document.querySelectorAll('.med-select').forEach(sel => {
                const currentVal = sel.value;
                const newOpt = document.createElement('option');
                newOpt.value = res.medicine.id;
                newOpt.dataset.price = res.medicine.purchase_price;
                newOpt.dataset.unit = res.medicine.unit;
                newOpt.textContent = `${res.medicine.name} (${res.medicine.unit})`;
                sel.appendChild(newOpt);
                sel.value = currentVal;
            });
            // Add a new row pre-selecting this new medicine
            addItem(res.medicine.id);
            closeNewMedModal();
            document.getElementById('quickMedForm').reset();
        } else {
            alert('Error adding medicine: ' + (res.message || 'Validation failed'));
        }
    })
    .catch(err => {
        btn.disabled = false;
        btn.innerHTML = '<i class="fas fa-check"></i> Save & Add to Purchase';
        alert('Server error adding medicine.');
    });
}

// Add first item row by default
addItem();
</script>
@endsection

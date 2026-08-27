@extends('layouts.app')
@section('title', 'Process Medicine Return')

@section('content')
<div class="page-header" style="margin-bottom:20px">
    <div>
        <h2 style="font-size:24px;font-weight:800;display:flex;align-items:center;gap:10px">
            <i class="fas fa-undo-alt" style="color:#ef4444"></i> Process Customer Medicine Return
        </h2>
        <p style="font-size:13.5px;color:var(--text-muted);margin-top:4px">
            Search invoice number, select returned medicine items & quantities, and issue refund.
        </p>
    </div>
</div>

{{-- Invoice Search Box --}}
<div class="card" style="margin-bottom:24px;padding:20px">
    <form method="GET" action="{{ route('returns.create') }}" style="display:flex;gap:12px;align-items:end;flex-wrap:wrap">
        <div style="flex:1;min-width:240px">
            <label class="form-label" style="font-weight:700">Enter Original Sale Invoice Number *</label>
            <div style="position:relative">
                <i class="fas fa-receipt" style="position:absolute;left:14px;top:50%;transform:translateY(-50%);color:var(--text-muted)"></i>
                <input type="text" name="invoice_no" class="form-control" style="padding-left:42px;font-weight:600" placeholder="e.g. INV-20260810-0001" value="{{ request('invoice_no', $sale?->invoice_no) }}" required>
            </div>
        </div>
        <button type="submit" class="btn btn-primary" style="padding:11px 22px;font-weight:700">
            <i class="fas fa-search"></i> Find Invoice Items
        </button>
    </form>
</div>

@if($sale)
<form method="POST" action="{{ route('returns.store') }}">
    @csrf
    <input type="hidden" name="sale_id" value="{{ $sale->id }}">

    {{-- Invoice Information Banner --}}
    <div class="card" style="margin-bottom:24px;padding:18px 22px;background:var(--bg-card2);border-color:rgba(99,102,241,.3)">
        <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:16px">
            <div>
                <div style="font-size:16px;font-weight:800;color:var(--text)">
                    Invoice: <span style="color:#a5b4fc">{{ $sale->invoice_no }}</span>
                </div>
                <div style="font-size:13px;color:var(--text-muted);margin-top:4px">
                    Customer: <strong style="color:var(--text)">{{ $sale->customer?->name ?? 'Walk-in Customer' }}</strong>
                    · Date: {{ $sale->created_at->format('M d, Y @ h:i A') }}
                    · Salesman: {{ $sale->user?->name }}
                </div>
            </div>
            <div style="text-align:right">
                <div style="font-size:12px;color:var(--text-muted)">Original Grand Total</div>
                <div style="font-size:20px;font-weight:800;color:#34d399">₨ {{ number_format($sale->grand_total, 2) }}</div>
            </div>
        </div>
    </div>

    {{-- Sale Items Selection Table --}}
    <div class="card" style="margin-bottom:24px">
        <div class="card-header">
            <h3 class="card-title"><i class="fas fa-pills" style="color:#6366f1;margin-right:8px"></i>Select Items to Return</h3>
        </div>

        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th style="width:50px">Select</th>
                        <th>Medicine Name</th>
                        <th>Purchased Price</th>
                        <th>Purchased Qty</th>
                        <th>Already Returned</th>
                        <th>Qty to Return</th>
                        <th>Refund Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($sale->items as $index => $item)
                    @php
                        $prevReturned = \App\Models\ReturnItem::whereHas('return', fn($q) => $q->where('sale_id', $sale->id))
                            ->where('medicine_id', $item->medicine_id)
                            ->sum('quantity');
                        $maxReturnable = max(0, $item->quantity - $prevReturned);
                    @endphp
                    <tr>
                        <td>
                            <input type="checkbox" class="item-checkbox" id="chk_{{ $index }}" onchange="toggleItemRow({{ $index }})" {{ $maxReturnable > 0 ? '' : 'disabled' }}>
                        </td>
                        <td>
                            <div style="font-weight:700;color:var(--text)">{{ $item->medicine->name }}</div>
                            <div style="font-size:11px;color:var(--text-muted)">Unit: {{ $item->medicine->unit }}</div>
                        </td>
                        <td>₨ {{ number_format($item->sale_price, 2) }}</td>
                        <td><span class="badge badge-info">{{ $item->quantity }}</span></td>
                        <td>
                            @if($prevReturned > 0)
                                <span class="badge badge-warning">{{ $prevReturned }}</span>
                            @else
                                <span style="color:var(--text-muted)">0</span>
                            @endif
                        </td>
                        <td style="width:140px">
                            @if($maxReturnable > 0)
                                <input type="hidden" name="items[{{ $index }}][medicine_id]" value="{{ $item->medicine_id }}" id="med_{{ $index }}" disabled>
                                <input type="hidden" name="items[{{ $index }}][unit_price]" value="{{ $item->sale_price }}" id="price_{{ $index }}" disabled>
                                <input type="number" name="items[{{ $index }}][quantity]" id="qty_{{ $index }}"
                                       class="form-control qty-input" value="0" min="0" max="{{ $maxReturnable }}"
                                       oninput="onQtyChange({{ $index }})" placeholder="0" style="width:100px;font-weight:700">
                            @else
                                <span style="color:#ef4444;font-size:12px;font-weight:600">Fully Returned</span>
                            @endif
                        </td>
                        <td>
                            <span id="row_refund_{{ $index }}" style="font-weight:800;color:#ef4444">₨ 0.00</span>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    {{-- Return Summary & Processing --}}
    <div class="card" style="padding:22px">
        <div style="display:grid;grid-template-columns:repeat(auto-fit, minmax(260px, 1fr));gap:20px">
            <div>
                <div class="form-group">
                    <label class="form-label" style="font-weight:700">Refund Method *</label>
                    <select name="refund_method" class="form-control" required style="font-weight:600">
                        <option value="cash">💵 Cash Refund (Direct Cash Back)</option>
                        @if($sale->customer_id)
                            <option value="credit">💳 Customer Credit Balance Adjustment</option>
                        @endif
                        <option value="card">💳 Card Refund</option>
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label" style="font-weight:700">Return Reason / Notes</label>
                    <textarea name="reason" class="form-control" rows="3" placeholder="Explain reason for return (e.g. damaged box, wrong medicine, expired)..."></textarea>
                </div>
            </div>

            <div style="background:var(--bg-card2);border:1px solid var(--border);border-radius:14px;padding:20px;display:flex;flex-direction:column;justify-content:space-between">
                <div>
                    <div style="font-size:13px;color:var(--text-muted);font-weight:600;text-transform:uppercase">Total Refund Amount</div>
                    <div id="grandRefundTotal" style="font-size:32px;font-weight:900;color:#ef4444;margin-top:6px">₨ 0.00</div>
                    <p style="font-size:12px;color:var(--text-muted);margin-top:6px">Inventory stock will automatically be incremented upon processing.</p>
                </div>

                <div style="margin-top:20px">
                    <button type="submit" class="btn btn-primary" style="width:100%;padding:14px;font-size:16px;font-weight:800;background:linear-gradient(135deg,#ef4444,#dc2626);border:none;box-shadow:0 6px 20px rgba(239,68,68,.4)">
                        <i class="fas fa-check-circle"></i> Complete Return & Refund
                    </button>
                </div>
            </div>
        </div>
    </div>
</form>

@push('scripts')
<script>
function onQtyChange(index) {
    const qtyInput = document.getElementById('qty_' + index);
    const chk = document.getElementById('chk_' + index);
    const med = document.getElementById('med_' + index);
    const price = document.getElementById('price_' + index);

    const val = parseFloat(qtyInput?.value) || 0;
    if (val > 0) {
        if (chk) chk.checked = true;
        if (med) med.disabled = false;
        if (price) price.disabled = false;
    } else {
        if (chk) chk.checked = false;
        if (med) med.disabled = true;
        if (price) price.disabled = true;
    }
    calcRowRefund(index);
}

function toggleItemRow(index) {
    const chk = document.getElementById('chk_' + index);
    const med = document.getElementById('med_' + index);
    const price = document.getElementById('price_' + index);
    const qtyInput = document.getElementById('qty_' + index);

    if (chk && chk.checked) {
        if (med) med.disabled = false;
        if (price) price.disabled = false;
        if (qtyInput && (parseFloat(qtyInput.value) || 0) === 0) {
            qtyInput.value = 1;
        }
    } else {
        if (med) med.disabled = true;
        if (price) price.disabled = true;
        if (qtyInput) qtyInput.value = 0;
    }
    calcRowRefund(index);
}

function calcRowRefund(index) {
    const chk = document.getElementById('chk_' + index);
    const qtyInput = document.getElementById('qty_' + index);
    const priceInput = document.getElementById('price_' + index);
    const refundSpan = document.getElementById('row_refund_' + index);

    if (chk && chk.checked && qtyInput && priceInput) {
        const qty = parseFloat(qtyInput.value) || 0;
        const price = parseFloat(priceInput.value) || 0;
        const subtotal = qty * price;
        if (refundSpan) refundSpan.textContent = '₨ ' + subtotal.toFixed(2);
    } else {
        if (refundSpan) refundSpan.textContent = '₨ 0.00';
    }
    updateGrandRefundTotal();
}

function updateGrandRefundTotal() {
    let grand = 0;
    document.querySelectorAll('.item-checkbox').forEach((chk, i) => {
        if (chk.checked) {
            const qty = parseFloat(document.getElementById('qty_' + i)?.value) || 0;
            const price = parseFloat(document.getElementById('price_' + i)?.value) || 0;
            grand += qty * price;
        }
    });
    document.getElementById('grandRefundTotal').textContent = '₨ ' + grand.toFixed(2);
}
</script>
@endpush
@endif
@endsection

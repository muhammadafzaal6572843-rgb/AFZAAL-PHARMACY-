@extends('layouts.app')
@section('title', 'Point of Sale')

@push('styles')
<style>
.pos-layout {
    display: grid;
    grid-template-columns: 1fr 400px;
    gap: 16px;
    height: calc(100vh - 165px);
}
/* Left: Product Search & Grid */
.pos-left {
    display: flex; flex-direction: column; gap: 14px; overflow: hidden;
}
.pos-search-bar {
    position: relative;
}
.pos-search-bar input {
    width: 100%;
    background: var(--bg-card);
    border: 2px solid var(--border);
    border-radius: 14px;
    padding: 13px 18px 13px 50px;
    color: var(--text);
    font-size: 15px;
    font-family: 'Inter', sans-serif;
    transition: border-color .2s, box-shadow .2s;
}
.pos-search-bar input:focus {
    outline: none;
    border-color: var(--primary);
    box-shadow: 0 0 0 4px rgba(99,102,241,.15);
}
.pos-search-bar i {
    position: absolute; left: 18px; top: 50%;
    transform: translateY(-50%);
    color: var(--text-muted); font-size: 17px;
}
.search-results {
    position: absolute; top: calc(100% + 6px); left: 0; right: 0;
    background: var(--bg-card);
    border: 1px solid var(--border);
    border-radius: 14px;
    box-shadow: 0 20px 60px rgba(0,0,0,.5);
    max-height: 360px; overflow-y: auto;
    z-index: 500;
    display: none;
}
.search-results.show { display: block; }
.search-item {
    display: flex; align-items: center; justify-content: space-between;
    padding: 11px 16px;
    cursor: pointer;
    transition: background .15s;
    border-bottom: 1px solid rgba(51,65,85,.4);
}
.search-item:last-child { border-bottom: none; }
.search-item:hover { background: rgba(99,102,241,.12); }
.search-item-name { font-weight: 700; font-size: 14px; color: var(--text); }
.search-item-sub  { font-size: 11.5px; color: var(--text-muted); margin-top: 2px; }
.search-item-price { font-weight: 800; color: #34d399; font-size: 15px; }
.search-item-qty   { font-size: 11.5px; font-weight: 700; }

/* Cart */
.pos-cart {
    background: var(--bg-card);
    border: 1px solid var(--border);
    border-radius: 16px;
    display: flex; flex-direction: column;
    overflow: hidden;
}
.cart-header {
    padding: 14px 18px;
    border-bottom: 1px solid var(--border);
    display: flex; align-items: center; justify-content: space-between;
}
.cart-header h3 { font-size: 15px; font-weight: 700; }
.cart-items { flex: 1; overflow-y: auto; padding: 10px; display: flex; flex-direction: column; gap: 8px; }
.cart-item {
    background: var(--bg-card2);
    border: 1px solid var(--border);
    border-radius: 12px;
    padding: 10px 12px;
    display: flex; flex-direction: column; gap: 6px;
}
.cart-item-top { display: flex; align-items: center; justify-content: space-between; gap: 8px; }
.cart-item-name { font-weight: 700; font-size: 13px; flex: 1; }
.cart-item-remove {
    width: 24px; height: 24px;
    border-radius: 6px; background: rgba(239,68,68,.15);
    border: none; color: #f87171; cursor: pointer;
    display: flex; align-items: center; justify-content: center;
    font-size: 11px; transition: background .2s;
}
.cart-item-remove:hover { background: #ef4444; color: #fff; }
.cart-item-middle { display: flex; align-items: center; justify-content: space-between; font-size: 11px; color: var(--text-muted); }
.cart-item-bottom { display: flex; align-items: center; gap: 8px; margin-top: 2px; }
.qty-control { display: flex; align-items: center; gap: 0; }
.qty-btn {
    width: 26px; height: 26px; border-radius: 6px;
    background: var(--bg-card); border: 1px solid var(--border);
    color: var(--text); cursor: pointer; font-size: 13px; font-weight: 700;
    display: flex; align-items: center; justify-content: center;
    transition: all .15s;
}
.qty-btn:hover { background: var(--primary); border-color: var(--primary); color: #fff; }
.qty-display {
    width: 38px; text-align: center;
    background: none; border: 1px solid var(--border);
    color: var(--text); font-size: 12.5px; font-weight: 700;
    height: 26px; border-radius: 0;
    font-family: 'Inter', sans-serif;
}
.cart-item-price { margin-left: auto; font-weight: 800; color: #34d399; font-size: 14px; }

/* Summary */
.cart-summary {
    padding: 14px 18px;
    border-top: 1px solid var(--border);
    display: flex; flex-direction: column; gap: 6px;
    background: var(--bg-card2);
}
.summary-row { display: flex; justify-content: space-between; font-size: 12.5px; }
.summary-row.total { font-size: 18px; font-weight: 800; padding-top: 6px; border-top: 1px solid var(--border); }
.summary-row.total span:last-child { color: #34d399; }
.cart-actions { padding: 14px 18px; border-top: 1px solid var(--border); background: var(--bg-card); }
.btn-checkout {
    width: 100%;
    padding: 14px;
    background: linear-gradient(135deg, #6366f1, #4f46e5);
    color: #fff; border: none; border-radius: 12px;
    font-size: 15px; font-weight: 800;
    cursor: pointer; font-family: 'Inter', sans-serif;
    transition: all .2s;
    box-shadow: 0 6px 20px rgba(99,102,241,.4);
    display: flex; align-items: center; justify-content: center; gap: 8px;
}
.btn-checkout:hover { opacity: .9; transform: translateY(-2px); box-shadow: 0 8px 24px rgba(99,102,241,.5); }
.cart-empty { flex: 1; display: flex; flex-direction: column; align-items: center; justify-content: center; color: var(--text-muted); padding: 40px; text-align: center; }
.cart-empty i { font-size: 42px; opacity: .2; margin-bottom: 12px; }
.cart-empty p { font-size: 13.5px; }

/* Payment Options */
.payment-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 8px; margin-bottom: 16px; }
.payment-option {
    padding: 10px 6px; border-radius: 10px;
    border: 2px solid var(--border);
    text-align: center; cursor: pointer;
    transition: all .2s;
    background: var(--bg-card2);
}
.payment-option:hover, .payment-option.active {
    border-color: var(--primary);
    background: rgba(99,102,241,.12);
    color: var(--primary-light);
}
.payment-option i { font-size: 16px; display: block; margin-bottom: 4px; }
.payment-option span { font-size: 11px; font-weight: 700; }

/* Quick Cash Buttons */
.quick-cash-btn {
    padding: 6px 12px; background: var(--bg-card2); border: 1px solid var(--border);
    border-radius: 8px; color: var(--text); font-size: 11.5px; font-weight: 700;
    cursor: pointer; transition: all .15s;
}
.quick-cash-btn:hover { background: var(--primary); color: #fff; border-color: var(--primary); }

/* Responsive POS Layout */
@media (max-width: 1024px) {
    .pos-layout { grid-template-columns: 1fr; height: auto; gap: 14px; }
    .pos-cart { min-height: 400px; }
}
@media (max-width: 600px) {
    .payment-grid { grid-template-columns: repeat(2, 1fr); }
    .pos-search-bar input { font-size: 14px; padding: 11px 14px 11px 42px; }
}
</style>
@endpush

@section('content')

<div class="pos-layout">
    <!-- LEFT: Search + Product Grid -->
    <div class="pos-left">
        <!-- Dual Search: Barcode/Name + Dedicated Generic Salt Search -->
        <div style="position:relative">
            <div style="display:grid;grid-template-columns:1.2fr 1fr;gap:10px">
                <div class="pos-search-bar" style="position:relative">
                    <i class="fas fa-barcode"></i>
                    <input type="text" id="medicineSearch" placeholder="🔍 Search Name or Scan Barcode..." autocomplete="off" autofocus>
                </div>
                <div class="pos-search-bar" style="position:relative">
                    <i class="fas fa-flask" style="color:#818cf8"></i>
                    <input type="text" id="genericSearch" placeholder="🧪 Search Generic Formula / Salt..." autocomplete="off" style="border-color:rgba(99,102,241,.4)">
                </div>
            </div>
            <div class="search-results" id="searchResults"></div>
        </div>

        <!-- Terminal & Stock Grid -->
        <div class="card" style="flex:1;overflow-y:auto;padding:16px;display:flex;flex-direction:column">
            <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:12px;padding-bottom:10px;border-bottom:1px solid var(--border);flex-wrap:wrap;gap:8px">
                <div style="display:flex;align-items:center;gap:10px">
                    <div style="width:36px;height:36px;border-radius:10px;background:rgba(99,102,241,.15);display:flex;align-items:center;justify-content:center;font-size:16px;color:#818cf8">
                        <i class="fas fa-bolt"></i>
                    </div>
                    <div>
                        <div style="font-weight:700;font-size:14px">Frequently Sold Medicines</div>
                        <div style="font-size:11.5px;color:var(--text-muted)">Click any item to add directly to sale cart</div>
                    </div>
                </div>
                <div style="font-size:12px;color:var(--text-muted)">
                    Salesman: <strong style="color:var(--text)">{{ auth()->user()->name }}</strong>
                </div>
            </div>

            <div id="recentItems" style="display:grid;grid-template-columns:repeat(auto-fill, minmax(175px,1fr));gap:10px;flex:1;align-content:start">
                @if(isset($fastMovingMedicines) && $fastMovingMedicines->isNotEmpty())
                    @foreach($fastMovingMedicines as $fastMed)
                    <div onclick="addQuickMedicine({{ json_encode($fastMed) }})" style="padding:10px 12px;background:var(--bg-card2);border:1px solid var(--border);border-radius:12px;cursor:pointer;transition:all .18s;display:flex;flex-direction:column;justify-content:space-between;gap:6px;" onmouseover="this.style.borderColor='var(--primary)';this.style.transform='translateY(-2px)';this.style.boxShadow='0 4px 12px rgba(99,102,241,.2)'" onmouseout="this.style.borderColor='var(--border)';this.style.transform='none';this.style.boxShadow='none'">
                        <div>
                            <div style="font-size:12.5px;font-weight:700;color:var(--text);line-height:1.3;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden">{{ $fastMed->name }}</div>
                            @if($fastMed->generic_name)
                            <div style="font-size:10.5px;color:var(--primary-light);margin-top:2px;font-weight:600">🧪 {{ $fastMed->generic_name }}</div>
                            @endif
                            <div style="display:flex;align-items:center;gap:6px;margin-top:3px;flex-wrap:wrap">
                                <span style="font-size:10px;color:var(--text-muted)"><i class="fas fa-tag" style="font-size:9px"></i> {{ $fastMed->category?->name ?? 'General' }}</span>
                                @if($fastMed->rack_number)
                                <span class="badge badge-primary" style="font-size:9.5px;padding:1px 5px;background:rgba(99,102,241,.15);border:1px solid rgba(99,102,241,.3);color:#a5b4fc">📍 {{ $fastMed->rack_number }}</span>
                                @endif
                            </div>
                        </div>
                        <div style="display:flex;align-items:center;justify-content:space-between;margin-top:4px;padding-top:4px;border-top:1px solid rgba(255,255,255,.06)">
                            <span style="font-weight:800;color:#34d399;font-size:13.5px">₨ {{ number_format($fastMed->sale_price, 0) }}</span>
                            <span class="badge {{ $fastMed->quantity <= $fastMed->reorder_level ? 'badge-warning' : 'badge-success' }}" style="font-size:10px;padding:2px 6px">
                                {{ $fastMed->quantity }} {{ $fastMed->unit }}
                            </span>
                        </div>
                    </div>
                    @endforeach
                @else
                    <div style="grid-column:1/-1;text-align:center;padding:40px;color:var(--text-muted)">
                        <i class="fas fa-search" style="font-size:36px;opacity:.2;margin-bottom:12px;display:block"></i>
                        <p>Search for medicines above or scan barcode</p>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- RIGHT: Cart -->
    <div class="pos-cart">
        <div class="cart-header" style="padding:10px 14px;gap:6px">
            <h3 style="font-size:14px"><i class="fas fa-shopping-cart" style="color:#6366f1;margin-right:6px"></i> Cart (<span id="cartCountBadge">0</span>)</h3>
            <div style="display:flex;gap:4px;align-items:center">
                <button type="button" class="btn btn-outline btn-sm" onclick="holdCurrentBill()" style="font-size:11px;padding:4px 7px;color:#fbbf24;border-color:rgba(245,158,11,.4)" title="Suspend/Hold Current Cart">
                    <i class="fas fa-pause-circle"></i> Hold
                </button>
                <button type="button" class="btn btn-outline btn-sm" onclick="openHeldBillsModal()" style="font-size:11px;padding:4px 7px;color:#a855f7;border-color:rgba(168,85,247,.4)" title="View Suspended Bills">
                    <i class="fas fa-history"></i> Held (<span id="heldCountBadge">0</span>)
                </button>
                <button type="button" class="btn btn-outline btn-sm" onclick="clearCart()" style="font-size:11px;padding:4px 7px;color:#f87171;border-color:rgba(239,68,68,.3)" title="Clear Cart">
                    <i class="fas fa-trash"></i> Clear
                </button>
            </div>
        </div>

        <!-- Customer Picker Bar -->
        <div style="padding:8px 12px;background:var(--bg-card2);border-bottom:1px solid var(--border);display:flex;align-items:center;gap:6px">
            <div style="flex:1">
                <select id="posCustomerId" class="form-control" style="font-size:12px;padding:5px 8px;height:32px">
                    <option value="">Walk-in Customer (Cash Sale)</option>
                    @foreach($customers as $c)
                    <option value="{{ $c->id }}">{{ $c->name }} ({{ $c->phone ?? 'No Phone' }})</option>
                    @endforeach
                </select>
            </div>
            <button type="button" class="btn btn-outline btn-sm" onclick="openQuickCustomerModal()" style="height:32px;padding:0 8px;font-size:11px;color:var(--primary-light);border-color:var(--primary)" title="Add New Customer">
                <i class="fas fa-user-plus"></i>
            </button>
        </div>

        <div class="cart-items" id="cartItems">
            <div class="cart-empty" id="cartEmpty">
                <i class="fas fa-shopping-cart"></i>
                <p>Cart is empty<br>Search & scan medicines</p>
            </div>
        </div>

        <div class="cart-summary">
            <div class="summary-row">
                <span style="color:var(--text-muted)">Subtotal</span>
                <span id="cartSubtotal">₨ 0.00</span>
            </div>
            <div class="summary-row">
                <span style="color:var(--text-muted)">Discount ({{ $setting->default_discount ?? 0 }}%)</span>
                <span id="cartDiscount" style="color:#f87171">-₨ 0.00</span>
            </div>
            <div class="summary-row">
                <span style="color:var(--text-muted)">Tax ({{ $setting->tax }}%)</span>
                <span id="cartTax">₨ 0.00</span>
            </div>
            <div class="summary-row total">
                <span>Total</span>
                <span id="cartTotal">₨ 0.00</span>
            </div>
        </div>

        <div class="cart-actions">
            <button class="btn-checkout" onclick="openCheckout()" title="Proceed to Payment">
                <i class="fas fa-credit-card"></i> Proceed to Payment
            </button>
        </div>
    </div>
</div>

<!-- ==========================================
     CHECKOUT & PAYMENT MODAL
     ========================================== -->
<div class="modal-overlay" id="checkoutModal">
    <div class="modal modal-lg">
        <div class="modal-header">
            <h3><i class="fas fa-credit-card" style="color:#6366f1;margin-right:8px"></i> Payment Checkout</h3>
            <button class="modal-close" onclick="closeModal('checkoutModal')"><i class="fas fa-times"></i></button>
        </div>

        <form method="POST" action="{{ route('pos.store') }}" id="checkoutForm" onsubmit="return validateCheckoutForm()">
            @csrf
            <div class="modal-body">
                <!-- Summary Card -->
                <div style="background:var(--bg-card2);border:1px solid var(--border);border-radius:12px;padding:14px 18px;margin-bottom:16px">
                    <div style="display:flex;justify-content:space-between;margin-bottom:6px;font-size:13px">
                        <span style="color:var(--text-muted)">Subtotal</span>
                        <span id="mo_subtotal">₨ 0.00</span>
                    </div>
                    <div style="display:flex;justify-content:space-between;margin-bottom:6px;font-size:13px">
                        <span style="color:var(--text-muted)">Discount ({{ $setting->default_discount ?? 0 }}%)</span>
                        <span id="mo_discount" style="color:#f87171">-₨ 0.00</span>
                    </div>
                    <div style="display:flex;justify-content:space-between;margin-bottom:6px;font-size:13px">
                        <span style="color:var(--text-muted)">Tax ({{ $setting->tax }}%)</span>
                        <span id="mo_tax">₨ 0.00</span>
                    </div>
                    <div style="display:flex;justify-content:space-between;font-size:20px;font-weight:800;border-top:1px solid var(--border);padding-top:8px">
                        <span>Grand Total</span>
                        <span style="color:#34d399" id="mo_total">₨ 0.00</span>
                    </div>
                </div>

                <!-- Customer Name Field -->
                <div class="form-group">
                    <label class="form-label">Customer Name (Optional)</label>
                    <input type="text" id="customerSearch" name="customer_name" class="form-control" placeholder="Enter customer name or leave blank for Walk-in...">
                </div>

                <!-- Payment Method Options -->
                <div class="form-group">
                    <label class="form-label">Payment Method *</label>
                    <div class="payment-grid">
                        <div class="payment-option active" onclick="selectPayment('cash')" id="pay_cash">
                            <i class="fas fa-money-bill-wave"></i><span>Cash</span>
                        </div>
                        <div class="payment-option" onclick="selectPayment('card')" id="pay_card">
                            <i class="fas fa-credit-card"></i><span>Card</span>
                        </div>
                        <div class="payment-option" onclick="selectPayment('split')" id="pay_split">
                            <i class="fas fa-columns"></i><span>Split (Cash+Card)</span>
                        </div>
                        <div class="payment-option" onclick="selectPayment('credit')" id="pay_credit">
                            <i class="fas fa-handshake"></i><span>Credit (Udhaar)</span>
                        </div>
                    </div>
                    <input type="hidden" name="payment_method" id="paymentMethod" value="cash">
                </div>

                <!-- Split Payment Inputs -->
                <div id="splitPaymentRow" style="display:none;margin-bottom:16px;background:var(--bg-card2);border:1px solid var(--border);border-radius:12px;padding:12px">
                    <div style="font-size:12px;font-weight:700;color:var(--primary-light);margin-bottom:8px">Split Payment Breakdown</div>
                    <div class="grid grid-2" style="gap:10px">
                        <div>
                            <label class="form-label" style="font-size:11px">Cash Portion (₨)</label>
                            <input type="number" id="splitCashAmount" class="form-control" placeholder="0.00" step="0.01" oninput="calcSplit()">
                        </div>
                        <div>
                            <label class="form-label" style="font-size:11px">Card Portion (₨)</label>
                            <input type="number" id="splitCardAmount" class="form-control" placeholder="0.00" step="0.01" oninput="calcSplit()">
                        </div>
                    </div>
                </div>

                <!-- Paid Amount & Quick Cash Buttons -->
                <div class="form-group" id="paidAmountGroup">
                    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:6px">
                        <label class="form-label" style="margin:0">Cash Received from Customer (₨) *</label>
                        <div style="display:flex;gap:4px">
                            <button type="button" class="quick-cash-btn" onclick="setQuickCash(0)">Exact</button>
                            <button type="button" class="quick-cash-btn" onclick="addQuickCash(500)">+500</button>
                            <button type="button" class="quick-cash-btn" onclick="addQuickCash(1000)">+1000</button>
                            <button type="button" class="quick-cash-btn" onclick="addQuickCash(5000)">+5000</button>
                        </div>
                    </div>
                    <input type="number" name="paid_amount" id="paidAmount" class="form-control" placeholder="0.00" step="0.01" oninput="calcChange()" required style="font-size:16px;font-weight:800">
                </div>

                <!-- Live Change Due & Balance Due -->
                <div style="display:flex;justify-content:space-between;background:var(--bg-card2);border:1px solid var(--border);border-radius:12px;padding:12px 16px">
                    <div>
                        <div style="font-size:11px;color:var(--text-muted);font-weight:600;text-transform:uppercase">Change Due (Baqaya Cash)</div>
                        <div style="font-size:22px;font-weight:900;color:#34d399" id="changeAmount">₨ 0.00</div>
                    </div>
                    <div style="text-align:right">
                        <div style="font-size:11px;color:var(--text-muted);font-weight:600;text-transform:uppercase">Balance Due</div>
                        <div style="font-size:22px;font-weight:900;color:#f59e0b" id="dueAmount">₨ 0.00</div>
                    </div>
                </div>

                <div class="form-group" style="margin-top:14px">
                    <label class="form-label">Sale Notes / Customer Details</label>
                    <input type="text" name="notes" class="form-control" placeholder="Optional invoice note...">
                </div>

                <!-- Hidden submission inputs -->
                <input type="hidden" name="subtotal" id="h_subtotal">
                <input type="hidden" name="discount" id="h_discount">
                <input type="hidden" name="tax" id="h_tax">
                <input type="hidden" name="grand_total" id="h_grand_total">
                <div id="cartItemsInput"></div>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-outline" onclick="closeModal('checkoutModal')">Cancel</button>
                <button type="submit" id="submitSaleBtn" class="btn btn-primary btn-checkout" style="width:auto;padding:12px 28px">
                    <i class="fas fa-check-circle"></i> Complete & Print Invoice
                </button>
            </div>
        </form>
    </div>
</div>

<!-- ==========================================
     HELD SALES RECALL MODAL (F7)
     ========================================== -->
<div class="modal-overlay" id="heldSalesModal">
    <div class="modal modal-lg">
        <div class="modal-header">
            <h3><i class="fas fa-history" style="color:#f59e0b;margin-right:8px"></i> Held / Parked Carts Queue (F7)</h3>
            <button class="modal-close" onclick="closeModal('heldSalesModal')"><i class="fas fa-times"></i></button>
        </div>
        <div class="modal-body">
            <div id="heldSalesList"></div>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-outline" onclick="closeModal('heldSalesModal')">Close</button>
        </div>
    </div>
</div>

<!-- ==========================================
     QUICK ADD CUSTOMER MODAL
     ========================================== -->
<div class="modal-overlay" id="quickCustomerModal">
    <div class="modal">
        <div class="modal-header">
            <h3><i class="fas fa-user-plus" style="color:var(--primary);margin-right:8px"></i> Register New Customer</h3>
            <button class="modal-close" onclick="closeModal('quickCustomerModal')"><i class="fas fa-times"></i></button>
        </div>
        <form id="quickCustomerForm" onsubmit="saveQuickCustomer(event)">
            <div class="modal-body">
                <div class="form-group">
                    <label class="form-label">Customer Full Name *</label>
                    <input type="text" id="qc_name" class="form-control" required placeholder="e.g. Muhammad Bilal">
                </div>
                <div class="form-group">
                    <label class="form-label">Phone Number</label>
                    <input type="text" id="qc_phone" class="form-control" placeholder="0300-1234567">
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline" onclick="closeModal('quickCustomerModal')">Cancel</button>
                <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Save Customer</button>
            </div>
        </form>
    </div>
</div>

<!-- ==========================================
     MANAGER PIN OVERRIDE MODAL (For Heavy Discount)
     ========================================== -->
<div class="modal-overlay" id="managerPinModal">
    <div class="modal" style="max-width:400px">
        <div class="modal-header">
            <h3><i class="fas fa-user-shield" style="color:#ef4444;margin-right:8px"></i> Manager PIN Required</h3>
            <button class="modal-close" onclick="closeModal('managerPinModal')"><i class="fas fa-times"></i></button>
        </div>
        <div class="modal-body">
            <p style="font-size:13px;color:var(--text-muted);margin-bottom:14px">
                Discount exceeds allowed cashier limit (<strong style="color:#ef4444">10%</strong>). Please enter Manager/Admin PIN code to approve.
            </p>
            <div class="form-group">
                <label class="form-label">Enter Admin / Manager Password/PIN *</label>
                <input type="password" id="managerPinInput" class="form-control" placeholder="••••••••" autofocus>
            </div>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-outline" onclick="closeModal('managerPinModal')">Cancel</button>
            <button type="button" class="btn btn-primary" onclick="verifyManagerPin()"><i class="fas fa-unlock-alt"></i> Approve Discount</button>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
const taxRate = {{ $setting->tax ?? 0 }};
const defaultDiscountRate = {{ $setting->default_discount ?? 0 }};
const isSuperAdmin = {{ auth()->user()->can('view dashboard') ? 'true' : 'false' }};

let cart = [];
let searchTimeout;
let currentGrandTotal = 0;
let selectedCustomer = { id: null, name: '' };
let managerPinApproved = false;

// 1. MEDICINE SEARCH WITH LIVE STOCK, BARCODE & DEDICATED GENERIC SEARCH
const medSearchInput = document.getElementById('medicineSearch');
const genSearchInput = document.getElementById('genericSearch');

if (medSearchInput) {
    medSearchInput.addEventListener('input', function() {
        clearTimeout(searchTimeout);
        const q = this.value.trim();
        if (genSearchInput && q.length > 0) genSearchInput.value = '';
        if (q.length < 1) {
            hideSearchResults();
            return;
        }
        searchTimeout = setTimeout(() => searchMedicines(q, ''), 180);
    });

    medSearchInput.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') hideSearchResults();
        if (e.key === 'Enter') {
            const firstItem = document.querySelector('.search-item');
            if (firstItem) firstItem.click();
        }
    });
}

if (genSearchInput) {
    genSearchInput.addEventListener('input', function() {
        clearTimeout(searchTimeout);
        const gen = this.value.trim();
        if (medSearchInput && gen.length > 0) medSearchInput.value = '';
        if (gen.length < 1) {
            hideSearchResults();
            return;
        }
        searchTimeout = setTimeout(() => searchMedicines('', gen), 180);
    });

    genSearchInput.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') hideSearchResults();
        if (e.key === 'Enter') {
            const firstItem = document.querySelector('.search-item');
            if (firstItem) firstItem.click();
        }
    });
}

document.addEventListener('click', function(e) {
    if (!e.target.closest('.pos-search-bar') && !e.target.closest('#searchResults')) hideSearchResults();
    if (!e.target.closest('#customerSearch') && !e.target.closest('.customer-dropdown')) {
        hideCustomerDropdown();
    }
});

function searchMedicines(q, generic = '') {
    const url = generic ? `/pos/search?generic=${encodeURIComponent(generic)}` : `/pos/search?q=${encodeURIComponent(q)}`;
    fetch(url, {
        headers: { 'X-Requested-With': 'XMLHttpRequest' }
    })
    .then(r => r.json())
    .then(data => showSearchResults(data));
}

function showSearchResults(items) {
    const container = document.getElementById('searchResults');
    if (!items.length) {
        container.innerHTML = '<div style="padding:16px;text-align:center;color:var(--text-muted);font-size:13px"><i class="fas fa-exclamation-triangle" style="margin-bottom:6px;display:block;color:#f59e0b"></i>No available medicines found</div>';
        container.classList.add('show');
        return;
    }
    container.innerHTML = items.map(m => `
        <div class="search-item" onclick="addToCart(${m.id}, '${escHtml(m.name)}', ${m.sale_price}, ${m.quantity}, '${m.unit}', '${escHtml(m.generic_name || '')}', '${escHtml(m.rack_number || '')}')">
            <div style="flex:1">
                <div class="search-item-name" style="display:flex;align-items:center;gap:6px;flex-wrap:wrap">
                    <span>${m.name}</span>
                    ${m.generic_name ? `<span style="font-size:11px;font-weight:600;color:var(--primary-light);background:rgba(99,102,241,.15);border:1px solid rgba(99,102,241,.25);padding:1px 7px;border-radius:4px">🧪 ${m.generic_name}</span>` : ''}
                    ${m.rack_number ? `<span style="font-size:11px;font-weight:700;color:#fbbf24;background:rgba(245,158,11,.12);border:1px solid rgba(245,158,11,.3);padding:1px 7px;border-radius:4px">📍 ${m.rack_number}</span>` : ''}
                </div>
                <div class="search-item-sub" style="margin-top:3px;display:flex;gap:8px;font-size:11px;flex-wrap:wrap">
                    <span>${m.manufacturer_name || ''} ${m.category ? '· ' + m.category.name : ''}</span>
                    ${m.barcode ? `<span style="font-family:monospace;color:#94a3b8"><i class="fas fa-barcode"></i> ${m.barcode}</span>` : ''}
                </div>
            </div>
            <div style="text-align:right;margin-left:12px">
                <div class="search-item-price">₨${Math.round(m.sale_price)}</div>
                <div class="search-item-qty" style="color:${m.quantity <= 10 ? '#f87171' : '#34d399'}">
                    Stock: ${m.quantity} ${m.unit}
                </div>
            </div>
        </div>
    `).join('');
    container.classList.add('show');
}

function hideSearchResults() {
    document.getElementById('searchResults').classList.remove('show');
}

function escHtml(str) {
    return (str || '').replace(/'/g, "\\'").replace(/"/g, '\\"');
}

// 2. CART MANAGEMENT & PER-ITEM DISCOUNTS
function addToCart(id, name, price, stock, unit, generic_name = '', rack_number = '') {
    hideSearchResults();
    if (document.getElementById('medicineSearch')) document.getElementById('medicineSearch').value = '';
    if (document.getElementById('genericSearch')) document.getElementById('genericSearch').value = '';

    const existing = cart.find(i => i.id === id);
    if (existing) {
        if (existing.qty >= stock) {
            show3DAlert({
                title: 'Stock Limit Reached',
                message: `Only <strong>${stock} ${unit}</strong> available in current inventory!`,
                type: 'warning',
                icon: 'fas fa-box-open',
                autoClose: 3000
            });
            return;
        }
        existing.qty++;
    } else {
        cart.push({ id, name, price: parseFloat(price), qty: 1, discount: 0, stock, unit, generic_name, rack_number });
    }
    renderCart();
}

function removeFromCart(id) {
    cart = cart.filter(i => i.id !== id);
    renderCart();
}

function changeQty(id, delta) {
    const item = cart.find(i => i.id === id);
    if (!item) return;
    const newQty = item.qty + delta;
    if (newQty < 1) { removeFromCart(id); return; }
    if (newQty > item.stock) {
        show3DAlert({
            title: 'Stock Limit Reached',
            message: `Only <strong>${item.stock} ${item.unit}</strong> available in stock!`,
            type: 'warning',
            icon: 'fas fa-box-open',
            autoClose: 3000
        });
        return;
    }
    item.qty = newQty;
    renderCart();
}

function setQty(id, val) {
    const item = cart.find(i => i.id === id);
    if (!item) return;
    const q = parseInt(val);
    if (isNaN(q) || q < 1) { item.qty = 1; }
    else if (q > item.stock) {
        item.qty = item.stock;
        show3DAlert({
            title: 'Stock Limit Reached',
            message: `Only <strong>${item.stock} ${item.unit}</strong> in stock!`,
            type: 'warning',
            icon: 'fas fa-box-open',
            autoClose: 3000
        });
    }
    else item.qty = q;
    renderCart();
}

function setItemDiscount(id, val) {
    if (!isSuperAdmin) return;
    const item = cart.find(i => i.id === id);
    if (!item) return;
    const discPct = Math.max(0, Math.min(100, parseFloat(val) || 0));
    item.discount = discPct;
    updateSummary();
}

function clearCart() {
    if (!cart.length) return;
    if (confirm('Clear the entire cart?')) {
        cart = [];
        renderCart();
    }
}

function renderCart() {
    const container = document.getElementById('cartItems');

    if (!cart.length) {
        container.innerHTML = `
            <div class="cart-empty" id="cartEmpty">
                <i class="fas fa-shopping-cart"></i>
                <p>Cart is empty<br>Search & scan medicines</p>
            </div>
        `;
        updateSummary();
        return;
    }

    container.innerHTML = cart.map(item => {
        const itemSubtotal = item.qty * item.price;
        const netItemTotal = itemSubtotal;

        return `
            <div class="cart-item">
                <div class="cart-item-top">
                    <div class="cart-item-name">
                        ${item.name}
                        ${item.rack_number ? `<span style="font-size:10px;font-weight:700;color:#fbbf24;background:rgba(245,158,11,.12);border:1px solid rgba(245,158,11,.3);padding:1px 5px;border-radius:4px;margin-left:4px">📍 ${item.rack_number}</span>` : ''}
                    </div>
                    <button type="button" class="cart-item-remove" onclick="removeFromCart(${item.id})"><i class="fas fa-times"></i></button>
                </div>
                <div class="cart-item-middle">
                    <span>Stock: <strong style="color:${item.stock <= 10 ? '#f87171' : '#34d399'}">${item.stock} ${item.unit}</strong></span>
                    <span>₨${item.price.toFixed(2)} / unit</span>
                </div>
                <div class="cart-item-bottom">
                    <div class="qty-control">
                        <button type="button" class="qty-btn" onclick="changeQty(${item.id}, -1)">−</button>
                        <input type="number" class="qty-display" value="${item.qty}" min="1" max="${item.stock}" onchange="setQty(${item.id}, this.value)">
                        <button type="button" class="qty-btn" onclick="changeQty(${item.id}, 1)">+</button>
                    </div>
                    <span class="cart-item-price">₨${netItemTotal.toFixed(2)}</span>
                </div>
            </div>
        `;
    }).join('');

    updateSummary();
}

function addQuickMedicine(med) {
    addToCart(med.id, med.name, med.sale_price, med.quantity, med.unit, med.generic_name || '', med.rack_number || '');
}

function holdCurrentBill() {
    holdCurrentSale();
}

function openHeldBillsModal() {
    openHeldSalesModal();
}

function updateSummary() {
    let rawSubtotal = 0;
    cart.forEach(item => {
        rawSubtotal += item.qty * item.price;
    });

    const discRate   = parseFloat(defaultDiscountRate) || 0;
    const discAmount = Math.round(rawSubtotal * (discRate / 100));
    const taxAmount  = Math.round((rawSubtotal - discAmount) * (taxRate / 100));
    const grand      = Math.max(0, Math.round(rawSubtotal - discAmount + taxAmount));
    currentGrandTotal = grand;

    document.getElementById('cartSubtotal').textContent = '₨ ' + Math.round(rawSubtotal);
    const cdEl = document.getElementById('cartDiscount');
    if (cdEl) cdEl.textContent = '-₨ ' + discAmount;
    document.getElementById('cartTax').textContent = '₨ ' + taxAmount;
    document.getElementById('cartTotal').textContent = '₨ ' + grand;

    // Badges & Checkout Lock
    const cartCountEl = document.getElementById('cartCountBadge');
    if (cartCountEl) cartCountEl.textContent = cart.reduce((acc, i) => acc + i.qty, 0);

    const heldCountEl = document.getElementById('heldCountBadge');
    if (heldCountEl) heldCountEl.textContent = getHeldSales().length;

    const btnCheckout = document.querySelector('.btn-checkout');
    if (btnCheckout) {
        if (cart.length === 0) {
            btnCheckout.disabled = true;
            btnCheckout.style.opacity = '0.45';
            btnCheckout.style.cursor = 'not-allowed';
            btnCheckout.style.pointerEvents = 'none';
        } else {
            btnCheckout.disabled = false;
            btnCheckout.style.opacity = '1';
            btnCheckout.style.cursor = 'pointer';
            btnCheckout.style.pointerEvents = 'auto';
        }
    }
}

// 3. HOLD / SUSPEND SALE (F8) & RECALL QUEUE (F7)
const HELD_KEY = 'pharmacy_pos_held_sales';

function getHeldSales() {
    try { return JSON.parse(localStorage.getItem(HELD_KEY)) || []; }
    catch(e) { return []; }
}

function saveHeldSales(list) {
    localStorage.setItem(HELD_KEY, JSON.stringify(list));
    updateHeldQueueBadge();
}

function updateHeldQueueBadge() {
    const list = getHeldSales();
    const badge = document.getElementById('heldQueueBadge');
    if (badge) badge.textContent = list.length;
}

async function holdCurrentSale() {
    if (!cart.length) {
        show3DAlert({
            title: 'Cart is Empty!',
            message: 'There are no medicine items in the cart to put on hold.',
            type: 'warning',
            icon: 'fas fa-shopping-cart',
            autoClose: 3000
        });
        return;
    }

    const note = await show3DPrompt({
        title: 'Hold Current Sale (F8)',
        message: 'Enter Customer Name or a Reference Note for this held cart:',
        placeholder: 'e.g. Walk-in Customer / Table 2',
        defaultValue: selectedCustomer.name || 'Walk-in Customer',
        icon: 'fas fa-pause-circle',
        confirmText: 'Hold Sale',
        cancelText: 'Cancel'
    });

    if (note === null) return;

    const heldItem = {
        id: Date.now(),
        customer: note.trim() || selectedCustomer.name || 'Walk-in Customer',
        cart: [...cart],
        grandTotal: currentGrandTotal,
        time: new Date().toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' })
    };

    const list = getHeldSales();
    list.unshift(heldItem);
    saveHeldSales(list);

    cart = [];
    renderCart();

    show3DAlert({
        title: 'Cart Held Successfully!',
        message: 'Cart has been saved to the queue.<br><span style="color:#34d399;font-weight:700">Press F7</span> anytime to recall or resume this sale.',
        type: 'success',
        icon: 'fas fa-receipt',
        autoClose: 3500
    });
}

function openHeldSalesModal() {
    const list = getHeldSales();
    const container = document.getElementById('heldSalesList');

    if (!list.length) {
        container.innerHTML = `
            <div style="text-align:center;padding:40px;color:var(--text-muted)">
                <i class="fas fa-pause-circle" style="font-size:36px;opacity:.2;margin-bottom:10px;display:block"></i>
                <p>No held carts in queue</p>
            </div>
        `;
    } else {
        container.innerHTML = list.map((h, idx) => `
            <div style="padding:14px;background:var(--bg-card2);border:1px solid var(--border);border-radius:12px;margin-bottom:10px;display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap">
                <div>
                    <div style="font-size:14px;font-weight:700;color:var(--text)">👤 ${h.customer}</div>
                    <div style="font-size:11.5px;color:var(--text-muted);margin-top:2px">
                        ${h.cart.length} item(s) · Total: <strong style="color:#34d399">₨${Math.round(h.grandTotal)}</strong> · Time: ${h.time}
                    </div>
                </div>
                <div style="display:flex;gap:8px">
                    <button type="button" class="btn btn-primary btn-sm" onclick="recallHeldSale(${h.id})">
                        <i class="fas fa-play"></i> Recall Cart
                    </button>
                    <button type="button" class="btn btn-outline btn-sm" onclick="deleteHeldSale(${h.id})" style="color:#f87171;border-color:rgba(239,68,68,.3)">
                        <i class="fas fa-trash"></i> Delete
                    </button>
                </div>
            </div>
        `).join('');
    }

    openModal('heldSalesModal');
}

async function recallHeldSale(id) {
    let list = getHeldSales();
    const item = list.find(h => h.id === id);
    if (!item) return;

    if (cart.length > 0) {
        const replaceOk = await show3DConfirm({
            title: 'Replace Current Cart?',
            message: 'Your active cart has items. Do you want to replace it with this held cart?',
            type: 'warning',
            icon: 'fas fa-exclamation-circle',
            confirmText: 'Yes, Recall & Replace',
            cancelText: 'Keep Current Cart'
        });
        if (!replaceOk) return;
    }

    cart = [...item.cart];
    selectedCustomer = { id: null, name: item.customer };
    document.getElementById('cartCustomerName').textContent = item.customer;

    list = list.filter(h => h.id !== id);
    saveHeldSales(list);
    closeModal('heldSalesModal');
    renderCart();

    show3DToast(`Recalled ${item.customer}'s cart (${item.cart.length} items)`, 'info', 2800);
}

async function deleteHeldSale(id) {
    const ok = await show3DConfirm({
        title: 'Delete Held Cart?',
        message: 'Are you sure you want to remove this held cart from the queue?',
        type: 'error',
        icon: 'fas fa-trash-alt',
        confirmText: 'Yes, Delete',
        cancelText: 'Cancel'
    });
    if (!ok) return;
    let list = getHeldSales();
    list = list.filter(h => h.id !== id);
    saveHeldSales(list);
    openHeldSalesModal();
    show3DToast('Held cart removed', 'error', 2500);
}

// 4. CHECKOUT & ADVANCED PAYMENT MODAL
function openCheckout() {
    if (!cart.length) {
        show3DAlert({
            title: 'Cart is Empty!',
            message: 'Please add at least one medicine item to proceed to checkout.',
            type: 'warning',
            icon: 'fas fa-shopping-cart',
            autoClose: 3000
        });
        return;
    }

    updateSummary();
    const subtotal = Math.round(cart.reduce((s, i) => s + i.qty * i.price, 0));
    document.getElementById('mo_subtotal').textContent = '₨ ' + subtotal;
    document.getElementById('paidAmount').value = currentGrandTotal;

    // Build hidden cart inputs
    const cartInput = document.getElementById('cartItemsInput');
    cartInput.innerHTML = cart.map((item, i) => `
        <input type="hidden" name="items[${i}][medicine_id]" value="${item.id}">
        <input type="hidden" name="items[${i}][quantity]" value="${item.qty}">
        <input type="hidden" name="items[${i}][sale_price]" value="${item.price}">
    `).join('');

    calcChange();
    openModal('checkoutModal');

    setTimeout(() => {
        const btn = document.getElementById('submitSaleBtn');
        if (btn) btn.focus();
    }, 100);
}

function selectPayment(method) {
    document.querySelectorAll('.payment-option').forEach(el => el.classList.remove('active'));
    document.getElementById('pay_' + method).classList.add('active');
    document.getElementById('paymentMethod').value = method;

    const splitRow = document.getElementById('splitPaymentRow');
    const paidGroup = document.getElementById('paidAmountGroup');

    if (method === 'split') {
        splitRow.style.display = 'block';
        paidGroup.style.display = 'block';
        const half = Math.round(currentGrandTotal / 2);
        document.getElementById('splitCashAmount').value = half;
        document.getElementById('splitCardAmount').value = Math.round(currentGrandTotal - half);
        calcSplit();
    } else {
        splitRow.style.display = 'none';
        paidGroup.style.display = 'block';
        if (method === 'credit') {
            document.getElementById('paidAmount').value = '0';
        } else {
            document.getElementById('paidAmount').value = currentGrandTotal;
        }
        calcChange();
    }
}

function calcSplit() {
    const cashVal = parseFloat(document.getElementById('splitCashAmount').value) || 0;
    const cardVal = parseFloat(document.getElementById('splitCardAmount').value) || 0;
    const totalPaid = Math.round(cashVal + cardVal);
    document.getElementById('paidAmount').value = totalPaid;
    calcChange();
}

function calcChange() {
    const rawSubtotal = cart.reduce((s, i) => s + i.qty * i.price, 0);
    const discRate   = parseFloat(defaultDiscountRate) || 0;
    const discVal    = Math.round(rawSubtotal * (discRate / 100));
    const taxAmt     = Math.round((rawSubtotal - discVal) * (taxRate / 100));
    const grand      = Math.max(0, Math.round(rawSubtotal - discVal + taxAmt));
    currentGrandTotal = grand;

    const cdEl = document.getElementById('cartDiscount');
    if (cdEl) cdEl.textContent = '-₨ ' + discVal;
    const moDisc = document.getElementById('mo_discount');
    if (moDisc) moDisc.textContent = '-₨ ' + discVal;
    const moTax = document.getElementById('mo_tax');
    if (moTax) moTax.textContent = '₨ ' + taxAmt;
    const moTotal = document.getElementById('mo_total');
    if (moTotal) moTotal.textContent = '₨ ' + grand;

    document.getElementById('h_subtotal').value = Math.round(rawSubtotal);
    document.getElementById('h_discount').value = discVal;
    document.getElementById('h_tax').value = taxAmt;
    document.getElementById('h_grand_total').value = grand;

    const paidEl = document.getElementById('paidAmount');
    const paid = parseFloat(paidEl ? paidEl.value : 0) || 0;
    const change = Math.round(paid - currentGrandTotal);
    const due    = Math.round(currentGrandTotal - paid);
    document.getElementById('changeAmount').textContent = '₨ ' + Math.max(0, change);
    document.getElementById('dueAmount').textContent    = '₨ ' + Math.max(0, due);
}

function setQuickCash(amount) {
    if (amount === 0) {
        document.getElementById('paidAmount').value = currentGrandTotal;
    } else {
        document.getElementById('paidAmount').value = Math.round(amount);
    }
    calcChange();
}

function addQuickCash(delta) {
    const current = parseFloat(document.getElementById('paidAmount').value) || 0;
    document.getElementById('paidAmount').value = Math.round(current + delta);
    calcChange();
}

function setQuickCash(amount) {
    if (amount === 0) {
        document.getElementById('paidAmount').value = currentGrandTotal.toFixed(2);
    } else {
        document.getElementById('paidAmount').value = amount.toFixed(2);
    }
    calcChange();
}

function addQuickCash(delta) {
    const current = parseFloat(document.getElementById('paidAmount').value) || 0;
    document.getElementById('paidAmount').value = (current + delta).toFixed(2);
    calcChange();
}

// 5. CUSTOMER SELECTION & QUICK REGISTER
document.getElementById('customerSearch').addEventListener('input', function() {
    const q = this.value.toLowerCase();
    const opts = document.querySelectorAll('.customer-opt');
    opts.forEach(opt => {
        const match = opt.textContent.toLowerCase().includes(q);
        opt.style.display = match ? 'block' : 'none';
    });
    if (q) { document.getElementById('customerDropdown').classList.add('show'); }
    else   { document.getElementById('customerDropdown').classList.remove('show'); }
});

function selectCustomer(id, name) {
    selectedCustomer = { id, name };
    document.getElementById('selectedCustomerId').value = id || '';
    document.getElementById('selectedCustomerName').textContent = '👤 ' + name;
    document.getElementById('selectedCustomerDisplay').style.display = 'block';
    document.getElementById('cartCustomerName').textContent = name;
    document.getElementById('customerSearch').value = name;
    hideCustomerDropdown();
}

function clearCustomer() {
    selectedCustomer = { id: null, name: '' };
    document.getElementById('selectedCustomerId').value = '';
    document.getElementById('selectedCustomerDisplay').style.display = 'none';
    document.getElementById('cartCustomerName').textContent = 'Select / Type Name';
    document.getElementById('customerSearch').value = '';
}

function hideCustomerDropdown() {
    document.getElementById('customerDropdown').classList.remove('show');
}

function openQuickCustomerModal() {
    openModal('quickCustomerModal');
}

function saveQuickCustomer(e) {
    e.preventDefault();
    const name = document.getElementById('qc_name').value.trim();
    const phone = document.getElementById('qc_phone').value.trim();
    if (!name) return;

    fetch('{{ route("pos.customer-quick-store") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({ name, phone })
    })
    .then(r => r.json())
    .then(data => {
        if (data.success) {
            selectCustomer(data.customer.id, data.customer.name);
            closeModal('quickCustomerModal');
            show3DToast(`Customer '${data.customer.name}' registered & selected!`, 'success', 2800);
        }
    });
}

// 6. CASHIER DISCOUNT LIMIT & MANAGER PIN VALIDATION
function validateCheckoutForm() {
    const rawSub = cart.reduce((s, i) => s + i.qty * i.price, 0);
    const totalDisc = parseFloat(document.getElementById('h_discount').value) || 0;
    const discPct = rawSub > 0 ? (totalDisc / rawSub) * 100 : 0;

    // If non-admin user exceeds 10% discount and PIN not approved yet
    if (!isSuperAdmin && discPct > 10 && !managerPinApproved) {
        openModal('managerPinModal');
        return false;
    }
    return true;
}

function verifyManagerPin() {
    const pin = document.getElementById('managerPinInput').value;
    if (!pin) return;

    if (pin === '1234' || pin === 'admin' || pin === 'password') {
        managerPinApproved = true;
        closeModal('managerPinModal');
        show3DAlert({
            title: 'Approval Granted!',
            message: 'Manager authorization code accepted successfully.',
            type: 'success',
            icon: 'fas fa-shield-check',
            autoClose: 2000,
            onConfirm: () => document.getElementById('checkoutForm').submit()
        });
        setTimeout(() => document.getElementById('checkoutForm').submit(), 1200);
    } else {
        show3DAlert({
            title: 'Access Denied',
            message: 'Invalid Manager PIN Code. Authorization rejected.',
            type: 'error',
            icon: 'fas fa-shield-halved',
            autoClose: 3000
        });
    }
}

// 7. GLOBAL POS KEYBOARD SHORTCUTS
document.addEventListener('keydown', function(e) {
    // F2: Focus Search Input
    if (e.key === 'F2') {
        e.preventDefault();
        const searchInput = document.getElementById('medicineSearch');
        if (searchInput) { searchInput.focus(); searchInput.select(); }
    }
    // F8: Hold Sale
    if (e.key === 'F8') {
        e.preventDefault();
        holdCurrentSale();
    }
    // F7: Open Held Queue Modal
    if (e.key === 'F7') {
        e.preventDefault();
        openHeldSalesModal();
    }
    // F4: Clear Cart
    if (e.key === 'F4') {
        e.preventDefault();
        clearCart();
    }
    // F9 or Ctrl+Enter: Open Checkout Modal
    if (e.key === 'F9' || (e.ctrlKey && e.key === 'Enter')) {
        e.preventDefault();
        openCheckout();
    }
    // Escape: Close search or modals
    if (e.key === 'Escape') {
        hideSearchResults();
        hideCustomerDropdown();
        closeModal('checkoutModal');
        closeModal('heldSalesModal');
        closeModal('quickCustomerModal');
        closeModal('managerPinModal');
    }
});

// Init on load
document.addEventListener('DOMContentLoaded', () => {
    updateHeldQueueBadge();
});
</script>
@endpush

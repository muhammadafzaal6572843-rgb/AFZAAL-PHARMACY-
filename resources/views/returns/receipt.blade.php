<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Return Receipt #{{ $return->return_no }} — {{ $setting->pharmacy_name }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
    body {
        font-family: 'Inter', sans-serif;
        background: #f1f5f9;
        color: #0f172a;
        padding: 40px 20px;
    }
    .receipt-card {
        max-width: 540px;
        margin: 0 auto;
        background: #ffffff;
        border-radius: 16px;
        padding: 32px;
        box-shadow: 0 10px 40px rgba(0,0,0,.08);
        border: 1px solid #e2e8f0;
    }
    .receipt-header {
        text-align: center;
        border-bottom: 2px dashed #cbd5e1;
        padding-bottom: 20px;
        margin-bottom: 20px;
    }
    .receipt-header h1 { font-size: 22px; font-weight: 800; color: #0f172a; }
    .receipt-header p { font-size: 12.5px; color: #64748b; margin-top: 4px; }
    .return-badge {
        display: inline-block;
        background: #fef2f2;
        color: #dc2626;
        border: 1px solid #fca5a5;
        font-weight: 700;
        font-size: 13px;
        padding: 4px 14px;
        border-radius: 99px;
        margin-top: 10px;
        text-transform: uppercase;
        letter-spacing: .5px;
    }
    .info-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 12px;
        font-size: 13px;
        margin-bottom: 20px;
        padding-bottom: 16px;
        border-bottom: 1px solid #e2e8f0;
    }
    .info-label { color: #64748b; font-size: 11.5px; text-transform: uppercase; }
    .info-val { font-weight: 700; color: #0f172a; margin-top: 2px; }

    .items-table {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 20px;
        font-size: 13px;
    }
    .items-table th {
        text-align: left;
        padding: 8px 10px;
        background: #f8fafc;
        color: #475569;
        font-weight: 700;
        font-size: 11.5px;
        text-transform: uppercase;
        border-bottom: 1px solid #e2e8f0;
    }
    .items-table td {
        padding: 10px;
        border-bottom: 1px solid #f1f5f9;
    }

    .totals-block {
        background: #fef2f2;
        border: 1px solid #fee2e2;
        border-radius: 12px;
        padding: 16px;
        text-align: right;
        margin-bottom: 24px;
    }
    .totals-row { display: flex; justify-content: space-between; font-size: 14px; margin-bottom: 6px; }
    .totals-row.grand { font-size: 20px; font-weight: 800; color: #dc2626; margin-bottom: 0; padding-top: 6px; border-top: 1px solid #fca5a5; }

    .receipt-footer {
        text-align: center;
        font-size: 12px;
        color: #64748b;
        border-top: 2px dashed #cbd5e1;
        padding-top: 20px;
    }

    .no-print {
        display: flex;
        justify-content: center;
        gap: 12px;
        margin-bottom: 24px;
    }
    @media print {
        body { background: #fff; padding: 0; }
        .receipt-card { box-shadow: none; border: none; padding: 0; max-width: 100%; }
        .no-print { display: none !important; }
    }
    </style>
</head>
<body>

<div class="no-print">
    <button onclick="window.print()" style="padding:10px 20px;background:#6366f1;color:#fff;border:none;border-radius:10px;font-weight:700;cursor:pointer;display:inline-flex;align-items:center;gap:8px">
        <i class="fas fa-print"></i> Print Receipt
    </button>
    <a href="{{ route('returns.index') }}" style="padding:10px 20px;background:#e2e8f0;color:#0f172a;text-decoration:none;border-radius:10px;font-weight:700;display:inline-flex;align-items:center;gap:8px">
        <i class="fas fa-arrow-left"></i> Back to Returns Log
    </a>
</div>

<div class="receipt-card">
    <div class="receipt-header">
        <h1>{{ $setting->pharmacy_name }}</h1>
        <p>{{ $setting->address ?? 'Pharmacy Address' }} · {{ $setting->phone ?? '' }}</p>
        <div class="return-badge"><i class="fas fa-undo"></i> Medicine Return Receipt</div>
    </div>

    <div class="info-grid">
        <div>
            <div class="info-label">Return Receipt #</div>
            <div class="info-val" style="color:#dc2626">{{ $return->return_no }}</div>
        </div>
        <div>
            <div class="info-label">Original Invoice #</div>
            <div class="info-val">{{ $return->sale?->invoice_no ?? 'N/A' }}</div>
        </div>
        <div>
            <div class="info-label">Customer Name</div>
            <div class="info-val">{{ $return->customer?->name ?? 'Walk-in Customer' }}</div>
        </div>
        <div>
            <div class="info-label">Date & Time</div>
            <div class="info-val">{{ $return->created_at->format('M d, Y @ h:i A') }}</div>
        </div>
        <div>
            <div class="info-label">Refund Method</div>
            <div class="info-val" style="text-transform:uppercase">{{ $return->refund_method }}</div>
        </div>
        <div>
            <div class="info-label">Processed By</div>
            <div class="info-val">{{ $return->user?->name ?? 'Staff' }}</div>
        </div>
    </div>

    <table class="items-table">
        <thead>
            <tr>
                <th>Returned Item</th>
                <th style="text-align:center">Qty</th>
                <th style="text-align:right">Price</th>
                <th style="text-align:right">Subtotal</th>
            </tr>
        </thead>
        <tbody>
            @foreach($return->items as $item)
            <tr>
                <td style="font-weight:600">{{ $item->medicine?->print_name ?? $item->medicine?->name ?? 'Medicine' }}</td>
                <td style="text-align:center;font-weight:700">{{ $item->quantity }}</td>
                <td style="text-align:right">₨ {{ number_format($item->unit_price, 2) }}</td>
                <td style="text-align:right;font-weight:700;color:#dc2626">₨ {{ number_format($item->refund_subtotal, 2) }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="totals-block">
        <div class="totals-row grand">
            <span>Total Refund Issued:</span>
            <span>₨ {{ number_format($return->total_refund_amount, 2) }}</span>
        </div>
    </div>

    @if($return->reason)
    <div style="background:#f8fafc;padding:12px;border-radius:10px;font-size:12.5px;margin-bottom:20px;border:1px solid #e2e8f0">
        <strong style="color:#475569">Return Reason:</strong> {{ $return->reason }}
    </div>
    @endif

    <div class="receipt-footer">
        <p>Returned items have been restored to pharmacy stock.</p>
        <p style="margin-top:4px">Thank you for visiting {{ $setting->pharmacy_name }}!</p>
    </div>
</div>

</body>
</html>

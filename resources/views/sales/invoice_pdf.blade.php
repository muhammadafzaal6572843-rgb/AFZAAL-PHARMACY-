<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Invoice {{ $sale->invoice_no }} — {{ $setting->pharmacy_name }}</title>
    <style>
        body { font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif; font-size: 11px; color: #1e293b; margin: 0; padding: 20px; }
        .header { width: 100%; border-bottom: 2px solid #4f46e5; padding-bottom: 12px; margin-bottom: 20px; }
        .logo-title { font-size: 22px; font-weight: bold; color: #4f46e5; }
        .company-info { font-size: 10px; color: #64748b; margin-top: 4px; }
        .invoice-title { font-size: 18px; font-weight: bold; text-align: right; color: #0f172a; }
        .invoice-meta { font-size: 10px; text-align: right; color: #64748b; margin-top: 4px; }

        .bill-table { width: 100%; margin-bottom: 20px; border-collapse: collapse; }
        .bill-table td { width: 50%; vertical-align: top; }
        .box { background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 6px; padding: 10px; }
        .box-title { font-size: 11px; font-weight: bold; color: #475569; text-transform: uppercase; margin-bottom: 4px; }

        .items-table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        .items-table th { background: #4f46e5; color: #ffffff; padding: 8px 10px; font-size: 10px; text-align: left; border: 1px solid #4f46e5; }
        .items-table td { padding: 8px 10px; border: 1px solid #e2e8f0; font-size: 10px; }
        .items-table tr:nth-child(even) { background: #f8fafc; }
        .text-right { text-align: right; }
        .text-center { text-align: center; }

        .totals-table { width: 40%; margin-left: auto; border-collapse: collapse; margin-bottom: 20px; }
        .totals-table td { padding: 5px 10px; font-size: 11px; }
        .grand-total { font-size: 14px; font-weight: bold; color: #4f46e5; border-top: 2px solid #4f46e5; }

        .footer { text-align: center; font-size: 10px; color: #94a3b8; margin-top: 30px; border-top: 1px solid #e2e8f0; padding-top: 10px; }
    </style>
</head>
<body>
    <table class="header">
        <tr>
            <td style="width:50%">
                <div class="logo-title">{{ $setting->pharmacy_name }}</div>
                <div class="company-info">{{ $setting->address }}<br>Phone: {{ $setting->phone }} | Email: {{ $setting->email }}</div>
            </td>
            <td style="width:50%">
                <div class="invoice-title">SALE INVOICE</div>
                <div class="invoice-meta">
                    Invoice #: <strong>{{ $sale->invoice_no }}</strong><br>
                    Date: {{ $sale->created_at->format('d M Y, h:i A') }}<br>
                    Payment Method: <strong>{{ ucfirst($sale->payment_method) }}</strong>
                </div>
            </td>
        </tr>
    </table>

    <table class="bill-table">
        <tr>
            <td style="padding-right:10px">
                <div class="box">
                    <div class="box-title">Customer Information</div>
                    <strong>{{ $sale->customer?->name ?? 'Walk-in Customer' }}</strong><br>
                    Phone: {{ $sale->customer?->phone ?? 'N/A' }}<br>
                    Address: {{ $sale->customer?->address ?? 'N/A' }}
                </div>
            </td>
            <td style="padding-left:10px">
                <div class="box">
                    <div class="box-title">Sale Details</div>
                    Salesman: <strong>{{ $sale->user?->name ?? 'System' }}</strong><br>
                    Status: <strong style="color:{{ $sale->status === 'completed' ? '#059669' : '#d97706' }}">{{ ucfirst($sale->status) }}</strong><br>
                    Notes: {{ $sale->notes ?? 'None' }}
                </div>
            </td>
        </tr>
    </table>

    <table class="items-table">
        <thead>
            <tr>
                <th>#</th>
                <th>Medicine Item</th>
                <th class="text-center">Qty</th>
                <th class="text-right">Unit Price</th>
                <th class="text-right">Subtotal</th>
            </tr>
        </thead>
        <tbody>
            @foreach($sale->items as $index => $item)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td><strong>{{ $item->medicine?->print_name ?? $item->medicine?->name ?? 'Medicine #'.$item->medicine_id }}</strong></td>
                <td class="text-center">{{ $item->quantity }}</td>
                <td class="text-right">{{ $setting->currency_symbol }}{{ number_format($item->sale_price, 2) }}</td>
                <td class="text-right"><strong>{{ $setting->currency_symbol }}{{ number_format($item->subtotal, 2) }}</strong></td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <table class="totals-table">
        <tr>
            <td>Subtotal:</td>
            <td class="text-right">{{ $setting->currency_symbol }}{{ number_format($sale->subtotal, 2) }}</td>
        </tr>
        @if($sale->discount > 0)
        <tr>
            <td>Discount:</td>
            <td class="text-right" style="color:#dc2626">-{{ $setting->currency_symbol }}{{ number_format($sale->discount, 2) }}</td>
        </tr>
        @endif
        @if($sale->tax > 0)
        <tr>
            <td>Tax:</td>
            <td class="text-right">{{ $setting->currency_symbol }}{{ number_format($sale->tax, 2) }}</td>
        </tr>
        @endif
        <tr class="grand-total">
            <td>Grand Total:</td>
            <td class="text-right">{{ $setting->currency_symbol }}{{ number_format($sale->grand_total, 2) }}</td>
        </tr>
        <tr>
            <td>Paid Amount:</td>
            <td class="text-right" style="color:#059669">{{ $setting->currency_symbol }}{{ number_format($sale->paid_amount, 2) }}</td>
        </tr>
        @if($sale->due_amount > 0)
        <tr>
            <td>Due Balance:</td>
            <td class="text-right" style="color:#d97706"><strong>{{ $setting->currency_symbol }}{{ number_format($sale->due_amount, 2) }}</strong></td>
        </tr>
        @endif
    </table>

    <div class="footer">
        Thank you for choosing {{ $setting->pharmacy_name }}! Wish you good health.
    </div>
</body>
</html>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Medicine Returns Report — {{ $setting->pharmacy_name }}</title>
    <style>
        body { font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif; font-size: 11px; color: #1e293b; margin: 0; padding: 20px; }
        .header { width: 100%; border-bottom: 2px solid #ef4444; padding-bottom: 12px; margin-bottom: 20px; }
        .logo-title { font-size: 20px; font-weight: bold; color: #ef4444; }
        .company-info { font-size: 10px; color: #64748b; margin-top: 4px; }
        .report-title { font-size: 16px; font-weight: bold; text-align: right; color: #0f172a; }
        .report-meta { font-size: 10px; text-align: right; color: #64748b; margin-top: 4px; }

        .summary-table { width: 100%; margin-bottom: 20px; border-collapse: collapse; }
        .summary-card { background: #fef2f2; border: 1px solid #fecaca; border-radius: 6px; padding: 12px; text-align: center; }
        .summary-val { font-size: 18px; font-weight: bold; color: #dc2626; }
        .summary-lbl { font-size: 10px; color: #991b1b; text-transform: uppercase; margin-top: 2px; }

        .data-table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        .data-table th { background: #ef4444; color: #ffffff; padding: 8px 10px; font-size: 10px; text-align: left; border: 1px solid #ef4444; }
        .data-table td { padding: 8px 10px; border: 1px solid #e2e8f0; font-size: 10px; }
        .data-table tr:nth-child(even) { background: #f8fafc; }
        .text-right { text-align: right; }
        .text-center { text-align: center; }

        .footer { text-align: center; font-size: 9px; color: #94a3b8; margin-top: 30px; border-top: 1px solid #e2e8f0; padding-top: 10px; }
    </style>
</head>
<body>
    <table class="header">
        <tr>
            <td style="width:50%">
                <div class="logo-title">{{ $setting->pharmacy_name }}</div>
                <div class="company-info">{{ $setting->address }} | Phone: {{ $setting->phone }}</div>
            </td>
            <td style="width:50%">
                <div class="report-title">MEDICINE RETURNS REPORT</div>
                <div class="report-meta">
                    Generated: {{ now()->format('d M Y, h:i A') }}<br>
                    Total Returns: {{ $returns->count() }}
                </div>
            </td>
        </tr>
    </table>

    <table class="summary-table">
        <tr>
            <td style="width:50%;padding-right:8px">
                <div class="summary-card">
                    <div class="summary-val">{{ $returns->count() }}</div>
                    <div class="summary-lbl">Total Returns Recorded</div>
                </div>
            </td>
            <td style="width:50%;padding-left:8px">
                <div class="summary-card">
                    <div class="summary-val">{{ $setting->currency_symbol }}{{ number_format($returns->sum('total_refund_amount'), 2) }}</div>
                    <div class="summary-lbl">Total Refunded Amount</div>
                </div>
            </td>
        </tr>
    </table>

    <table class="data-table">
        <thead>
            <tr>
                <th>Return No</th>
                <th>Original Invoice</th>
                <th>Customer</th>
                <th>Processed By</th>
                <th>Refund Method</th>
                <th>Return Date & Time</th>
                <th class="text-right">Refund Amount</th>
            </tr>
        </thead>
        <tbody>
            @forelse($returns as $ret)
            <tr>
                <td><strong>{{ $ret->return_no }}</strong></td>
                <td>{{ $ret->sale?->invoice_no ?? 'N/A' }}</td>
                <td>{{ $ret->customer?->name ?? 'Walk-in Customer' }}</td>
                <td>{{ $ret->user?->name ?? 'Staff' }}</td>
                <td>{{ ucfirst($ret->refund_method) }}</td>
                <td>{{ $ret->created_at->format('d M Y, h:i A') }}</td>
                <td class="text-right" style="color:#dc2626"><strong>{{ $setting->currency_symbol }}{{ number_format($ret->total_refund_amount, 2) }}</strong></td>
            </tr>
            @empty
            <tr><td colspan="7" class="text-center">No medicine returns found.</td></tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        Generated automatically by {{ $setting->pharmacy_name }} Software System | Confidential
    </div>
</body>
</html>

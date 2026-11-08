<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Quotation {{ $quote->reference }}</title>
</head>
<body style="margin:0;padding:0;background:#f5f5f1;font-family:Arial,Helvetica,sans-serif;color:#171717;">
    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="background:#f5f5f1;padding:32px 0;">
        <tr>
            <td align="center">
                <table role="presentation" width="600" cellspacing="0" cellpadding="0" style="max-width:600px;width:100%;background:#ffffff;">
                    <tr>
                        <td style="background:#171717;padding:24px 32px;color:#ffffff;">
                            <p style="margin:0;font-size:11px;letter-spacing:0.16em;text-transform:uppercase;color:#FFCA08;">Ultra Solutions</p>
                            <h1 style="margin:8px 0 0;font-size:22px;font-weight:600;">Quotation {{ $quote->reference }}</h1>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:28px 32px 8px;font-size:15px;line-height:1.6;">
                            <p style="margin:0 0 12px;">Dear {{ $quote->name }},</p>
                            <p style="margin:0 0 12px;">Thank you for your enquiry{{ $quote->organization ? ' on behalf of '.$quote->organization : '' }}. Please find our quotation below.</p>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:8px 32px;">
                            <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="border-collapse:collapse;font-size:14px;">
                                <thead>
                                    <tr style="background:#f5f5f1;">
                                        <th align="left" style="padding:10px 12px;border-bottom:1px solid #e6e4de;">Item</th>
                                        <th align="right" style="padding:10px 12px;border-bottom:1px solid #e6e4de;">Qty</th>
                                        <th align="right" style="padding:10px 12px;border-bottom:1px solid #e6e4de;">Unit (TZS)</th>
                                        <th align="right" style="padding:10px 12px;border-bottom:1px solid #e6e4de;">Total (TZS)</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($quote->items as $item)
                                        <tr>
                                            <td style="padding:10px 12px;border-bottom:1px solid #eceae4;">{{ $item->label() }}</td>
                                            <td align="right" style="padding:10px 12px;border-bottom:1px solid #eceae4;">{{ number_format($item->quantity) }}</td>
                                            <td align="right" style="padding:10px 12px;border-bottom:1px solid #eceae4;">{{ number_format($item->unit_price) }}</td>
                                            <td align="right" style="padding:10px 12px;border-bottom:1px solid #eceae4;">{{ number_format($item->lineTotal()) }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <td colspan="3" align="right" style="padding:12px;font-weight:bold;">Total (excl. VAT)</td>
                                        <td align="right" style="padding:12px;font-weight:bold;">TZS {{ number_format($quote->total()) }}</td>
                                    </tr>
                                </tfoot>
                            </table>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:8px 32px 28px;font-size:14px;line-height:1.6;color:#5c5c5c;">
                            @if ($quote->admin_notes)
                                <p style="margin:12px 0;white-space:pre-line;">{{ $quote->admin_notes }}</p>
                            @endif
                            @if ($quote->valid_until)
                                <p style="margin:12px 0;">This quotation is valid until <strong style="color:#171717;">{{ $quote->valid_until->format('j F Y') }}</strong>.</p>
                            @endif
                            <p style="margin:20px 0;">
                                <a href="{{ $url }}" style="display:inline-block;background:#FFCA08;color:#171717;text-decoration:none;font-weight:bold;padding:12px 20px;">View quotation online</a>
                            </p>
                            <p style="margin:12px 0;">Reply to this email or call {{ \App\Models\Setting::get('phone') }} to confirm or adjust the order.</p>
                            <p style="margin:12px 0 0;">Ultra Solutions Limited<br>{{ \App\Models\Setting::get('address') }}, {{ \App\Models\Setting::get('po_box') }}, {{ \App\Models\Setting::get('city') }}<br>{{ \App\Models\Setting::get('email') }}</p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>

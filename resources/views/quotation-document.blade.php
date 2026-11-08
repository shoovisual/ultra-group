@php
    use App\Models\QuoteRequest;
    use App\Models\Setting;

    $interRegular = str_replace('\\', '/', public_path('fonts/Inter/Inter-Regular.ttf'));
    $interSemiBold = str_replace('\\', '/', public_path('fonts/Inter/Inter-SemiBold.ttf'));
    $interBold = str_replace('\\', '/', public_path('fonts/Inter/Inter-Bold.ttf'));
    $hasInter = is_file($interRegular);
    $notes = filled($quote->admin_notes) ? $quote->admin_notes : QuoteRequest::DEFAULT_NOTES;
    $issued = $quote->quoted_at ?? $quote->updated_at;
    $address = Setting::get('address');
    $place = trim((Setting::get('po_box') ?? '').', '.(Setting::get('city') ?? ''), ', ');
    $email = Setting::get('email');
    $phone = Setting::get('phone');
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>Quotation {{ $quote->reference }}</title>
    <style>
        @if ($hasInter)
        @font-face {
            font-family: 'Inter';
            font-style: normal;
            font-weight: 400;
            src: url('{{ $interRegular }}') format('truetype');
        }
        @font-face {
            font-family: 'Inter';
            font-style: normal;
            font-weight: 600;
            src: url('{{ $interSemiBold }}') format('truetype');
        }
        @font-face {
            font-family: 'Inter';
            font-style: normal;
            font-weight: 700;
            src: url('{{ $interBold }}') format('truetype');
        }
        @endif

        @page {
            margin: 14mm 14mm 16mm 14mm;
            size: A4 portrait;
        }

        * { box-sizing: border-box; }

        body {
            font-family: 'Inter', DejaVu Sans, sans-serif;
            font-size: 11px;
            color: #171717;
            background: #fff;
        }

        table { border-collapse: collapse; width: 100%; }
        img { border: 0; }
        a { color: inherit; text-decoration: none; }

        .mast td { vertical-align: middle; padding: 0 0 14px; }
        .logo-cell { width: 42%; }
        .logo-cell img { height: 46px; width: auto; }
        .identity { width: 58%; text-align: right; }
        .kicker {
            font-size: 10px;
            font-weight: 600;
            letter-spacing: 1.8px;
            text-transform: uppercase;
            color: #8a8a8a;
        }
        .reference {
            font-size: 22px;
            font-weight: 700;
            letter-spacing: -0.3px;
            line-height: 1.15;
            margin-top: 3px;
        }
        .dates { margin-top: 4px; font-size: 10px; color: #6b6b6b; }

        .rule { border: 0; border-top: 3px solid #FFCA08; margin: 0 0 16px; }

        .parties td { width: 50%; vertical-align: top; padding: 0 0 18px; }
        .parties td + td { padding-left: 18px; }
        .label {
            font-size: 9px;
            font-weight: 600;
            letter-spacing: 1.4px;
            text-transform: uppercase;
            color: #8a8a8a;
        }
        .who { font-weight: 700; font-size: 12px; margin-top: 5px; }
        .line { margin-top: 1px; }
        .muted { color: #6b6b6b; }

        .lines { margin-bottom: 0; }
        .lines th {
            background: #F5F5F1;
            color: #8a8a8a;
            font-weight: 600;
            font-size: 8.5px;
            letter-spacing: 1.1px;
            text-transform: uppercase;
            text-align: left;
            padding: 8px 8px;
        }
        .lines td {
            border-bottom: 1px solid #eceae4;
            padding: 8px;
            vertical-align: middle;
            font-size: 11px;
        }
        .num { text-align: right; white-space: nowrap; }
        .item { font-weight: 600; }

        .sum td { border-bottom: 0; padding-top: 12px; padding-bottom: 4px; }
        .sum-label { text-align: right; font-weight: 700; font-size: 11px; }
        .sum-value {
            text-align: right;
            font-weight: 700;
            font-size: 14px;
            white-space: nowrap;
            background: #FFCA08;
            padding: 8px 10px;
        }

        .notes {
            margin-top: 16px;
            background: #F5F5F1;
            border-left: 3px solid #FFCA08;
            padding: 9px 12px 11px;
            font-size: 10.5px;
            line-height: 1.45;
            color: #3d3d3d;
        }

        .close { margin-top: 22px; }
        .close td { vertical-align: middle; padding: 12px 0 0; border-top: 1px solid #eceae4; }
        .cta {
            width: 1%;
            white-space: nowrap;
            background: #FFCA08;
            font-weight: 700;
            font-size: 11px;
            padding: 9px 14px;
        }
        .call { padding-left: 16px; font-weight: 600; font-size: 11px; }
        .reach { text-align: right; font-size: 10px; color: #6b6b6b; }
    </style>
</head>
<body>
    <table class="mast">
        <tr>
            <td class="logo-cell">
                @if (! empty($logoSrc))
                    <img src="{{ $logoSrc }}" alt="Ultra Solutions" />
                @endif
            </td>
            <td class="identity">
                <div class="kicker">Quotation</div>
                <div class="reference">{{ $quote->reference }}</div>
                <div class="dates">
                    Issued {{ $issued->format('j F Y') }}@if ($quote->valid_until) · Valid until {{ $quote->valid_until->format('j F Y') }}@endif
                </div>
            </td>
        </tr>
    </table>

    <div class="rule"></div>

    <table class="parties">
        <tr>
            <td>
                <div class="label">Prepared for</div>
                <div class="who">{{ $quote->name }}</div>
                @if ($quote->organization)
                    <div class="line">{{ $quote->organization }}</div>
                @endif
                <div class="line muted">{{ $quote->email }}</div>
                @if ($quote->phone)
                    <div class="line muted">{{ $quote->phone }}</div>
                @endif
            </td>
            <td>
                <div class="label">From</div>
                <div class="who">Ultra Solutions Limited</div>
                @if (filled($address))
                    <div class="line">{{ $address }}</div>
                @endif
                @if (filled($place))
                    <div class="line">{{ $place }}</div>
                @endif
                <div class="line muted">{{ $email }}@if (filled($phone)) · {{ $phone }}@endif</div>
            </td>
        </tr>
    </table>

    <table class="lines">
        <thead>
            <tr>
                <th>Item</th>
                <th class="num">Qty</th>
                <th class="num">Unit (TZS)</th>
                <th class="num">Total (TZS)</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($quote->items as $item)
                <tr>
                    <td class="item">{{ $item->label() }}</td>
                    <td class="num">{{ number_format($item->quantity) }}</td>
                    <td class="num">{{ number_format($item->unit_price) }}</td>
                    <td class="num">{{ number_format($item->lineTotal()) }}</td>
                </tr>
            @endforeach
            <tr class="sum">
                <td colspan="3" class="sum-label">Total (excl. VAT)</td>
                <td class="sum-value">TZS {{ number_format($quote->total()) }}</td>
            </tr>
        </tbody>
    </table>

    @if (filled($notes))
        <div class="notes">{!! nl2br(e($notes)) !!}</div>
    @endif

    <table class="close">
        <tr>
            <td class="cta">
                <a href="mailto:{{ $email }}?subject={{ rawurlencode('Quotation '.$quote->reference) }}">Confirm or discuss this quotation</a>
            </td>
            <td class="call">
                @if (filled($phone))
                    Call {{ $phone }}
                @endif
            </td>
            <td class="reach">{{ $email }}</td>
        </tr>
    </table>
</body>
</html>

@php
    $companySetting = \App\Models\CompanySetting::where('status', 1)->orderBy('id', 'desc')->first();

    $company = [
        'name'    => $companySetting->company_name ?? 'Company Name',
        'address' => $companySetting->company_address ?? null,
        'mobile'  => $companySetting->company_mobile ?? null,
        'email'   => $companySetting->company_email ?? null,
    ];

    $logo = null;
    if (!empty($companySetting->company_logo_two)) {
        $logoPath = public_path(\Illuminate\Support\Facades\Storage::url($companySetting->company_logo_two));
        if (file_exists($logoPath)) {
            $logo = 'data:' . mime_content_type($logoPath) . ';base64,' . base64_encode(file_get_contents($logoPath));
        }
    }

    // Amount in words (Lakh / Crore)
    $words = function (int $n) use (&$words) {
        $ones = ['', 'One', 'Two', 'Three', 'Four', 'Five', 'Six', 'Seven', 'Eight', 'Nine', 'Ten',
                 'Eleven', 'Twelve', 'Thirteen', 'Fourteen', 'Fifteen', 'Sixteen', 'Seventeen', 'Eighteen', 'Nineteen'];
        $tens = ['', '', 'Twenty', 'Thirty', 'Forty', 'Fifty', 'Sixty', 'Seventy', 'Eighty', 'Ninety'];

        if ($n < 20) return $ones[$n];
        if ($n < 100) return $tens[intdiv($n, 10)] . ($n % 10 ? ' ' . $ones[$n % 10] : '');
        if ($n < 1000) return $ones[intdiv($n, 100)] . ' Hundred' . ($n % 100 ? ' ' . $words($n % 100) : '');
        if ($n < 100000) return $words(intdiv($n, 1000)) . ' Thousand' . ($n % 1000 ? ' ' . $words($n % 1000) : '');
        if ($n < 10000000) return $words(intdiv($n, 100000)) . ' Lakh' . ($n % 100000 ? ' ' . $words($n % 100000) : '');
        return $words(intdiv($n, 10000000)) . ' Crore' . ($n % 10000000 ? ' ' . $words($n % 10000000) : '');
    };

    $taka = (int) floor($net);
    $paisa = (int) round(($net - $taka) * 100);
    $netInWords = 'Taka ' . ($taka > 0 ? $words($taka) : 'Zero');
    if ($paisa > 0) $netInWords .= ' and ' . $words($paisa) . ' Paisa';
    $netInWords .= ' Only';

    $statusMap  = [0 => 'Pending', 1 => 'Approved', 2 => 'Canceled'];
    $isCanceled = $first->Booking_status == 2;
    $isPaid     = $due <= 0;

    if ($isCanceled)   { $stampText = 'CANCELED'; $stampClass = 'canceled'; }
    elseif ($isPaid)   { $stampText = 'PAID';     $stampClass = 'paid'; }
    else               { $stampText = 'DUE';      $stampClass = 'due'; }
@endphp

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Invoice {{ $booking_no }}</title>
    <style>
        :root {
            --navy: #1f2a44;
            --gold: #b08d57;
            --ink: #2b2b2b;
            --muted: #6b6b6b;
            --line: #d9d4c7;
            --paper: #fffdf8;
        }
        * { box-sizing: border-box; }

        body {
            font-family: Arial, Helvetica, sans-serif;
            background: #e9e6df;
            margin: 0;
            padding: 25px 15px;
            color: var(--ink);
        }

        .invoice {
            max-width: 840px;
            margin: auto;
            background: var(--paper);
            padding: 12px;
            box-shadow: 0 6px 25px rgba(0, 0, 0, .15);
        }
        .frame {
            position: relative;
            border: 3px double var(--navy);
            padding: 28px 34px 30px;
            overflow: hidden;
        }

        /* Header */
        .header {
            display: flex;
            align-items: center;
            gap: 18px;
            padding-bottom: 14px;
            border-bottom: 2px solid var(--navy);
            position: relative;
        }
        .header::after {
            content: "";
            position: absolute;
            left: 0; right: 0; bottom: -6px;
            border-bottom: 1px solid var(--gold);
        }
        .header .logo img { height: 70px; display: block; }
        .header .info { flex: 1; text-align: center; }
        .header .info h1 { margin: 0; font-size: 28px; letter-spacing: 2px; text-transform: uppercase; color: var(--navy); }
        .header .info p { margin: 4px 0 0; font-size: 12.5px; color: var(--muted); line-height: 1.5; }
        .header .spacer { width: 70px; }

        /* Title */
        .title { text-align: center; margin: 26px 0 18px; }
        .title span {
            display: inline-block;
            background: var(--navy);
            color: #fff;
            padding: 7px 44px;
            font-size: 17px;
            font-weight: bold;
            letter-spacing: 7px;
            border-top: 2px solid var(--gold);
            border-bottom: 2px solid var(--gold);
        }

        /* Bill to + meta */
        .info-row { display: flex; gap: 20px; margin-bottom: 18px; font-size: 13.5px; }
        .info-box { flex: 1; border: 1px solid var(--line); padding: 10px 14px; background: #fff; }
        .info-box h4 {
            margin: 0 0 6px;
            font-size: 11px;
            letter-spacing: 2px;
            text-transform: uppercase;
            color: var(--gold);
            border-bottom: 1px solid var(--line);
            padding-bottom: 4px;
        }
        .info-box .row { display: flex; padding: 3px 0; line-height: 1.5; }
        .info-box .row b { width: 105px; color: var(--navy); flex-shrink: 0; }
        .info-box .row span { flex: 1; }

        /* Tables */
        table { width: 100%; border-collapse: collapse; font-size: 13px; }
        .items { margin-bottom: 16px; }
        .items thead th {
            background: var(--navy);
            color: #fff;
            padding: 8px 9px;
            text-align: left;
            font-weight: normal;
            letter-spacing: .4px;
            border: 1px solid var(--navy);
        }
        .items tbody td { padding: 8px 9px; border: 1px solid var(--line); }
        .items tbody tr:nth-child(even) { background: #f8f5ec; }
        td.num, th.num { text-align: right !important; }
        td.ctr, th.ctr { text-align: center !important; }

        /* Bottom */
        .bottom { display: flex; gap: 24px; align-items: flex-start; }
        .bottom .left { flex: 1; }
        .bottom .right { width: 300px; }

        .words {
            border: 1px solid var(--gold);
            background: #faf6ea;
            padding: 10px 14px;
            font-size: 13.5px;
            line-height: 1.6;
            margin-bottom: 14px;
        }
        .words small { display: block; color: var(--gold); text-transform: uppercase; letter-spacing: 2px; font-size: 10.5px; margin-bottom: 2px; }
        .words em { color: var(--navy); font-weight: bold; }

        .pay-title { font-size: 11px; letter-spacing: 2px; text-transform: uppercase; color: var(--gold); margin: 0 0 5px; }
        .pay thead th { background: #f0ebdc; color: var(--navy); padding: 6px 8px; border: 1px solid var(--line); text-align: left; font-weight: bold; font-size: 12px; }
        .pay tbody td { padding: 6px 8px; border: 1px solid var(--line); font-size: 12.5px; }

        .terms { margin-top: 14px; font-size: 11.5px; color: var(--muted); line-height: 1.7; }
        .terms b { color: var(--navy); }

        .summary td { padding: 7px 10px; border-bottom: 1px solid var(--line); }
        .summary td:first-child { color: var(--navy); }
        .summary td:last-child { text-align: right; }
        .summary tr.net td { background: var(--navy); color: #fff; font-weight: bold; font-size: 15px; border-bottom: 0; }
        .summary tr.due td { font-weight: bold; border-top: 2px solid var(--navy); border-bottom: 2px solid var(--navy); }

        /* Stamp */
        .stamp {
            position: absolute;
            right: 55px;
            top: 330px;
            transform: rotate(-14deg);
            border: 3px double;
            padding: 4px 20px;
            font-size: 26px;
            font-weight: bold;
            letter-spacing: 5px;
            opacity: .18;
            pointer-events: none;
        }
        .stamp.paid     { color: #1a7f45; border-color: #1a7f45; }
        .stamp.due      { color: #b3261e; border-color: #b3261e; }
        .stamp.canceled { color: #555;    border-color: #555; }

        .signs { display: flex; justify-content: space-between; margin-top: 65px; font-size: 13px; }
        .signs div { width: 190px; text-align: center; border-top: 1px solid var(--navy); padding-top: 6px; color: var(--navy); }

        .footer {
            margin-top: 26px;
            text-align: center;
            font-size: 11.5px;
            color: var(--muted);
            border-top: 1px solid var(--line);
            padding-top: 10px;
            font-style: italic;
        }

        .actions { text-align: center; margin-top: 22px; }
        .actions button, .actions a {
            display: inline-block;
            padding: 9px 26px;
            border: 0;
            border-radius: 3px;
            cursor: pointer;
            font-family: inherit;
            font-size: 14px;
            text-decoration: none;
            margin: 0 4px;
            color: #fff;
        }
        .btn-print { background: var(--navy); }
        .btn-back  { background: var(--gold); }

        @page { size: A4; margin: 10mm; }
        @media print {
            body { background: #fff; padding: 0; }
            .invoice { box-shadow: none; padding: 0; max-width: 100%; }
            .actions { display: none; }
            * { -webkit-print-color-adjust: exact; print-color-adjust: exact; }
        }
    </style>
</head>

@if (request()->boolean('print'))
<script>
    window.addEventListener('load', function () {
        setTimeout(function () { window.print(); }, 300);
    });
</script>
@endif
<body>
<div class="invoice">
    <div class="frame">

        <div class="stamp {{ $stampClass }}">{{ $stampText }}</div>

        {{-- Header --}}
        <div class="header">
            @if ($logo)
                <div class="logo"><img src="{{ $logo }}" alt="{{ $company['name'] }}"></div>
            @endif
            <div class="info">
                <h1>{{ $company['name'] }}</h1>
                @if (!empty($company['address'])) <p>{{ $company['address'] }}</p> @endif
                <p>
                    @if (!empty($company['mobile'])) Phone: {{ $company['mobile'] }} @endif
                    @if (!empty($company['mobile']) && !empty($company['email'])) &nbsp;|&nbsp; @endif
                    @if (!empty($company['email'])) Email: {{ $company['email'] }} @endif
                </p>
            </div>
            @if ($logo) <div class="spacer"></div> @endif
        </div>

        <div class="title"><span>INVOICE</span></div>

        {{-- Bill to + Invoice info --}}
        <div class="info-row">
            <div class="info-box">
                <h4>Billed To</h4>
                <div class="row"><b>Name</b><span>: {{ $first->customer->customer_name ?? 'N/A' }}</span></div>
                <div class="row"><b>Mobile</b><span>: {{ $first->customer->customer_mobile ?? 'N/A' }}</span></div>
                <div class="row"><b>Address</b><span>: {{ $first->customer->customer_address ?? 'N/A' }}</span></div>
                @if (!empty($first->customer->nid_number))
                    <div class="row"><b>NID</b><span>: {{ $first->customer->nid_number }}</span></div>
                @endif
            </div>
            <div class="info-box">
                <h4>Invoice Details</h4>
                <div class="row"><b>Invoice No</b><span>: INV-{{ $booking_no }}</span></div>
                <div class="row"><b>Booking No</b><span>: {{ $booking_no }}</span></div>
                <div class="row"><b>Invoice Date</b><span>: {{ optional($first->created_at)->format('d-m-Y') }}</span></div>
                <div class="row"><b>Booking Status</b><span>: {{ $statusMap[$first->Booking_status] ?? '-' }}</span></div>
            </div>
        </div>

        {{-- Rooms --}}
        <table class="items">
            <thead>
                <tr>
                    <th class="ctr" style="width:36px">#</th>
                    <th>Room</th>
                    <th>Type</th>
                    <th>Check In</th>
                    <th>Check Out</th>
                    <th class="ctr">Nights</th>
                    <th class="num">Rate / Night</th>
                    <th class="num">Amount</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($bookings as $i => $b)
                    @php
                        $in   = $b->check_in_date  ? \Carbon\Carbon::parse($b->check_in_date)  : null;
                        $out  = $b->check_out_date ? \Carbon\Carbon::parse($b->check_out_date) : null;
                        $rate = $b->total_days > 0 ? $b->total_amount / $b->total_days : $b->total_amount;
                    @endphp
                    <tr>
                        <td class="ctr">{{ $i + 1 }}</td>
                        <td>{{ $b->room->room_number ?? 'N/A' }}</td>
                        <td>{{ $b->room->room_type->type_name ?? '-' }}</td>
                        <td>{{ $in ? $in->format('d-m-Y') . ' / 12:30 PM' : 'N/A' }}</td>
                        <td>{{ $out ? $out->format('d-m-Y') . ' / 11:00 AM' : 'N/A' }}</td>
                        <td class="ctr">{{ $b->total_days }}</td>
                        <td class="num">{{ number_format($rate, 2) }}</td>
                        <td class="num">{{ number_format($b->total_amount, 2) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        {{-- Words / payments / summary --}}
        <div class="bottom">
            <div class="left">
                <div class="words">
                    <small>Net payable in words</small>
                    <em>{{ $netInWords }}</em>
                </div>

                <p class="pay-title">Payment History</p>
                <table class="pay">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Method</th>
                            <th>Trx / Ref</th>
                            <th class="num">Amount</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($payments as $p)
                            <tr>
                                <td>{{ \Carbon\Carbon::parse($p->payment_date ?? $p->created_at)->format('d-m-Y') }}</td>
                                <td>{{ $p->paymentMethod->name ?? '-' }}</td>
                                <td>{{ $p->transaction_id ?: '-' }}</td>
                                <td class="num">{{ number_format($p->amount, 2) }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="4" style="text-align:center; color:#888;">No payment received yet</td></tr>
                        @endforelse
                    </tbody>
                </table>

                <div class="terms">
                    <b>Terms &amp; Conditions:</b><br>
                    1. Check-in time: 12:30 PM | Check-out time: 11:00 AM.<br>
                    2. Paid amount is non-refundable unless agreed by management.<br>
                    3. Please bring this invoice during check-in.
                </div>
            </div>

            <div class="right">
                <table class="summary">
                    <tr><td>Sub Total</td><td>{{ number_format($gross, 2) }}</td></tr>
                    <tr><td>Discount</td><td>- {{ number_format($discount, 2) }}</td></tr>
                    <tr class="net"><td>Net Payable</td><td>{{ number_format($net, 2) }}</td></tr>
                    <tr><td>Total Paid</td><td>{{ number_format($paid, 2) }}</td></tr>
                    <tr class="due"><td>Balance Due</td><td>{{ number_format($due, 2) }}</td></tr>
                </table>
            </div>
        </div>

        <div class="signs">
            <div>Customer Signature</div>
            <div>Authorized Signature</div>
        </div>

        <div class="footer">
            Thank you for choosing us. This is a computer generated invoice.
        </div>
    </div>

    <div class="actions">
        <button class="btn-print" onclick="window.print()">Print Invoice</button>
        <a class="btn-back" href="{{ route('booking.index') }}">Back</a>
    </div>
</div>
</body>
</html>
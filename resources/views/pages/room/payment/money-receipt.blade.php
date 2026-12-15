@php
    // Company info (login thakuk ba na thakuk, error dibe na)
    $companySetting = \App\Models\CompanySetting::where('status', 1)->orderBy('id', 'desc')->first();

    $data = [
        'company_name'    => $companySetting->company_name ?? 'Company Name',
        'company_address' => $companySetting->company_address ?? null,
        'company_mobile'  => $companySetting->company_mobile ?? null,
        'company_email'   => $companySetting->company_email ?? null,
    ];

    // Logo
    $imageDataUri = null;
    if (!empty($companySetting->company_logo_two)) {
        $imagePath = public_path(\Illuminate\Support\Facades\Storage::url($companySetting->company_logo_two));
        if (file_exists($imagePath)) {
            $imageDataUri = 'data:' . mime_content_type($imagePath) . ';base64,' . base64_encode(file_get_contents($imagePath));
        }
    }

    // Amount in words (Lakh / Crore system)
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

    $amt   = (float) $payment->amount;
    $taka  = (int) floor($amt);
    $paisa = (int) round(($amt - $taka) * 100);

    $amountInWords = 'Taka ' . ($taka > 0 ? $words($taka) : 'Zero');
    if ($paisa > 0) {
        $amountInWords .= ' and ' . $words($paisa) . ' Paisa';
    }
    $amountInWords .= ' Only';

    // Payment method info
    $method     = $payment->paymentMethod ?? null;
    $methodName = $method->name ?? 'N/A';
    $refLabel   = ($method->type ?? null) === 'bank' ? 'Ref No' : 'Trx ID';
    $refValue   = $payment->transaction_id
        ? $payment->transaction_id . ($payment->sender_number ? ' (' . $payment->sender_number . ')' : '')
        : null;

    $isPaid = $dueAmount <= 0;
@endphp

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Money Receipt #{{ str_pad($payment->id, 5, '0', STR_PAD_LEFT) }}</title>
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

        .receipt {
            position: relative;
            max-width: 800px;
            margin: auto;
            background: var(--paper);
            padding: 12px;
            box-shadow: 0 6px 25px rgba(0, 0, 0, .15);
        }

        /* Double classic border */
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
        .header .logo img { height: 70px; width: auto; display: block; }
        .header .info { flex: 1; text-align: center; }
        .header .info h1 {
            margin: 0;
            font-size: 28px;
            letter-spacing: 2px;
            text-transform: uppercase;
            color: var(--navy);
        }
        .header .info p { margin: 4px 0 0; font-size: 12.5px; color: var(--muted); line-height: 1.5; }
        .header.no-logo .info { text-align: center; }
        .header .spacer { width: 70px; }

        /* Title */
        .title { text-align: center; margin: 26px 0 20px; }
        .title span {
            display: inline-block;
            background: var(--navy);
            color: #fff;
            padding: 7px 38px;
            font-size: 16px;
            font-weight: bold;
            letter-spacing: 5px;
            border-top: 2px solid var(--gold);
            border-bottom: 2px solid var(--gold);
        }

        /* Meta */
        .meta {
            display: flex;
            justify-content: space-between;
            gap: 20px;
            font-size: 14px;
            margin-bottom: 18px;
        }
        .meta .col { width: 50%; }
        .meta .row { display: flex; padding: 5px 0; border-bottom: 1px dotted var(--line); }
        .meta .row b { width: 120px; color: var(--navy); font-weight: bold; }
        .meta .row span { flex: 1; word-break: break-all; }

        /* Tables */
        table { width: 100%; border-collapse: collapse; font-size: 13.5px; }
        .items { margin-bottom: 16px; }
        .items thead th {
            background: var(--navy);
            color: #fff;
            padding: 8px 10px;
            text-align: left;
            font-weight: normal;
            letter-spacing: .5px;
            border: 1px solid var(--navy);
        }
        .items tbody td { padding: 8px 10px; border: 1px solid var(--line); }
        .items tbody tr:nth-child(even) { background: #f8f5ec; }
        td.num, th.num { text-align: right !important; }
        td.ctr, th.ctr { text-align: center !important; }

        /* Bottom section */
        .bottom { display: flex; gap: 24px; align-items: flex-start; }
        .bottom .left { flex: 1; }
        .bottom .right { width: 300px; }

        .words {
            border: 1px solid var(--gold);
            background: #faf6ea;
            padding: 10px 14px;
            font-size: 13.5px;
            line-height: 1.6;
        }
        .words small {
            display: block;
            color: var(--gold);
            text-transform: uppercase;
            letter-spacing: 2px;
            font-size: 10.5px;
            margin-bottom: 2px;
        }
        .words em { color: var(--navy); font-style: italic; font-weight: bold; }

        .note { margin-top: 12px; font-size: 12px; color: var(--muted); line-height: 1.6; }

        .summary td { padding: 7px 10px; border-bottom: 1px solid var(--line); }
        .summary td:first-child { color: var(--navy); }
        .summary td:last-child { text-align: right; }
        .summary tr.received td {
            background: var(--navy);
            color: #fff;
            font-weight: bold;
            font-size: 15px;
            border-bottom: 0;
        }
        .summary tr.due td { font-weight: bold; border-top: 2px solid var(--navy); border-bottom: 2px solid var(--navy); }

        /* Stamp */
        .stamp {
            position: absolute;
            right: 60px;
            top: 255px;
            transform: rotate(-14deg);
            border: 3px double;
            padding: 4px 18px;
            font-size: 22px;
            font-weight: bold;
            letter-spacing: 4px;
            opacity: .22;
            pointer-events: none;
        }
        .stamp.paid { color: #1a7f45; border-color: #1a7f45; }
        .stamp.partial { color: #b26a00; border-color: #b26a00; }

        /* Signatures */
        .signs { display: flex; justify-content: space-between; margin-top: 70px; font-size: 13px; }
        .signs div {
            width: 190px;
            text-align: center;
            border-top: 1px solid var(--navy);
            padding-top: 6px;
            color: var(--navy);
        }

        .footer {
            margin-top: 28px;
            text-align: center;
            font-size: 11.5px;
            color: var(--muted);
            border-top: 1px solid var(--line);
            padding-top: 10px;
            font-style: italic;
        }

        /* Buttons */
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
        .btn-back { background: var(--gold); }

        @page { size: A4; margin: 10mm; }

        @media print {
            body { background: #fff; padding: 0; }
            .receipt { box-shadow: none; padding: 0; max-width: 100%; }
            .actions { display: none; }
            * { -webkit-print-color-adjust: exact; print-color-adjust: exact; }
        }
    </style>
</head>
<body>
    <div class="receipt">
        <div class="frame">

            {{-- Stamp --}}
            <div class="stamp {{ $isPaid ? 'paid' : 'partial' }}">{{ $isPaid ? 'PAID' : 'PARTIAL' }}</div>

            {{-- Header --}}
            <div class="header {{ $imageDataUri ? '' : 'no-logo' }}">
                @if ($imageDataUri)
                    <div class="logo"><img src="{{ $imageDataUri }}" alt="{{ $data['company_name'] }}"></div>
                @endif

                <div class="info">
                    <h1>{{ $data['company_name'] }}</h1>
                    @if (!empty($data['company_address']))
                        <p>{{ $data['company_address'] }}</p>
                    @endif
                    <p>
                        @if (!empty($data['company_mobile'])) Phone: {{ $data['company_mobile'] }} @endif
                        @if (!empty($data['company_mobile']) && !empty($data['company_email'])) &nbsp;|&nbsp; @endif
                        @if (!empty($data['company_email'])) Email: {{ $data['company_email'] }} @endif
                    </p>
                </div>

                @if ($imageDataUri)
                    <div class="spacer"></div>
                @endif
            </div>

            {{-- Title --}}
            <div class="title"><span>MONEY RECEIPT</span></div>

            {{-- Meta --}}
            <div class="meta">
                <div class="col">
                    <div class="row"><b>Receipt No</b><span>: {{ str_pad($payment->id, 5, '0', STR_PAD_LEFT) }}</span></div>
                    <div class="row"><b>Booking No</b><span>: {{ $bookingNo }}</span></div>
                    <div class="row"><b>Customer</b><span>: {{ $firstBooking->customer->customer_name ?? 'N/A' }}</span></div>
                    <div class="row"><b>Paid Via</b><span>: <strong>{{ $methodName }}</strong></span></div>
                </div>
                <div class="col">
                    <div class="row"><b>Date</b><span>: {{ $payment->created_at->format('d-m-Y') }}</span></div>
                    <div class="row"><b>Time</b><span>: {{ $payment->created_at->format('h:i A') }}</span></div>
                    <div class="row"><b>Phone</b><span>: {{ $firstBooking->customer->customer_mobile ?? 'N/A' }}</span></div>
                    @if ($refValue)
                        <div class="row"><b>{{ $refLabel }}</b><span>: {{ $refValue }}</span></div>
                    @else
                        <div class="row"><b>Received By</b><span>: {{ $payment->receiver->name ?? 'N/A' }}</span></div>
                    @endif
                </div>
            </div>

            {{-- Room / booking details --}}
            <table class="items">
                <thead>
                    <tr>
                        <th class="ctr" style="width:40px">#</th>
                        <th>Room No</th>
                        <th>Check In</th>
                        <th>Check Out</th>
                        <th class="ctr">Nights</th>
                        <th class="num">Amount</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($bookings as $i => $b)
                        @php
                            $in  = $b->check_in_date  ? \Carbon\Carbon::parse($b->check_in_date)  : null;
                            $out = $b->check_out_date ? \Carbon\Carbon::parse($b->check_out_date) : null;
                        @endphp
                        <tr>
                            <td class="ctr">{{ $i + 1 }}</td>
                            <td>{{ $b->room->room_number ?? 'N/A' }}</td>
                            <td>{{ $in ? $in->format('d-m-Y') . ' / 12:30 PM' : 'N/A' }}</td>
                            <td>{{ $out ? $out->format('d-m-Y') . ' / 11:00 AM' : 'N/A' }}</td>
                            <td class="ctr">{{ $b->total_days }}</td>
                            <td class="num">{{ number_format($b->total_amount, 2) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            {{-- Words + Summary --}}
            <div class="bottom">
                <div class="left">
                    <div class="words">
                        <small>Amount in words</small>
                        <em>{{ $amountInWords }}</em>
                    </div>
                    <div class="note">
                        <b>Note:</b> Check-in time: 12:30 PM | Check-out time: 11:00 AM.<br>
                        Received amount is non-refundable unless agreed by management.
                    </div>
                </div>

                <div class="right">
                    <table class="summary">
                        <tr><td>Total Amount</td><td>{{ number_format($bookingTotalSum, 2) }}</td></tr>
                        <tr><td>Discount</td><td>- {{ number_format($discount, 2) }}</td></tr>
                        <tr><td>Previously Paid</td><td>{{ number_format($paidTillNow - $payment->amount, 2) }}</td></tr>
                        <tr class="received"><td>Received Now</td><td>{{ number_format($payment->amount, 2) }}</td></tr>
                        <tr><td>Total Paid</td><td>{{ number_format($paidTillNow, 2) }}</td></tr>
                        <tr class="due"><td>Due Amount</td><td>{{ number_format($dueAmount, 2) }}</td></tr>
                    </table>
                </div>
            </div>

            {{-- Signatures --}}
            <div class="signs">
                <div>Customer Signature</div>
                <div>Authorized Signature</div>
            </div>

            <div class="footer">
                Thank you for staying with us. This is a computer generated receipt.
            </div>
        </div>

        <div class="actions">
            <button class="btn-print" onclick="window.print()">Print Receipt</button>
            <a class="btn-back" href="{{ route('payment.edit', $bookingNo) }}">Back</a>
        </div>
    </div>
</body>
</html>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>Finance Report</title>
    <style>
        @page { margin: 25px 25px 35px 25px; }
        body { font-family: DejaVu Sans, sans-serif; font-size: 10px; color: #000; line-height: 1.3; }

        .pdf_title { text-align: center; font-size: 15px; font-weight: bold; margin: 8px 0 2px; }
        .date-range { text-align: center; font-size: 10px; margin-bottom: 10px; }
        .section-title { font-size: 12px; font-weight: bold; margin: 14px 0 5px; }

        table.data { width: 100%; border-collapse: collapse; table-layout: fixed; }
        table.data th, table.data td { border: 1px solid #444; padding: 4px 5px; word-wrap: break-word; }
        table.data th { background: #f2f2f2; text-align: center; font-weight: bold; }
        table.data thead { display: table-header-group; }
        table.data tr { page-break-inside: avoid; }
        table.data tr.total-row th,
        table.data tr.total-row td { background: #e9ecef; font-weight: bold; }

        .text-end { text-align: right; }
        .text-center { text-align: center; }
        .text-left { text-align: left; }

        .summary-box { width: 48%; float: right; margin-top: 18px; border: 1px solid #444; padding: 6px 8px; }
        .summary-box table { width: 100%; border-collapse: collapse; }
        .summary-box th { text-align: left; padding: 3px 4px; width: 40%; }
        .summary-box td { text-align: right; padding: 3px 4px; }
        .summary-box tr.profit th, .summary-box tr.profit td { border-top: 2px solid #000; font-size: 11px; font-weight: bold; }
        .clear { clear: both; }
    </style>
</head>
<body>

@include('pages.pdf.partials.header_pdf')

<div class="pdf_title">Finance Report</div>
<div class="date-range">
    Date Range: <strong>{{ \Carbon\Carbon::parse($from)->format('d-m-Y') }}</strong>
    to <strong>{{ \Carbon\Carbon::parse($to)->format('d-m-Y') }}</strong>
</div>

{{-- ============ INCOME ============ --}}
<div class="section-title">Income from Bookings</div>
<table class="data">
    <thead>
        <tr>
            <th style="width:6%">SL</th>
            <th style="width:20%">Booking No</th>
            <th style="width:14%">Room(s)</th>
            <th style="width:15%">Total (BDT)</th>
            <th style="width:15%">Paid (BDT)</th>
            <th style="width:15%">Extra Paid (BDT)</th>
            <th style="width:15%">Due (BDT)</th>
        </tr>
    </thead>
    <tbody>
        @forelse($bookings as $b)
        <tr>
            <td class="text-center">{{ $loop->iteration }}</td>
            <td class="text-left">{{ $b->booking_no }}</td>
            <td class="text-center">{{ $b->room_numbers }}</td>
            <td class="text-end">{{ number_format($b->total_amount, 2) }}</td>
            <td class="text-end">{{ number_format($b->paid_amount, 2) }}</td>
            <td class="text-end">{{ number_format($b->extra, 2) }}</td>
            <td class="text-end">{{ number_format($b->due, 2) }}</td>
        </tr>
        @empty
        <tr><td colspan="7" class="text-center">No data found</td></tr>
        @endforelse

        <tr class="total-row">
            <td colspan="3" class="text-end">Total</td>
            <td class="text-end">{{ number_format($totalAmount, 2) }}</td>
            <td class="text-end">{{ number_format($totalPaid, 2) }}</td>
            <td class="text-end">{{ number_format($totalExtra, 2) }}</td>
            <td class="text-end">{{ number_format($totalDue, 2) }}</td>
        </tr>
    </tbody>
</table>

{{-- ============ EXPENSE ============ --}}
<div class="section-title">Expenses</div>
<table class="data">
    <thead>
        <tr>
            <th style="width:6%">SL</th>
            <th style="width:16%">Voucher No</th>
            <th style="width:14%">Date</th>
            <th style="width:22%">Account</th>
            <th style="width:24%">Narration</th>
            <th style="width:18%">Amount (BDT)</th>
        </tr>
    </thead>
    <tbody>
        @forelse($expenses as $e)
        <tr>
            <td class="text-center">{{ $loop->iteration }}</td>
            <td class="text-left">{{ $e->voucher_no }}</td>
            <td class="text-center">{{ \Carbon\Carbon::parse($e->transaction_date)->format('d-m-Y') }}</td>
            <td class="text-left">{{ $e->to_acc_name }}</td>
            <td class="text-left">{{ $e->narration }}</td>
            <td class="text-end">{{ number_format($e->amount, 2) }}</td>
        </tr>
        @empty
        <tr><td colspan="6" class="text-center">No data found</td></tr>
        @endforelse

        <tr class="total-row">
            <td colspan="5" class="text-end">Total Expense</td>
            <td class="text-end">{{ number_format($expense, 2) }}</td>
        </tr>
    </tbody>
</table>

{{-- ============ SUMMARY ============ --}}
<div class="summary-box">
    <table>
        <tr><th>Total Income</th><td>{{ number_format($income, 2) }} BDT</td></tr>
        <tr><th>Total Expense</th><td>{{ number_format($expense, 2) }} BDT</td></tr>
        <tr class="profit"><th>Net Profit</th><td>{{ number_format($profit, 2) }} BDT</td></tr>
        <tr><th>In Words</th><td>{{ function_exists('numberToWord') ? numberToWord($profit) : '' }}</td></tr>
    </table>
</div>
<div class="clear"></div>

</body>
</html>
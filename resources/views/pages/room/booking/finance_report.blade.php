<x-default-layout>
    <style>
        /* Table styling */
        table { border-collapse: collapse; width: 100%; }
        table, th, td { border: 1px solid #000 !important; }
        th, td { padding: 8px; text-align: center; }
        .table-no-border, .table-no-border th, .table-no-border td { border: none !important; box-shadow: none !important; }

        /* Card styling */
        .card { border: 1px solid #dee2e6; border-radius: 0.35rem; margin-bottom: 1.5rem; }
        .card-header { background-color: #f8f9fa; font-weight: 600; font-size: 16px; padding: 0.75rem 1rem; border-bottom: 1px solid #dee2e6; }
        .card-body { padding: 1rem; }
        .table th { font-weight: 600; background-color: #e9ecef; }
        .text-end { text-align: right !important; }
        .text-start { text-align: left !important; }
        .totals { background-color: #f1f3f5; font-weight: 600; }
        h3 { font-weight: 600; margin-bottom: 1.5rem; }
        button.btn-dark { background-color: #343a40; border-color: #343a40; }
    </style>

    <div class="container my-4">
        <h3>Finance Report</h3>

        {{-- Filter + PDF --}}
        <form method="GET" action="{{ route('finance.report') }}" class="row g-3 mb-4 align-items-end">
            <div class="col-md-3">
                <label>From Date</label>
                <input type="date" name="from_date" value="{{ $from ?? '' }}" class="form-control" required>
            </div>
            <div class="col-md-3">
                <label>To Date</label>
                <input type="date" name="to_date" value="{{ $to ?? '' }}" class="form-control" required>
            </div>
            <div class="col-md-2">
                <button class="btn btn-dark w-100">Generate Report</button>
            </div>
            <div class="col-md-2"></div>
            <div class="col-md-2 text-end">
                @if(!empty($from) && !empty($to))
                    <a href="{{ route('finance.report.pdf', ['from_date' => $from, 'to_date' => $to]) }}" target="_blank" class="btn btn-dark w-100">Download PDF</a>
                @endif
            </div>
        </form>

        {{-- Income Table --}}
        @if(count($bookings))
        {{-- Income Table --}}
<div class="card">
    <div class="card-header">
        Income from Bookings <small>(Date Range: {{ $from }} to {{ $to }})</small>
    </div>
    <div class="card-body p-0">
        <table class="table text-center mb-0">
            <thead>
                <tr>
                    <th>SL</th>
                    <th>Booking No</th>
                    <th>Room(s)</th>
                    <th>Total Amount (BDT)</th>
                    <th>Paid Amount (BDT)</th>
                    <th>Extra Paid (BDT)</th>
                    <th>Due Amount (BDT)</th>
                </tr>
            </thead>
            <tbody>
                @forelse($bookings as $b)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td class="text-start">{{ $b->booking_no }}</td>
                    <td>{{ $b->room_numbers }}</td>
                    <td class="text-end">{{ number_format($b->total_amount, 2) }}</td>
                    <td class="text-end">{{ number_format($b->paid_amount, 2) }}</td>
                    <td class="text-end">{{ number_format($b->extra, 2) }}</td>
                    <td class="text-end">{{ number_format($b->due, 2) }}</td>
                </tr>
                @empty
                <tr><td colspan="7">No data found</td></tr>
                @endforelse
                <tr class="totals">
                    <td colspan="3" class="text-end">Total</td>
                    <td class="text-end">{{ number_format($totalAmount, 2) }}</td>
                    <td class="text-end">{{ number_format($totalPaid, 2) }}</td>
                    <td class="text-end">{{ number_format($totalExtra, 2) }}</td>
                    <td class="text-end">{{ number_format($totalDue, 2) }}</td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

{{-- Expense Table --}}
<div class="card">
    <div class="card-header">
        Expenses <small>(Date Range: {{ $from }} to {{ $to }})</small>
    </div>
    <div class="card-body p-0">
        <table class="table text-center mb-0">
            <thead>
                <tr>
                    <th>SL</th>
                    <th>Voucher No</th>
                    <th>Date</th>
                    <th>Account</th>
                    <th>Narration</th>
                    <th>Amount (BDT)</th>
                </tr>
            </thead>
            <tbody>
                @forelse($expenses as $e)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td class="text-start">{{ $e->voucher_no }}</td>
                    <td>{{ \Carbon\Carbon::parse($e->transaction_date)->format('d-m-Y') }}</td>
                    <td class="text-start">{{ $e->to_acc_name }}</td>
                    <td class="text-start">{{ $e->narration }}</td>
                    <td class="text-end">{{ number_format($e->amount, 2) }}</td>
                </tr>
                @empty
                <tr><td colspan="6">No data found</td></tr>
                @endforelse
                <tr class="totals">
                    <td colspan="5" class="text-end">Total Expense</td>
                    <td class="text-end">{{ number_format($expense, 2) }}</td>
                </tr>
            </tbody>
        </table>
    </div>
</div>
        @endif

        {{-- Profit Summary --}}
        <div class="card">
            <div class="card-header">
                Profit Summary <small>(Date Range: {{ $from }} to {{ $to }})</small>
            </div>
            <div class="card-body">
               <table class="table table-no-border mb-0" style="width: auto; margin-left: auto;">
                    <tr>
                        <th class="text-end" style="font-weight: 600; padding-right: 15px;">Total Income:</th>
                        <td class="text-end" style="font-weight: 600;">{{ number_format($income,2) }} BDT</td>
                    </tr>
                    <tr>
                        <th class="text-end" style="font-weight: 600; padding-right: 15px;">Total Expense:</th>
                        <td class="text-end" style="font-weight: 600;">{{ number_format($expense,2) }} BDT</td>
                    </tr>
                    <tr>
                        <th class="text-end" style="font-weight: 600; padding-right: 15px;">Profit:</th>
                        <td class="text-end" style="font-weight: 600;">{{ number_format($profit,2) }} BDT</td>
                    </tr>
                    <tr>
                        <th class="text-end" style="font-weight: 600; padding-right: 15px;">Total in Words:</th>
                        <td class="text-end" style="font-weight: 600;">
                            {{ function_exists('numberToWord') ? numberToWord($profit) : '' }}
                        </td>
                    </tr>
                </table>
            </div>
        </div>

    </div>
</x-default-layout>

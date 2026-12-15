@php
    $paymentMethods = $paymentMethods ?? \App\Models\PaymentMethod::active()->get();

    $totalAmountSum = (float) ($bookingTotalSum ?? 0);
    $discountAmount = (float) ($discount ?? ($firstBooking->discount_amount ?? 0));
    $receivedSum    = (float) ($totalReceivedSum ?? 0);
    $netPayable     = $totalAmountSum - $discountAmount;
    $dueNow         = round((float) ($dueAmount ?? ($netPayable - $receivedSum)), 2);
    $paidPercent    = $netPayable > 0 ? min(100, (int) round($receivedSum / $netPayable * 100)) : 100;

    $statusLabel = $dueNow <= 0 ? 'Paid' : ($receivedSum > 0 ? 'Partially Paid' : 'Unpaid');
    $statusClass = $dueNow <= 0 ? 'is-paid' : ($receivedSum > 0 ? 'is-partial' : 'is-unpaid');

    $methodColors = [
        'cash'   => '#16a34a',
        'bank'   => '#2563eb',
        'bkash'  => '#e2136e',
        'nagad'  => '#f26522',
        'rocket' => '#8c3494',
    ];
@endphp

<x-default-layout>
    <style>
        :root {
            --bk-primary: #4f46e5;
            --bk-primary-soft: #eef2ff;
            --bk-primary-dark: #4338ca;
            --bk-success: #16a34a;
            --bk-success-soft: #dcfce7;
            --bk-danger: #dc2626;
            --bk-danger-soft: #fee2e2;
            --bk-warning: #f59e0b;
            --bk-warning-soft: #fef3c7;
            --bk-text: #0f172a;
            --bk-muted: #64748b;
            --bk-border: #e2e8f0;
            --bk-bg: #f8fafc;
            --bk-radius: 14px;
        }

        .bk-page { color: var(--bk-text); }

        /* ---------- Header ---------- */
        .bk-header { display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 12px; margin-bottom: 22px; }
        .bk-header h1 { font-size: 1.5rem; font-weight: 700; margin: 0; letter-spacing: -.01em; }
        .bk-header p { margin: 2px 0 0; color: var(--bk-muted); font-size: .9rem; }

        /* ---------- Cards ---------- */
        .bk-card {
            background: #fff; border: 1px solid var(--bk-border); border-radius: var(--bk-radius);
            box-shadow: 0 1px 2px rgba(15, 23, 42, .04), 0 4px 16px rgba(15, 23, 42, .04);
            margin-bottom: 22px; overflow: hidden;
        }
        .bk-card-head {
            display: flex; align-items: center; justify-content: space-between; gap: 12px;
            padding: 16px 22px; border-bottom: 1px solid var(--bk-border);
            background: linear-gradient(180deg, #fff, var(--bk-bg));
        }
        .bk-card-head h3 { margin: 0; font-size: 1.05rem; font-weight: 700; }
        .bk-card-head small { display: block; color: var(--bk-muted); font-weight: 400; font-size: .8rem; }
        .bk-card-body { padding: 22px; }

        /* ---------- Summary ---------- */
        .bk-customer { display: flex; align-items: center; gap: 14px; margin-bottom: 18px; }
        .bk-avatar {
            width: 46px; height: 46px; border-radius: 50%; background: var(--bk-primary-soft); color: var(--bk-primary-dark);
            display: inline-flex; align-items: center; justify-content: center; font-weight: 700; font-size: 1.1rem; flex-shrink: 0;
        }
        .bk-customer .name { font-weight: 700; font-size: 1rem; line-height: 1.2; }
        .bk-customer .sub { color: var(--bk-muted); font-size: .82rem; }

        .bk-status { font-size: .72rem; font-weight: 700; padding: 4px 12px; border-radius: 20px; white-space: nowrap; }
        .bk-status.is-paid { background: var(--bk-success-soft); color: var(--bk-success); }
        .bk-status.is-partial { background: var(--bk-warning-soft); color: #b45309; }
        .bk-status.is-unpaid { background: var(--bk-danger-soft); color: var(--bk-danger); }

        .bk-lines { margin: 0; padding: 0; list-style: none; }
        .bk-lines li { display: flex; justify-content: space-between; padding: 10px 0; border-bottom: 1px dashed var(--bk-border); font-size: .92rem; }
        .bk-lines li span:first-child { color: var(--bk-muted); }
        .bk-lines li span:last-child { font-weight: 600; font-variant-numeric: tabular-nums; }
        .bk-lines li.total { border-bottom: 1px solid var(--bk-border); }
        .bk-lines li.due { border-bottom: 0; padding-top: 14px; font-size: 1.05rem; }
        .bk-lines li.due span:first-child { color: var(--bk-text); font-weight: 700; }
        .bk-lines li.due span:last-child { color: var(--bk-danger); font-weight: 800; }
        .bk-lines li.due.cleared span:last-child { color: var(--bk-success); }

        .bk-progress { height: 8px; background: #e2e8f0; border-radius: 8px; overflow: hidden; margin: 14px 0 6px; }
        .bk-progress > div { height: 100%; background: linear-gradient(90deg, var(--bk-primary), #818cf8); border-radius: 8px; transition: width .4s; }
        .bk-progress-label { font-size: .75rem; color: var(--bk-muted); text-align: right; }

        /* ---------- Form ---------- */
        .bk-label { font-size: .78rem; font-weight: 600; color: var(--bk-muted); margin-bottom: 6px; display: block; text-transform: uppercase; letter-spacing: .03em; }
        .bk-label.required::after { content: " *"; color: var(--bk-danger); }

        .bk-page .form-control, .bk-page .form-select {
            border: 1px solid var(--bk-border); border-radius: 10px; background: #fff;
            padding: .6rem .85rem; font-size: .92rem; color: var(--bk-text);
            transition: border-color .15s, box-shadow .15s;
        }
        .bk-page .form-control:focus, .bk-page .form-select:focus {
            border-color: var(--bk-primary); box-shadow: 0 0 0 4px rgba(79, 70, 229, .12);
        }
        .bk-input-group { position: relative; }
        .bk-input-group .cur { position: absolute; left: 14px; top: 50%; transform: translateY(-50%); color: var(--bk-muted); font-weight: 700; pointer-events: none; }
        .bk-input-group .form-control { padding-left: 32px; }
        .bk-input-group .bk-link-btn {
            position: absolute; right: 8px; top: 50%; transform: translateY(-50%);
            border: 0; background: var(--bk-primary-soft); color: var(--bk-primary-dark);
            font-size: .72rem; font-weight: 700; padding: 5px 10px; border-radius: 8px; cursor: pointer;
        }
        .bk-input-group .bk-link-btn:hover { background: var(--bk-primary); color: #fff; }
        .bk-input-group.has-btn .form-control { padding-right: 90px; }

        .bk-btn {
            border: 0; border-radius: 10px; padding: .65rem 1.3rem; font-weight: 600; font-size: .9rem;
            cursor: pointer; transition: all .15s; display: inline-flex; align-items: center; justify-content: center; gap: 8px; text-decoration: none;
        }
        .bk-btn-primary { background: var(--bk-primary); color: #fff; box-shadow: 0 4px 12px rgba(79, 70, 229, .3); }
        .bk-btn-primary:hover { background: var(--bk-primary-dark); color: #fff; transform: translateY(-1px); }
        .bk-btn-light { background: #fff; color: var(--bk-text); border: 1px solid var(--bk-border); }
        .bk-btn-light:hover { background: var(--bk-bg); color: var(--bk-text); }
        .bk-btn-sm { padding: .38rem .8rem; font-size: .78rem; border-radius: 8px; }
        .bk-btn-outline { background: var(--bk-primary-soft); color: var(--bk-primary-dark); }
        .bk-btn-outline:hover { background: var(--bk-primary); color: #fff; }
        .bk-actions { display: flex; justify-content: flex-end; gap: 12px; margin-top: 22px; }

        .bk-paid-notice { text-align: center; padding: 18px 10px; color: var(--bk-success); font-weight: 600; }
        .bk-paid-notice .icon { font-size: 2rem; display: block; margin-bottom: 4px; }

        /* ---------- Table ---------- */
        .bk-table-wrap { overflow-x: auto; border: 1px solid var(--bk-border); border-radius: 12px; }
        #payment_history { margin: 0; font-size: .86rem; }
        #payment_history thead th {
            background: #f1f5f9; color: var(--bk-muted); font-size: .7rem; text-transform: uppercase; letter-spacing: .05em;
            font-weight: 700; border-bottom: 1px solid var(--bk-border); white-space: nowrap; padding: .75rem .85rem !important;
        }
        #payment_history tbody td { vertical-align: middle; padding: .75rem .85rem !important; border-color: var(--bk-border); white-space: nowrap; }
        #payment_history tbody tr:hover { background: var(--bk-bg); }
        #payment_history tfoot td { background: var(--bk-bg); font-weight: 700; padding: .8rem .85rem !important; border-top: 2px solid var(--bk-border); }
        #payment_history .num { text-align: right; font-variant-numeric: tabular-nums; }
        #payment_history .trx { font-family: ui-monospace, SFMono-Regular, Menlo, monospace; font-size: .8rem; }
        #payment_history .sub { display: block; color: var(--bk-muted); font-size: .72rem; }

        .bk-badge { display: inline-block; font-size: .72rem; font-weight: 700; padding: 3px 10px; border-radius: 20px; border: 1px solid transparent; }

        .empty-state { text-align: center; color: var(--bk-muted); padding: 40px 10px; font-size: .9rem; }
        .empty-state .icon { font-size: 2rem; display: block; margin-bottom: 6px; }

        @media (max-width: 991px) { .bk-card-body { padding: 16px; } }
    </style>

    <div class="app-main flex-column flex-row-fluid" id="kt_app_main">
        <div class="d-flex flex-column flex-column-fluid">
            <div id="kt_app_content" class="app-content flex-column-fluid">
                <div id="kt_app_content_container" class="app-container bk-page">

                    @if ($errors->any())
                        <div class="alert alert-danger" style="border-radius:12px;">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    {{-- Page header --}}
                    <div class="bk-header">
                        <div>
                            <h1>Payment Receive</h1>
                            <p>Booking No: <strong>{{ $bookingNo }}</strong></p>
                        </div>
                        <a href="{{ route('booking.index') }}" id="kt_ecommerce_add_product_cancel" class="bk-btn bk-btn-light">
                            &larr; Back to Bookings
                        </a>
                    </div>

                    <div class="row g-6">

                        {{-- ================= LEFT ================= --}}
                        <div class="col-12 col-xl-5">

                            {{-- Booking summary --}}
                            <div class="bk-card">
                                <div class="bk-card-head">
                                    <div>
                                        <h3>Booking Summary</h3>
                                        <small>Amount overview for this booking</small>
                                    </div>
                                    <span class="bk-status {{ $statusClass }}">{{ $statusLabel }}</span>
                                </div>
                                <div class="bk-card-body">

                                    <div class="bk-customer">
                                        <span class="bk-avatar">{{ strtoupper(mb_substr($firstBooking->customer->customer_name ?? 'N', 0, 1)) }}</span>
                                        <div>
                                            <div class="name">{{ $firstBooking->customer->customer_name ?? 'N/A' }}</div>
                                            <div class="sub">{{ $firstBooking->customer->customer_mobile ?? '' }}</div>
                                        </div>
                                    </div>

                                    <ul class="bk-lines">
                                        <li><span>Total Amount</span><span>৳ {{ number_format($totalAmountSum, 2) }}</span></li>
                                        <li><span>Discount</span><span>- ৳ {{ number_format($discountAmount, 2) }}</span></li>
                                        <li class="total"><span>Net Payable</span><span>৳ {{ number_format($netPayable, 2) }}</span></li>
                                        <li><span>Received</span><span>৳ {{ number_format($receivedSum, 2) }}</span></li>
                                        <li class="due {{ $dueNow <= 0 ? 'cleared' : '' }}">
                                            <span>Due Amount</span><span>৳ {{ number_format(max($dueNow, 0), 2) }}</span>
                                        </li>
                                    </ul>

                                    <div class="bk-progress"><div style="width: {{ $paidPercent }}%"></div></div>
                                    <div class="bk-progress-label">{{ $paidPercent }}% paid</div>
                                </div>
                            </div>

                            {{-- Receive payment --}}
                            <div class="bk-card">
                                <div class="bk-card-head">
                                    <div>
                                        <h3>Receive Payment</h3>
                                        <small>Record a new payment against this booking</small>
                                    </div>
                                </div>
                                <div class="bk-card-body">

                                    @if ($dueNow > 0)
                                        <form id="roomAddForm"
                                            class="form fv-plugins-bootstrap5 fv-plugins-framework" method="POST"
                                            action="{{ route('payment.store') }}" enctype="multipart/form-data">
                                            @csrf
                                            <input type="hidden" name="booking_no" value="{{ $bookingNo }}">

                                            <div class="row g-5">

                                            <div class="col-md-6">
                                                    <label class="bk-label required" for="payment_method_id">Payment Method</label>
                                                    <select class="form-select" id="payment_method_id" name="payment_method_id" required>
                                                        @foreach ($paymentMethods as $method)
                                                            <option value="{{ $method->id }}"
                                                                data-type="{{ $method->type }}"
                                                                data-ref="{{ $method->requires_reference ? 1 : 0 }}"
                                                                data-number="{{ $method->account_number }}"
                                                                {{ (old('payment_method_id') ? old('payment_method_id') == $method->id : $loop->first) ? 'selected' : '' }}>
                                                                {{ $method->name }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                    <div class="form-text" id="pay_hint" style="display:none;"></div>
                                                </div>

                                                <div class="col-md-6" id="pay_ref_wrap" style="display:none;">
                                                    <label class="bk-label" id="pay_ref_label" for="transaction_id">Transaction ID</label>
                                                    <input type="text" id="transaction_id" name="transaction_id"
                                                        class="form-control" placeholder="Transaction / reference no"
                                                        value="{{ old('transaction_id') }}">
                                                </div>

                                                <div class="col-md-6" id="pay_sender_wrap" style="display:none;">
                                                    <label class="bk-label" for="sender_number">Sender Number</label>
                                                    <input type="text" id="sender_number" name="sender_number"
                                                        class="form-control" placeholder="01XXXXXXXXX"
                                                        value="{{ old('sender_number') }}">
                                                </div>
                                                <div class="col-12">
                                                    <label class="bk-label required" for="amount">Receive Amount</label>
                                                    <div class="bk-input-group has-btn">
                                                        <span class="cur">৳</span>
                                                        <input type="number" step="0.01" min="1" max="{{ $dueNow }}"
                                                            id="amount" name="amount" class="form-control"
                                                            placeholder="0.00" value="{{ old('amount') }}"
                                                            data-due="{{ $dueNow }}" required>
                                                        <button type="button" class="bk-link-btn" id="payFullBtn">Full Due</button>
                                                    </div>
                                                </div>

                                                
                                            </div>

                                            <div class="bk-actions">
                                                <button type="submit" id="kt_ecommerce_add_category_submit" class="bk-btn bk-btn-primary">
                                                    <span class="indicator-label">Receive Payment</span>
                                                    <span class="indicator-progress">Please wait...
                                                        <span class="spinner-border spinner-border-sm align-middle ms-2"></span></span>
                                                </button>
                                            </div>
                                        </form>
                                    @else
                                        <div class="bk-paid-notice">
                                            <span class="icon">✅</span>
                                            This booking is fully paid. No due amount remaining.
                                        </div>
                                    @endif

                                </div>
                            </div>
                        </div>

                        {{-- ================= RIGHT ================= --}}
                        <div class="col-12 col-xl-7">
                            <div class="bk-card">
                                <div class="bk-card-head">
                                    <div>
                                        <h3>Payment Details</h3>
                                        <small>{{ $totalReceived->count() }} payment(s) recorded</small>
                                    </div>
                                </div>
                                <div class="bk-card-body">
                                    <div class="bk-table-wrap">
                                        <table id="payment_history" class="table table-hover align-middle">
                                            <thead>
                                                <tr>
                                                    <th>#</th>
                                                    <th>Date</th>
                                                    <th>Method</th>
                                                    <th>Transaction ID</th>
                                                    <th class="num">Amount</th>
                                                    <th>Received By</th>
                                                    <th>Receipt</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @php $totalAmount = 0; @endphp
                                                @forelse ($totalReceived as $payment)
                                                    @php
                                                        $totalAmount += $payment->amount;
                                                        $code  = $payment->paymentMethod->code ?? null;
                                                        $color = $methodColors[$code] ?? '#64748b';
                                                        $when  = $payment->payment_date ?? $payment->created_at;
                                                    @endphp
                                                    <tr>
                                                        <td>{{ $payment->id }}</td>
                                                        <td>{{ $when ? $when->format('d M Y') : '—' }}</td>
                                                        <td>
                                                            @if ($payment->paymentMethod)
                                                                <span class="bk-badge"
                                                                    style="color: {{ $color }}; background: {{ $color }}1a; border-color: {{ $color }}33;">
                                                                    {{ $payment->paymentMethod->name }}
                                                                </span>
                                                            @else
                                                                <span class="text-muted">—</span>
                                                            @endif
                                                        </td>
                                                        <td>
                                                            @if ($payment->transaction_id)
                                                                <span class="trx">{{ $payment->transaction_id }}</span>
                                                                @if ($payment->sender_number)
                                                                    <span class="sub">From {{ $payment->sender_number }}</span>
                                                                @endif
                                                            @else
                                                                <span class="text-muted">—</span>
                                                            @endif
                                                        </td>
                                                        <td class="num"><strong>৳ {{ number_format($payment->amount, 2) }}</strong></td>
                                                        <td>{{ $payment->receiver->name ?? '—' }}</td>
                                                        <td>
                                                            <a href="{{ route('payment.receipt', $payment->id) }}" target="_blank"
                                                                class="bk-btn bk-btn-sm bk-btn-outline">Receipt</a>
                                                        </td>
                                                    </tr>
                                                @empty
                                                    <tr>
                                                        <td colspan="7">
                                                            <div class="empty-state">
                                                                <span class="icon">💳</span>
                                                                No payments received yet for this booking.
                                                            </div>
                                                        </td>
                                                    </tr>
                                                @endforelse
                                            </tbody>
                                            @if ($totalReceived->count())
                                                <tfoot>
                                                    <tr>
                                                        <td colspan="4" class="num">Total Received</td>
                                                        <td class="num">৳ {{ number_format($totalAmount, 2) }}</td>
                                                        <td colspan="2"></td>
                                                    </tr>
                                                </tfoot>
                                            @endif
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
</x-default-layout>

<script type="text/javascript">
    (function () {
        // Block accidental form submit with the Enter key
        const form = document.getElementById('roomAddForm');
        if (form) {
            form.addEventListener('keydown', function (event) {
                if (event.key === 'Enter' && event.target.tagName !== 'TEXTAREA') {
                    event.preventDefault();
                }
            });
        }

        const select = document.getElementById('payment_method_id');
        const amount = document.getElementById('amount');
        if (!select || !amount) return;

        function togglePaymentFields() {
            const opt = select.options[select.selectedIndex];
            if (!opt) return;

            const type = opt.getAttribute('data-type');
            const needsRef = opt.getAttribute('data-ref') === '1';
            const number = opt.getAttribute('data-number') || '';
            const paid = parseFloat(amount.value) || 0;
            const isCash = type === 'cash';
            const refRequired = needsRef && paid > 0;

            document.getElementById('pay_ref_wrap').style.display = isCash ? 'none' : '';
            document.getElementById('pay_sender_wrap').style.display = type === 'mobile_banking' ? '' : 'none';

            const label = document.getElementById('pay_ref_label');
            label.textContent = type === 'bank' ? 'Reference / Cheque No' : 'Transaction ID';
            label.classList.toggle('required', refRequired);
            document.getElementById('transaction_id').required = refRequired;

            if (isCash) document.getElementById('transaction_id').value = '';
            if (type !== 'mobile_banking') document.getElementById('sender_number').value = '';

            const hint = document.getElementById('pay_hint');
            if (number && !isCash) {
                hint.textContent = 'Receiving account: ' + number;
                hint.style.display = '';
            } else {
                hint.style.display = 'none';
            }
        }

        select.addEventListener('change', togglePaymentFields);
        amount.addEventListener('input', togglePaymentFields);

        const fullBtn = document.getElementById('payFullBtn');
        if (fullBtn) {
            fullBtn.addEventListener('click', function () {
                amount.value = amount.getAttribute('data-due');
                togglePaymentFields();
                amount.focus();
            });
        }

        togglePaymentFields();
    })();
</script>
@php
    $paymentMethods = $paymentMethods ?? \App\Models\PaymentMethod::active()->get();
    $payments       = $payments ?? collect();

    $bookingNo = $firstBooking->booking_no;
    $customer  = $firstBooking->customer;

    $grossTotal = (float) ($totalAmount ?? $bookingGroup->sum('total_amount'));
    $discountV  = (float) ($discount ?? 0);
    $receivedV  = (float) ($totalPaid ?? 0);
    $netV       = $grossTotal - $discountV;
    $dueV       = round($netV - $receivedV, 2);

    $statusLabel = $dueV <= 0 ? 'Paid' : ($receivedV > 0 ? 'Partially Paid' : 'Unpaid');
    $statusClass = $dueV <= 0 ? 'is-paid' : ($receivedV > 0 ? 'is-partial' : 'is-unpaid');

    // Every night (room|date) that already belongs to THIS booking
    $ownDates = [];
    $minIn = null;
    $maxOut = null;
    foreach ($bookingGroup as $b) {
        $ci = \Carbon\Carbon::parse($b->check_in_date)->startOfDay();
        $co = \Carbon\Carbon::parse($b->check_out_date)->startOfDay();
        $minIn  = ($minIn && $minIn->lte($ci)) ? $minIn : $ci;
        $maxOut = ($maxOut && $maxOut->gte($co)) ? $maxOut : $co;
        for ($d = $ci->copy(); $d->lt($co); $d->addDay()) {
            $ownDates[$b->room_id][] = $d->toDateString();
        }
    }
    $startDefault  = $minIn ? $minIn->toDateString() : date('Y-m-d');
    $minSelectable = min($startDefault, date('Y-m-d'));
    $endDefault    = $maxOut
        ? max($maxOut->copy()->addDays(7), $minIn->copy()->addDays(30))->toDateString()
        : now()->addDays(30)->toDateString();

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
        .bk-header h1 { font-size: 1.5rem; font-weight: 700; margin: 0; letter-spacing: -.01em; display: flex; align-items: center; gap: 12px; flex-wrap: wrap; }
        .bk-header p { margin: 2px 0 0; color: var(--bk-muted); font-size: .9rem; }

        /* ---------- Cards ---------- */
        .bk-card {
            background: #fff; border: 1px solid var(--bk-border); border-radius: var(--bk-radius);
            box-shadow: 0 1px 2px rgba(15, 23, 42, .04), 0 4px 16px rgba(15, 23, 42, .04);
            margin-bottom: 22px; overflow: hidden;
        }
        .bk-card-head {
            display: flex; align-items: center; gap: 12px;
            padding: 16px 22px; border-bottom: 1px solid var(--bk-border);
            background: linear-gradient(180deg, #fff, var(--bk-bg));
        }
        .bk-step {
            width: 30px; height: 30px; border-radius: 50%;
            background: var(--bk-primary); color: #fff; font-weight: 700; font-size: .85rem;
            display: inline-flex; align-items: center; justify-content: center; flex-shrink: 0;
        }
        .bk-card-head h3 { margin: 0; font-size: 1.05rem; font-weight: 700; }
        .bk-card-head small { display: block; color: var(--bk-muted); font-weight: 400; font-size: .8rem; }
        .bk-card-body { padding: 22px; }

        /* ---------- Status ---------- */
        .bk-status { font-size: .72rem; font-weight: 700; padding: 4px 12px; border-radius: 20px; white-space: nowrap; letter-spacing: 0; }
        .bk-status.is-paid { background: var(--bk-success-soft); color: var(--bk-success); }
        .bk-status.is-partial { background: var(--bk-warning-soft); color: #b45309; }
        .bk-status.is-unpaid { background: var(--bk-danger-soft); color: var(--bk-danger); }

        /* ---------- Filters ---------- */
        .bk-filter { display: flex; gap: 12px; align-items: flex-end; flex-wrap: wrap; }
        .bk-filter .bk-field { flex: 1 1 150px; }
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

        .bk-btn {
            border: 0; border-radius: 10px; padding: .62rem 1.25rem; font-weight: 600; font-size: .9rem;
            cursor: pointer; transition: all .15s; display: inline-flex; align-items: center; justify-content: center; gap: 8px; text-decoration: none;
        }
        .bk-btn:disabled { opacity: .65; cursor: not-allowed; transform: none !important; }
        .bk-btn-primary { background: var(--bk-primary); color: #fff; box-shadow: 0 4px 12px rgba(79, 70, 229, .3); }
        .bk-btn-primary:hover { background: var(--bk-primary-dark); color: #fff; transform: translateY(-1px); }
        .bk-btn-light { background: #fff; color: var(--bk-text); border: 1px solid var(--bk-border); }
        .bk-btn-light:hover { background: var(--bk-bg); color: var(--bk-text); }
        .bk-btn-sm { padding: .38rem .8rem; font-size: .78rem; border-radius: 8px; }
        .bk-btn-outline { background: var(--bk-primary-soft); color: var(--bk-primary-dark); }
        .bk-btn-outline:hover { background: var(--bk-primary); color: #fff; }

        /* ---------- Legend ---------- */
        .bk-legend { display: flex; gap: 16px; flex-wrap: wrap; margin: 18px 0 6px; font-size: .8rem; color: var(--bk-muted); }
        .bk-legend span { display: inline-flex; align-items: center; gap: 6px; }
        .bk-dot { width: 12px; height: 12px; border-radius: 4px; display: inline-block; }
        .bk-dot.available { background: #fff; border: 1.5px solid var(--bk-primary); }
        .bk-dot.selected { background: var(--bk-warning); }
        .bk-dot.booked { background: var(--bk-danger); }

        /* ---------- Room list ---------- */
        .bk-rooms { max-height: 560px; overflow-y: auto; padding-right: 6px; margin-top: 10px; }
        .bk-rooms::-webkit-scrollbar { width: 6px; }
        .bk-rooms::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 6px; }

        .date-group { margin-bottom: 20px; }
        .date-head {
            display: flex; justify-content: space-between; align-items: center;
            padding: 8px 12px; background: var(--bk-primary-soft); border-radius: 10px; margin-bottom: 12px;
            position: sticky; top: 0; z-index: 2;
        }
        .date-head .date-title { font-weight: 700; color: var(--bk-primary-dark); font-size: .92rem; }
        .date-head .date-count { font-size: .72rem; font-weight: 600; color: var(--bk-success); background: var(--bk-success-soft); padding: 3px 10px; border-radius: 20px; }
        .room-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(68px, 1fr)); gap: 10px; }

        .room-chip {
            border-radius: 10px; padding: 10px 0; font-weight: 700; font-size: .9rem; text-align: center;
            border: 1.5px solid var(--bk-primary); background: #fff; color: var(--bk-primary);
            cursor: pointer; transition: all .15s;
        }
        .room-chip:hover:not(:disabled) { background: var(--bk-primary); color: #fff; transform: translateY(-2px); box-shadow: 0 6px 14px rgba(79, 70, 229, .25); }
        .room-chip.is-booked, .room-chip:disabled { background: var(--bk-danger); border-color: #fecaca; color: #FFFFFF; cursor: not-allowed; opacity: .85; }
        .room-chip.selected-room {
            background-color: var(--bk-warning) !important; color: #000 !important; border-color: var(--bk-warning) !important;
            box-shadow: 0 4px 12px rgba(245, 158, 11, .35);
        }

        .empty-state { text-align: center; color: var(--bk-muted); padding: 34px 10px; font-size: .9rem; }
        .empty-state .icon { font-size: 2rem; display: block; margin-bottom: 6px; }

        /* ---------- Booking table ---------- */
        .bk-table-wrap { overflow-x: auto; border: 1px solid var(--bk-border); border-radius: 12px; }
        #booking_table, #payment_history { margin: 0; font-size: .86rem; }
        #booking_table thead th, #payment_history thead th {
            background: #f1f5f9; color: var(--bk-muted); font-size: .7rem; text-transform: uppercase; letter-spacing: .05em;
            font-weight: 700; border-bottom: 1px solid var(--bk-border); white-space: nowrap; padding: .7rem .75rem !important;
        }
        #booking_table tbody td, #payment_history tbody td { vertical-align: middle; padding: .6rem .75rem !important; border-color: var(--bk-border); white-space: nowrap; }
        #booking_table tbody tr:hover, #payment_history tbody tr:hover { background: var(--bk-bg); }
        #booking_table .form-control { padding: .4rem .6rem; min-width: 135px; }
        #booking_table .room-price { min-width: 90px; width: 100px; }
        #booking_table .day-count { font-weight: 700; color: var(--bk-primary-dark); }
        #booking_table .remove-room {
            background: var(--bk-danger-soft); color: var(--bk-danger); border: 0; border-radius: 8px;
            font-weight: 600; font-size: .78rem; padding: .35rem .7rem;
        }
        #booking_table .remove-room:hover { background: var(--bk-danger); color: #fff; }
        #booking_empty { display: none; }
        #payment_history .num { text-align: right; font-variant-numeric: tabular-nums; }
        #payment_history .trx { font-family: ui-monospace, SFMono-Regular, Menlo, monospace; font-size: .8rem; }
        #payment_history .sub { display: block; color: var(--bk-muted); font-size: .72rem; }
        .bk-badge { display: inline-block; font-size: .72rem; font-weight: 700; padding: 3px 10px; border-radius: 20px; border: 1px solid transparent; }

        /* ---------- Payment summary ---------- */
        .bk-summary { background: var(--bk-bg); border: 1px dashed #cbd5e1; border-radius: 12px; padding: 16px 18px; }
        .bk-lines { margin: 0; padding: 0; list-style: none; }
        .bk-lines li { display: flex; justify-content: space-between; padding: 9px 0; border-bottom: 1px dashed var(--bk-border); font-size: .92rem; }
        .bk-lines li span:first-child { color: var(--bk-muted); }
        .bk-lines li span:last-child { font-weight: 600; font-variant-numeric: tabular-nums; }
        .bk-lines li.total { border-bottom: 1px solid var(--bk-border); }
        .bk-lines li.due { border-bottom: 0; padding-top: 12px; font-size: 1.05rem; }
        .bk-lines li.due span:first-child { color: var(--bk-text); font-weight: 700; }
        .bk-lines li.due span:last-child { color: var(--bk-danger); font-weight: 800; }
        .bk-lines li.due.cleared span:last-child { color: var(--bk-success); }
        .bk-progress { height: 8px; background: #e2e8f0; border-radius: 8px; overflow: hidden; margin: 12px 0 6px; }
        .bk-progress > div { height: 100%; background: linear-gradient(90deg, var(--bk-primary), #818cf8); border-radius: 8px; transition: width .4s; }
        .bk-progress-label { font-size: .75rem; color: var(--bk-muted); text-align: right; }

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
        .bk-subtitle { font-size: .8rem; font-weight: 700; text-transform: uppercase; letter-spacing: .05em; color: var(--bk-muted); margin: 26px 0 10px; display: flex; justify-content: space-between; align-items: center; }

        .bk-actions { display: flex; justify-content: flex-end; gap: 12px; margin-bottom: 30px; }
        .bk-actions .bk-btn { min-width: 130px; }

        @media (max-width: 991px) { .bk-card-body { padding: 16px; } }
    </style>

    <div class="app-main flex-column flex-row-fluid" id="kt_app_main">
        <div class="d-flex flex-column flex-column-fluid">
            <div id="kt_app_content" class="app-content flex-column-fluid">

                @if ($errors->any())
                    <div class="alert alert-danger" style="border-radius:12px;">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div id="kt_app_content_container" class="app-container bk-page">

                    {{-- Page header --}}
                    <div class="bk-header">
                        <div>
                            <h1>
                                Edit Booking <span style="color:var(--bk-primary)">#{{ $bookingNo }}</span>
                                <span class="bk-status {{ $statusClass }}">{{ $statusLabel }}</span>
                            </h1>
                            <p>Change rooms or stay dates, update the customer, and receive any extra payment.</p>
                        </div>
                        <a href="{{ route('booking.index') }}" class="bk-btn bk-btn-light">&larr; Back to Bookings</a>
                    </div>

                    <div class="row g-6">

                        {{-- ================= LEFT : ROOM LIST ================= --}}
                        <div class="col-12 col-xl-5">
                            <div class="bk-card">
                                <div class="bk-card-head">
                                    <span class="bk-step">1</span>
                                    <div>
                                        <h3>Room List</h3>
                                        <small>Click a room to add it, click a yellow room to remove that night</small>
                                    </div>
                                </div>
                                <div class="bk-card-body">

                                    <div class="bk-filter">
                                        <div class="bk-field">
                                            <label class="bk-label" for="start_date">Start Date</label>
                                            <input type="date" id="start_date" class="form-control"
                                                value="{{ $startDefault }}" min="{{ $minSelectable }}">
                                        </div>
                                        <div class="bk-field">
                                            <label class="bk-label" for="end_date">End Date</label>
                                            <input type="date" id="end_date" class="form-control"
                                                value="{{ $endDefault }}" min="{{ $minSelectable }}">
                                        </div>
                                        <div>
                                            <button type="button" id="searchBtn" class="bk-btn bk-btn-primary">Search</button>
                                        </div>
                                    </div>

                                    <div class="bk-legend">
                                        <span><i class="bk-dot available"></i> Available</span>
                                        <span><i class="bk-dot selected"></i> In this booking</span>
                                        <span><i class="bk-dot booked"></i> Booked by others</span>
                                    </div>

                                    <div class="bk-rooms">
                                        <div id="room_list_container"></div>
                                    </div>

                                </div>
                            </div>
                        </div>

                        {{-- ================= RIGHT : DETAILS ================= --}}
                        <div class="col-12 col-xl-7">
                            <form method="POST" action="{{ route('booking.update', $bookingNo) }}" id="editBookingForm">
                                @csrf

                                {{-- Booking details --}}
                                <div class="bk-card">
                                    <div class="bk-card-head">
                                        <span class="bk-step">2</span>
                                        <div>
                                            <h3>Booking Details</h3>
                                            <small>Rooms, prices and stay duration</small>
                                        </div>
                                    </div>
                                    <div class="bk-card-body">
                                        <div class="bk-table-wrap">
                                            <table class="table table-hover align-middle" id="booking_table">
                                                <thead>
                                                    <tr>
                                                        <th>ID</th>
                                                        <th>Room No</th>
                                                        <th>Price / Night</th>
                                                        <th>Check In</th>
                                                        <th>Check Out</th>
                                                        <th>Nights</th>
                                                        <th>Action</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach ($bookingGroup as $booking)
                                                        @php
                                                            $rowIn  = \Carbon\Carbon::parse($booking->check_in_date)->toDateString();
                                                            $rowOut = \Carbon\Carbon::parse($booking->check_out_date)->toDateString();
                                                        @endphp
                                                        <tr data-room-id="{{ $booking->room_id }}">
                                                            <td>
                                                                {{ $booking->room_id }}
                                                                <input type="hidden" name="table_booking_id[]" value="{{ $booking->id }}">
                                                                <input type="hidden" name="table_room_id[]" value="{{ $booking->room_id }}">
                                                            </td>
                                                            <td><strong>{{ optional($booking->room)->room_number }}</strong></td>
                                                            <td>
                                                                <input type="number" class="form-control form-control-sm room-price"
                                                                    name="table_room_price[]" min="0" step="0.01"
                                                                    value="{{ $booking->price_per_night ?? optional($booking->room)->price_per_night ?? 0 }}">
                                                            </td>
                                                            <td>
                                                                <input type="date" class="form-control form-control-sm check-in-date"
                                                                    name="table_check_in_date[]" value="{{ $rowIn }}" data-prev="{{ $rowIn }}">
                                                            </td>
                                                            <td>
                                                                <input type="date" class="form-control form-control-sm check-out-date"
                                                                    name="table_check_out_date[]" value="{{ $rowOut }}" data-prev="{{ $rowOut }}">
                                                            </td>
                                                            <td class="day-count">{{ max(1, (int) abs(\Carbon\Carbon::parse($rowIn)->diffInDays(\Carbon\Carbon::parse($rowOut)))) }}</td>
                                                            <td><button type="button" class="remove-room">Remove</button></td>
                                                        </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                            <div id="booking_empty" class="empty-state">
                                                <span class="icon">🛏️</span>
                                                No rooms in this booking. Choose a room from the list on the left.
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                {{-- Customer details --}}
                                <div class="bk-card">
                                    <div class="bk-card-head">
                                        <span class="bk-step">3</span>
                                        <div>
                                            <h3>Customer Details</h3>
                                            <small>Guest information</small>
                                        </div>
                                    </div>
                                    <div class="bk-card-body">
                                        <div class="row g-5">
                                            <div class="col-md-6">
                                                <label class="bk-label required">Customer Type</label>
                                                <select name="customer_type" class="form-select" required>
                                                    @foreach ($customerTypes as $key => $value)
                                                        <option value="{{ $key }}"
                                                            {{ old('customer_type', optional($customer)->customer_type) == $key ? 'selected' : '' }}>
                                                            {{ $value }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <div class="col-md-6">
                                                <label class="bk-label required">Customer Mobile</label>
                                                <input type="text" name="customer_mobile" class="form-control" placeholder="01XXXXXXXXX"
                                                    value="{{ old('customer_mobile', optional($customer)->customer_mobile) }}" required>
                                            </div>
                                            <div class="col-md-6">
                                                <label class="bk-label required">Customer Name</label>
                                                <input type="text" name="customer_name" class="form-control" placeholder="Full name"
                                                    value="{{ old('customer_name', optional($customer)->customer_name) }}" required>
                                            </div>
                                            <div class="col-md-6">
                                                <label class="bk-label">Customer NID</label>
                                                <input type="text" name="nid_number" class="form-control" placeholder="NID number"
                                                    value="{{ old('nid_number', optional($customer)->nid_number) }}">
                                            </div>
                                            <div class="col-12">
                                                <label class="bk-label required">Customer Address</label>
                                                <input type="text" name="customer_address" class="form-control" placeholder="Full address"
                                                    value="{{ old('customer_address', optional($customer)->customer_address) }}" required>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                {{-- Payment --}}
                                <div class="bk-card">
                                    <div class="bk-card-head">
                                        <span class="bk-step">4</span>
                                        <div>
                                            <h3>Payment</h3>
                                            <small>Discount, totals and any additional payment</small>
                                        </div>
                                    </div>
                                    <div class="bk-card-body">

                                        <div class="row g-5">
                                            <div class="col-md-6">
                                                <label class="bk-label" for="discount_amount">Discount (Fixed)</label>
                                                <div class="bk-input-group">
                                                    <span class="cur">৳</span>
                                                    <input type="number" step="0.01" min="0" id="discount_amount" name="discount_amount"
                                                        class="form-control" placeholder="0" value="{{ old('discount_amount', $discountV) }}">
                                                </div>
                                            </div>

                                            <div class="col-md-6">
                                                <label class="bk-label" for="extra_amount">Receive Additional Payment</label>
                                                <div class="bk-input-group has-btn">
                                                    <span class="cur">৳</span>
                                                    <input type="number" step="0.01" min="0" id="extra_amount" name="extra_amount"
                                                        class="form-control" placeholder="0.00" value="{{ old('extra_amount') }}">
                                                    <button type="button" class="bk-link-btn" id="payFullBtn">Full Due</button>
                                                </div>
                                            </div>

                                            <div class="col-md-6" id="pay_method_wrap">
                                                <label class="bk-label" for="payment_method_id">Payment Method</label>
                                                <select class="form-select" id="payment_method_id" name="payment_method_id">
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
                                                <input type="text" id="transaction_id" name="transaction_id" class="form-control"
                                                    placeholder="Transaction / reference no" value="{{ old('transaction_id') }}">
                                            </div>

                                            <div class="col-md-6" id="pay_sender_wrap" style="display:none;">
                                                <label class="bk-label" for="sender_number">Sender Number</label>
                                                <input type="text" id="sender_number" name="sender_number" class="form-control"
                                                    placeholder="01XXXXXXXXX" value="{{ old('sender_number') }}">
                                            </div>
                                        </div>

                                        <div class="bk-summary mt-8">
                                            <ul class="bk-lines">
                                                <li><span>Total Amount</span><span id="sum_gross">৳ 0.00</span></li>
                                                <li><span>Discount</span><span id="sum_discount">- ৳ 0.00</span></li>
                                                <li class="total"><span>Net Payable</span><span id="sum_net">৳ 0.00</span></li>
                                                <li><span>Already Received</span><span id="sum_received">৳ 0.00</span></li>
                                                <li class="due" id="sum_due_li"><span id="due_label">Due Amount</span><span id="sum_due">৳ 0.00</span></li>
                                            </ul>
                                            <div class="bk-progress"><div id="pay_bar" style="width:0%"></div></div>
                                            <div class="bk-progress-label" id="pay_pct">0% paid</div>
                                        </div>

                                        {{-- Payments already received --}}
                                        <div class="bk-subtitle">
                                            <span>Payments received ({{ $payments->count() }})</span>
                                            <a href="{{ route('payment.edit', $bookingNo) }}" class="bk-btn bk-btn-sm bk-btn-outline">Manage &amp; Receipts</a>
                                        </div>

                                        <div class="bk-table-wrap">
                                            <table class="table table-hover align-middle" id="payment_history">
                                                <thead>
                                                    <tr>
                                                        <th>Date</th>
                                                        <th>Method</th>
                                                        <th>Transaction ID</th>
                                                        <th class="num">Amount</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @forelse ($payments as $payment)
                                                        @php
                                                            $code  = optional($payment->paymentMethod)->code;
                                                            $color = $methodColors[$code] ?? '#64748b';
                                                            $when  = $payment->payment_date ?? $payment->created_at;
                                                        @endphp
                                                        <tr>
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
                                                        </tr>
                                                    @empty
                                                        <tr>
                                                            <td colspan="4">
                                                                <div class="empty-state" style="padding:22px 10px;">No payments received yet.</div>
                                                            </td>
                                                        </tr>
                                                    @endforelse
                                                </tbody>
                                            </table>
                                        </div>

                                    </div>
                                </div>

                                {{-- Actions --}}
                                <div class="bk-actions">
                                    <a href="{{ route('booking.index') }}" class="bk-btn bk-btn-light">Cancel</a>
                                    <button type="submit" id="submitBtn" class="bk-btn bk-btn-primary">
                                        <span class="label">Update Booking</span>
                                    </button>
                                </div>

                            </form>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
</x-default-layout>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function () {

    // ---------- Data from the server ----------
    const OWN_DATES = @json($ownDates);          // { roomId: ['YYYY-MM-DD', ...] } nights already in this booking
    const RECEIVED  = {{ (float) $receivedV }};  // total already received
    const own = new Set();
    Object.keys(OWN_DATES).forEach(r => OWN_DATES[r].forEach(d => own.add(r + '|' + d)));

    let availability = {};   // 'roomId|date' -> true when booked (from the last search)
    let currentDue = 0;

    // ---------- Date helpers (UTC-safe, ISO strings) ----------
    function addDays(iso, n) {
        const p = iso.split('-').map(Number);
        return new Date(Date.UTC(p[0], p[1] - 1, p[2] + n)).toISOString().slice(0, 10);
    }
    function diffDays(a, b) { return Math.round((Date.parse(b) - Date.parse(a)) / 86400000); }
    function money(n) { return '৳ ' + Number(n).toLocaleString('en-BD', { minimumFractionDigits: 2, maximumFractionDigits: 2 }); }

    // ---------- Room list ----------
    function loadRooms() {
        const start = $('#start_date').val();
        const end   = $('#end_date').val();
        if (!start || !end) return;

        let url = '{{ route('booking_search', ['startDate' => ':startDate', 'endDate' => ':endDate']) }}';
        url = url.replace(':startDate', start).replace(':endDate', end);

        $.ajax({
            url: url, type: 'GET', dataType: 'json',
            success: function (data) {
                const $c = $('#room_list_container').empty();
                availability = {};

                if (!data.length) {
                    $c.html('<div class="empty-state"><span class="icon">🔍</span>No rooms found</div>');
                    return;
                }

                const groups = {}, order = [];
                data.forEach(function (d) {
                    availability[d.room_id + '|' + d.date] = d.is_booked === 'Booked';
                    if (!groups[d.date]) { groups[d.date] = []; order.push(d.date); }
                    groups[d.date].push(d);
                });

                order.forEach(function (date) {
                    let free = 0;
                    const chips = groups[date].map(function (d) {
                        // A night that belongs to THIS booking is never "booked by others"
                        const booked = d.is_booked === 'Booked' && !own.has(d.room_id + '|' + d.date);
                        if (booked) {
                            return `<button type="button" class="room-chip is-booked" disabled title="Booked">${d.room_number}</button>`;
                        }
                        free++;
                        return `<button type="button" class="room-chip room-btn"
                                    data-room-id="${d.room_id}" data-room-number="${d.room_number}"
                                    data-price="${d.price_per_night}" data-date="${d.date}"
                                    title="৳ ${d.price_per_night} / night">${d.room_number}</button>`;
                    }).join('');

                    const label = new Date(date).toLocaleDateString('en-US', {
                        weekday: 'short', day: 'numeric', month: 'long', year: 'numeric', timeZone: 'UTC'
                    });

                    $c.append(`
                        <div class="date-group">
                            <div class="date-head">
                                <span class="date-title">${label}</span>
                                <span class="date-count">${free} available</span>
                            </div>
                            <div class="room-grid">${chips}</div>
                        </div>`);
                });

                refreshHighlights();
            },
            error: function () {
                $('#room_list_container').html('<div class="empty-state"><span class="icon">⚠️</span>Could not load rooms</div>');
            }
        });
    }

    $('#searchBtn').on('click', loadRooms);
    $('#start_date, #end_date').on('change', function () {
        if ($('#start_date').val() && $('#end_date').val() && $('#start_date').val() > $('#end_date').val()) {
            alert('The start date cannot be after the end date.');
            $(this).val($(this).attr('id') === 'start_date' ? $('#end_date').val() : $('#start_date').val());
        }
        loadRooms();
    });

    // ---------- Availability for a date range [a, b) ----------
    function blockedDates(roomId, a, b) {
        const out = [];
        let d = a, guard = 0;
        while (d < b && guard++ < 400) {
            const key = roomId + '|' + d;
            if (availability[key] === true && !own.has(key)) out.push(d);
            d = addDays(d, 1);
        }
        return out;
    }

    // ---------- Table helpers ----------
    function rowOf(roomId) { return $('#booking_table tbody tr[data-room-id="' + roomId + '"]'); }

    function setRange(row, ci, co) {
        row.find('.check-in-date').val(ci).attr('data-prev', ci);
        row.find('.check-out-date').val(co).attr('data-prev', co);
    }

    function addRow(roomId, roomNumber, price, ci, co) {
        $('#booking_table tbody').append(`
            <tr data-room-id="${roomId}">
                <td>${roomId}
                    <input type="hidden" name="table_booking_id[]" value="">
                    <input type="hidden" name="table_room_id[]" value="${roomId}">
                </td>
                <td><strong>${roomNumber}</strong></td>
                <td><input type="number" class="form-control form-control-sm room-price" name="table_room_price[]" value="${price}" min="0" step="0.01"></td>
                <td><input type="date" class="form-control form-control-sm check-in-date" name="table_check_in_date[]" value="${ci}" data-prev="${ci}"></td>
                <td><input type="date" class="form-control form-control-sm check-out-date" name="table_check_out_date[]" value="${co}" data-prev="${co}"></td>
                <td class="day-count">1</td>
                <td><button type="button" class="remove-room">Remove</button></td>
            </tr>`);
    }

    // ---------- Click a room chip: add / extend / unselect ----------
    $(document).on('click', '.room-btn', function () {
        const roomId = $(this).data('room-id');
        const date   = String($(this).data('date'));
        const row    = rowOf(roomId);

        if (!row.length) {
            addRow(roomId, $(this).data('room-number'), $(this).data('price'), date, addDays(date, 1));
        } else {
            const ci = row.find('.check-in-date').val();
            const co = row.find('.check-out-date').val();

            if (date >= ci && date < co) {
                // Already selected -> unselect this night
                if (diffDays(ci, co) <= 1) {
                    row.remove();
                } else if (date === ci) {
                    setRange(row, addDays(ci, 1), co);
                } else {
                    setRange(row, ci, date);
                }
            } else {
                // Extend the stay to include this night
                let nci = ci, nco = co;
                if (date < ci) nci = date; else nco = addDays(date, 1);

                const blocked = blockedDates(roomId, nci, nco);
                if (blocked.length) {
                    alert('❌ Room is NOT available on: ' + blocked.join(', '));
                    return;
                }
                setRange(row, nci, nco);
            }
        }
        refreshAll();
    });

    // ---------- Remove row ----------
    $(document).on('click', '.remove-room', function (e) {
        e.preventDefault();
        $(this).closest('tr').remove();
        refreshAll();
    });

    // ---------- Manual date edits ----------
    $(document).on('change', '.check-in-date, .check-out-date', function () {
        const row    = $(this).closest('tr');
        const roomId = row.data('room-id');
        const ciEl   = row.find('.check-in-date');
        const coEl   = row.find('.check-out-date');
        const ci = ciEl.val(), co = coEl.val();

        function revert() { ciEl.val(ciEl.attr('data-prev')); coEl.val(coEl.attr('data-prev')); }

        if (!ci || !co || co <= ci) {
            alert('❌ Check-Out date must be after Check-In date.');
            revert();
            return;
        }
        const blocked = blockedDates(roomId, ci, co);
        if (blocked.length) {
            alert('❌ Room is NOT available on: ' + blocked.join(', '));
            revert();
            return;
        }
        setRange(row, ci, co);
        refreshAll();
    });

    $(document).on('input', '.room-price, #discount_amount, #extra_amount', refreshAll);

    // ---------- Highlights ----------
    function refreshHighlights() {
        $('.room-btn').removeClass('selected-room');
        $('#booking_table tbody tr').each(function () {
            const r  = $(this).data('room-id');
            const ci = $(this).find('.check-in-date').val();
            const co = $(this).find('.check-out-date').val();
            if (!ci || !co) return;
            let d = ci, guard = 0;
            while (d < co && guard++ < 400) {
                $('.room-btn[data-room-id="' + r + '"][data-date="' + d + '"]').addClass('selected-room');
                d = addDays(d, 1);
            }
        });
    }

    // ---------- Totals ----------
    function refreshTotals() {
        let gross = 0;
        $('#booking_table tbody tr').each(function () {
            const ci = $(this).find('.check-in-date').val();
            const co = $(this).find('.check-out-date').val();
            const nights = (ci && co) ? Math.max(0, diffDays(ci, co)) : 0;
            $(this).find('.day-count').text(nights);
            gross += (parseFloat($(this).find('.room-price').val()) || 0) * nights;
        });

        let discount = Math.max(parseFloat($('#discount_amount').val()) || 0, 0);
        if (discount > gross) { discount = gross; $('#discount_amount').val(gross); }

        const net = gross - discount;
        const due = Math.round((net - RECEIVED) * 100) / 100;
        currentDue = due;

        $('#sum_gross').text(money(gross));
        $('#sum_discount').text('- ' + money(discount));
        $('#sum_net').text(money(net));
        $('#sum_received').text(money(RECEIVED));
        $('#due_label').text(due < 0 ? 'Excess Received' : 'Due Amount');
        $('#sum_due').text(money(Math.abs(due)));
        $('#sum_due_li').toggleClass('cleared', due <= 0);

        const pct = net > 0 ? Math.min(100, Math.round(RECEIVED / net * 100)) : 100;
        $('#pay_bar').css('width', pct + '%');
        $('#pay_pct').text(pct + '% paid');

        $('#extra_amount').attr('max', Math.max(due, 0));
        $('#booking_empty').toggle($('#booking_table tbody tr').length === 0);
    }

    // ---------- Payment method fields ----------
    function togglePaymentFields() {
        const $opt = $('#payment_method_id option:selected');
        if (!$opt.length) return;

        const type     = $opt.attr('data-type');
        const needsRef = $opt.attr('data-ref') === '1';
        const number   = $opt.attr('data-number');
        const extra    = parseFloat($('#extra_amount').val()) || 0;
        const isCash   = type === 'cash';
        const refReq   = needsRef && extra > 0;

        $('#pay_ref_wrap').toggle(!isCash);
        $('#pay_sender_wrap').toggle(type === 'mobile_banking');
        $('#pay_ref_label').text(type === 'bank' ? 'Reference / Cheque No' : 'Transaction ID').toggleClass('required', refReq);
        $('#transaction_id').prop('required', refReq);

        if (isCash) $('#transaction_id').val('');
        if (type !== 'mobile_banking') $('#sender_number').val('');

        if (number && !isCash) $('#pay_hint').text('Receiving account: ' + number).show();
        else $('#pay_hint').hide();
    }

    $('#payment_method_id').on('change', togglePaymentFields);
    $('#extra_amount').on('input', togglePaymentFields);
    $('#payFullBtn').on('click', function () {
        $('#extra_amount').val(Math.max(currentDue, 0) || '').focus();
        togglePaymentFields();
    });

    function refreshAll() {
        refreshHighlights();
        refreshTotals();
        togglePaymentFields();
    }

    // ---------- Form guards ----------
    $('#editBookingForm').on('keydown', function (e) {
        if (e.key === 'Enter' && e.target.tagName === 'INPUT') e.preventDefault();
    });

    $('#editBookingForm').on('submit', function (e) {
        if (!$('#booking_table tbody tr').length) {
            e.preventDefault();
            alert('Please keep at least one room in the booking.');
            return;
        }
        const extra = parseFloat($('#extra_amount').val()) || 0;
        if (extra > Math.max(currentDue, 0) + 0.001) {
            e.preventDefault();
            alert('Additional payment cannot be more than the due amount (' + money(Math.max(currentDue, 0)) + ').');
            return;
        }
        $('#submitBtn').prop('disabled', true).find('.label').text('Saving...');
    });

    // ---------- Init ----------
    loadRooms();
    refreshAll();
});
</script>
@php
    $paymentMethods = $paymentMethods ?? \App\Models\PaymentMethod::active()->get();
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
            --bk-text: #0f172a;
            --bk-muted: #64748b;
            --bk-border: #e2e8f0;
            --bk-bg: #f8fafc;
            --bk-radius: 14px;
        }

        .bk-page { color: var(--bk-text); }

        /* ---------- Page header ---------- */
        .bk-header {
            display: flex; align-items: center; justify-content: space-between;
            flex-wrap: wrap; gap: 12px; margin-bottom: 22px;
        }
        .bk-header h1 { font-size: 1.5rem; font-weight: 700; margin: 0; letter-spacing: -.01em; }
        .bk-header p { margin: 2px 0 0; color: var(--bk-muted); font-size: .9rem; }

        /* ---------- Cards ---------- */
        .bk-card {
            background: #fff; border: 1px solid var(--bk-border);
            border-radius: var(--bk-radius);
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
        .bk-page .form-control[readonly] { background: var(--bk-bg); font-weight: 600; }

        .bk-btn {
            border: 0; border-radius: 10px; padding: .62rem 1.25rem; font-weight: 600; font-size: .9rem;
            cursor: pointer; transition: all .15s; display: inline-flex; align-items: center; justify-content: center; gap: 8px;
            text-decoration: none;
        }
        .bk-btn-primary { background: var(--bk-primary); color: #fff; box-shadow: 0 4px 12px rgba(79, 70, 229, .3); }
        .bk-btn-primary:hover { background: var(--bk-primary-dark); color: #fff; transform: translateY(-1px); }
        .bk-btn-light { background: #fff; color: var(--bk-text); border: 1px solid var(--bk-border); }
        .bk-btn-light:hover { background: var(--bk-bg); color: var(--bk-text); }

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
        .date-head .date-count {
            font-size: .72rem; font-weight: 600; color: var(--bk-success);
            background: var(--bk-success-soft); padding: 3px 10px; border-radius: 20px;
        }
        .room-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(68px, 1fr)); gap: 10px; }

        .room-chip {
            border-radius: 10px; padding: 10px 0; font-weight: 700; font-size: .9rem; text-align: center;
            border: 1.5px solid var(--bk-primary); background: #fff; color: var(--bk-primary);
            cursor: pointer; transition: all .15s;
        }
        .room-chip:hover:not(:disabled):not(.is-booked) { background: var(--bk-primary); color: #fff; transform: translateY(-2px); box-shadow: 0 6px 14px rgba(79, 70, 229, .25); }
        .room-chip.is-booked, .room-chip:disabled {
    background: var(--bk-danger); border-color: #fecaca; color: #fff;
    cursor: pointer; opacity: .85;
}
        .room-chip.selected-room {
            background-color: var(--bk-warning) !important; color: #000 !important; border-color: var(--bk-warning) !important;
            box-shadow: 0 4px 12px rgba(245, 158, 11, .35);
        }

        .empty-state { text-align: center; color: var(--bk-muted); padding: 34px 10px; font-size: .9rem; }
        .empty-state .icon { font-size: 2rem; display: block; margin-bottom: 6px; }

        /* ---------- Booking table ---------- */
        .bk-table-wrap { overflow-x: auto; border: 1px solid var(--bk-border); border-radius: 12px; }
        #booking_data { margin: 0; font-size: .86rem; }
        #booking_data thead th {
            background: #f1f5f9; color: var(--bk-muted); font-size: .7rem; text-transform: uppercase; letter-spacing: .05em;
            font-weight: 700; border-bottom: 1px solid var(--bk-border); white-space: nowrap; padding: .7rem .75rem !important;
        }
        #booking_data tbody td { vertical-align: middle; padding: .65rem .75rem !important; border-color: var(--bk-border); white-space: nowrap; }
        #booking_data tbody tr:hover { background: var(--bk-bg); }
        #booking_data .check-out-date { min-width: 140px; padding: .4rem .6rem; }
        #booking_data .day-count { font-weight: 700; color: var(--bk-primary-dark); }
        .btn-delete-booking, #booking_data .delete-booking {
            background: var(--bk-danger-soft); color: var(--bk-danger); border: 0; border-radius: 8px;
            font-weight: 600; font-size: .78rem; padding: .35rem .7rem;
        }
        #booking_data .delete-booking:hover { background: var(--bk-danger); color: #fff; }
        #booking_empty { display: none; }

        /* ---------- Summary ---------- */
        .bk-summary {
            background: var(--bk-bg); border: 1px dashed #cbd5e1; border-radius: 12px; padding: 16px; margin-top: 6px;
        }
        .bk-actions { display: flex; justify-content: flex-end; gap: 12px; margin-bottom: 30px; }
        .bk-actions .bk-btn { min-width: 120px; }

        .bk-input-group { position: relative; }
        .bk-input-group .cur {
            position: absolute; left: 14px; top: 50%; transform: translateY(-50%);
            color: var(--bk-muted); font-weight: 700; pointer-events: none;
        }
        .bk-input-group .form-control { padding-left: 32px; }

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
                            <h1>New Multiple Booking</h1>
                            <p>Select rooms, adjust the stay dates, then enter the customer details and save.</p>
                        </div>
                    </div>

                    <div class="row g-6">

                        {{-- ================= LEFT : ROOM LIST ================= --}}
                        <div class="col-12 col-xl-5">
                            <div class="bk-card">
                                <div class="bk-card-head">
                                    <span class="bk-step">1</span>
                                    <div>
                                        <h3>Room List</h3>
                                        <small>Pick a date range and choose from the available rooms</small>
                                    </div>
                                </div>
                                <div class="bk-card-body">

                                    <div class="bk-filter">
                                        <div class="bk-field">
                                            <label class="bk-label" for="start_date">{{ __('Start Date') }}</label>
                                            <input id="start_date" type="date" value="{{ date('Y-m-d') }}"
                                                class="form-control" name="start_date" />
                                        </div>
                                        <div class="bk-field">
                                            <label class="bk-label" for="end_date">{{ __('End Date') }}</label>
                                            <input id="end_date" type="date"
                                                value="{{ now()->addMonthsNoOverflow(3)->format('Y-m-d') }}"
                                                class="form-control" name="end_date" />
                                        </div>
                                        <div>
                                            <button type="button" id="searchBtn" class="bk-btn bk-btn-primary">
                                                {{ __('Search') }}
                                            </button>
                                        </div>
                                    </div>

                                    <div class="bk-legend">
                                        <span><i class="bk-dot available"></i> Available</span>
                                        <span><i class="bk-dot selected"></i> Selected</span>
                                        <span><i class="bk-dot booked"></i> Booked</span>
                                    </div>

                                    <div class="bk-rooms">
                                        <div id="room_wise_booking_list_container">
                                            <!-- Rooms will be dynamically appended here -->
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>

                        {{-- ================= RIGHT : DETAILS ================= --}}
                        <div class="col-12 col-xl-7">
                            <form id="kt_ecommerce_booking_submit"
                                class="form fv-plugins-bootstrap5 fv-plugins-framework" method="POST"
                                action="{{ route('multiple_booking_store') }}" enctype="multipart/form-data">
                                @csrf

                                <input type="hidden" name="submit_token" value="{{ (string) \Illuminate\Support\Str::uuid() }}">

                                {{-- Booking details --}}
                                <div class="bk-card">
                                    <div class="bk-card-head">
                                        <span class="bk-step">2</span>
                                        <div>
                                            <h3>Booking Details</h3>
                                            <small>Selected rooms and stay duration</small>
                                        </div>
                                    </div>
                                    <div class="bk-card-body">
                                        <div class="bk-table-wrap">
                                            <table id="booking_data" class="table table-hover align-middle">
                                                <thead>
                                                    <tr>
                                                        <th scope="col">ID</th>
                                                        <th scope="col">Room No</th>
                                                        <th scope="col">Price / Night</th>
                                                        <th scope="col">Check In</th>
                                                        <th scope="col">Check End</th>
                                                        <th scope="col">Check Out</th>
                                                        <th scope="col">Days</th>
                                                        <th scope="col">Action</th>
                                                    </tr>
                                                </thead>
                                                <tbody></tbody>
                                            </table>
                                            <div id="booking_empty" class="empty-state">
                                                <span class="icon">🛏️</span>
                                                No room selected yet. Choose a room from the list on the left.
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
                                            <small>Customer information and payment</small>
                                        </div>
                                    </div>
                                    <div class="bk-card-body">
                                        <div class="row g-5">

                                            <div class="col-md-6">
                                                <label class="bk-label required">Customer Type</label>
                                                <select class="form-select" data-control="select2"
                                                    name="customer_type" required>
                                                    @foreach ($customerTypes as $key => $value)
                                                        <option value="{{ $key }}"
                                                            {{ $loop->first ? 'selected' : '' }}>{{ $value }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>

                                            <div class="col-md-6">
                                                <label class="bk-label required">Customer Mobile</label>
                                                <input type="text" id="customer_mobile" name="customer_mobile"
                                                    class="form-control" placeholder="01XXXXXXXXX"
                                                    onkeyup="loadCustomerDetails(this.value);" value="" required>
                                            </div>

                                            <div class="col-md-6">
                                                <label class="bk-label required">Customer Name</label>
                                                <input type="text" id="customer_name" name="customer_name"
                                                    class="form-control" placeholder="Full name" value="" required>
                                            </div>

                                            <div class="col-md-6">
                                                <label class="bk-label">Customer NID</label>
                                                <input type="text" id="nid_number" name="nid_number"
                                                    class="form-control" placeholder="NID number" value="">
                                            </div>

                                            <div class="col-12">
                                                <label class="bk-label required">Customer Address</label>
                                                <input type="text" id="customer_address" name="customer_address"
                                                    class="form-control" placeholder="Full address" value="" required>
                                            </div>
                                        </div>

                                       
                                        {{-- Payment Summary --}}
                                        <div class="bk-summary mt-8">
                                            <div class="row g-5">

                                                {{-- Net Total --}}
                                                <div class="col-md-6">
                                                    <label class="bk-label">Net Total</label>
                                                    <div class="bk-input-group">
                                                        <span class="cur">৳</span>
                                                        <input type="text"
                                                            id="total_price"
                                                            name="net_total"
                                                            class="form-control"
                                                            placeholder="0"
                                                            value="0"
                                                            readonly>
                                                    </div>
                                                </div>

                                                {{-- Discount --}}
                                                <div class="col-md-6">
                                                    <label class="bk-label">Discount (Fixed)</label>
                                                    <div class="bk-input-group">
                                                        <span class="cur">৳</span>
                                                        <input type="number"
                                                            id="discount_amount"
                                                            name="discount_amount"
                                                            class="form-control"
                                                            placeholder="0"
                                                            value="{{ old('discount_amount', 0) }}"
                                                            min="0"
                                                            step="0.01">
                                                    </div>
                                                </div>

                                                {{-- Grand Total --}}
                                                <div class="col-md-6">
                                                    <label class="bk-label">Grand Total</label>
                                                    <div class="bk-input-group">
                                                        <span class="cur">৳</span>
                                                        <input type="text"
                                                            id="grand_total"
                                                            name="grand_total"
                                                            class="form-control"
                                                            placeholder="0"
                                                            value="0"
                                                            readonly>
                                                    </div>
                                                </div>

                                                {{-- Payment Method --}}
                                                <div class="col-md-6">
                                                    <label class="bk-label required" for="payment_method_id">
                                                        Payment Method
                                                    </label>

                                                    <select class="form-select"
                                                            id="payment_method_id"
                                                            name="payment_method_id"
                                                            required>
                                                        @foreach ($paymentMethods as $method)
                                                            <option value="{{ $method->id }}"
                                                                    data-type="{{ $method->type }}"
                                                                    data-ref="{{ $method->requires_reference ? 1 : 0 }}"
                                                                    data-number="{{ $method->account_number }}"
                                                                    {{ old('payment_method_id') == $method->id || (!old('payment_method_id') && $loop->first) ? 'selected' : '' }}>
                                                                {{ $method->name }}
                                                            </option>
                                                        @endforeach
                                                    </select>

                                                    <div class="form-text" id="pay_hint" style="display:none;"></div>
                                                </div>

                                                {{-- Transaction ID --}}
                                                <div class="col-md-6" id="pay_ref_wrap" style="display:none;">
                                                    <label class="bk-label" id="pay_ref_label" for="transaction_id">
                                                        Transaction ID
                                                    </label>
                                                    <input type="text"
                                                        id="transaction_id"
                                                        name="transaction_id"
                                                        class="form-control"
                                                        placeholder="Transaction / reference no"
                                                        value="{{ old('transaction_id') }}">
                                                </div>

                                                {{-- Sender Number --}}
                                                <div class="col-md-6" id="pay_sender_wrap" style="display:none;">
                                                    <label class="bk-label" for="sender_number">Sender Number</label>
                                                    <input type="text"
                                                        id="sender_number"
                                                        name="sender_number"
                                                        class="form-control"
                                                        placeholder="01XXXXXXXXX"
                                                        value="{{ old('sender_number') }}">
                                                </div>

                                                {{-- Received Amount --}}
                                                <div class="col-md-6">
                                                    <label class="bk-label required" for="paid_amount">
                                                        Received Amount
                                                    </label>
                                                    <div class="bk-input-group">
                                                        <span class="cur">৳</span>
                                                        <input type="number"
                                                            id="paid_amount"
                                                            name="paid_amount"
                                                            class="form-control"
                                                            placeholder="0"
                                                            value="{{ old('paid_amount', 0) }}"
                                                            min="0"
                                                            step="0.01"
                                                            required>
                                                    </div>
                                                </div>

                                                {{-- Due Amount --}}
                                                <div class="col-md-6">
                                                    <label class="bk-label">Due Amount</label>
                                                    <div class="bk-input-group">
                                                        <span class="cur">৳</span>
                                                        <input type="text"
                                                            id="due_amount"
                                                            name="due_amount"
                                                            class="form-control"
                                                            placeholder="0"
                                                            value="0"
                                                            readonly>
                                                    </div>
                                                </div>

                                            </div>
                                        </div>


                                    </div>
                                </div>

                                {{-- Actions --}}
                                <div class="bk-actions">
                                    <a href="{{ route('booking.create') }}" id="kt_ecommerce_add_product_cancel"
                                        class="bk-btn bk-btn-light">Cancel</a>
                                    <button type="submit" id="kt_ecommerce_booking_submit_btn"
                                        class="bk-btn bk-btn-primary">
                                        <span class="indicator-label">Save Booking</span>
                                        <span class="indicator-progress">Please wait...
                                            <span class="spinner-border spinner-border-sm align-middle ms-2"></span></span>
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

<script type="text/javascript">
    // ---------- Date limits ----------
    document.addEventListener('DOMContentLoaded', () => {
        const today = new Date().toISOString().split('T')[0];
        document.getElementById('start_date').setAttribute('min', today);
        document.getElementById('end_date').setAttribute('min', today);
    });

    var startDate = 0;
    var endDate = 0;

    $('#start_date').on('change', function() {
        startDate = $('#start_date').val();
        endDate = $('#end_date').val();
        if (new Date(startDate) > new Date(endDate)) {
            alert('The start date cannot be after the end date.');
            $('#start_date').val(endDate);
            startDate = endDate;
        }
        CallBack('list');
    });

    $('#end_date').on('change', function() {
        startDate = $('#start_date').val();
        endDate = $('#end_date').val();
        if (new Date(startDate) > new Date(endDate)) {
            alert('The end date cannot be before the start date.');
            $('#end_date').val(startDate);
            endDate = startDate;
        }
        CallBack('list');
    });
</script>

<script type="text/javascript">
    // ---------- Room list ----------
    function CallBack(pdfdata) {
        let url;
        var startDate = $('#start_date').val();
        var endDate = $('#end_date').val();

        url = '{{ route('booking_search', ['startDate' => ':startDate', 'endDate' => ':endDate']) }}';
        url = url.replace(':startDate', startDate);
        url = url.replace(':endDate', endDate);

        if (pdfdata == 'list') {
            $.ajax({
                url: url,
                type: 'GET',
                data: {
                    "_token": "{{ csrf_token() }}",
                },
                dataType: 'json',
                success: function(data) {
                    const $container = $('#room_wise_booking_list_container').empty();

                    if (!data.length) {
                        $container.html(
                            '<div class="empty-state"><span class="icon">🔍</span>No records found</div>');
                        return;
                    }

                    // Group rooms by date
                    const groups = {};
                    const order = [];
                    data.forEach(function(d) {
                        if (!groups[d.date]) {
                            groups[d.date] = [];
                            order.push(d.date);
                        }
                        groups[d.date].push(d);
                    });

                    order.forEach(function(date) {
                        const list = groups[date];
                        const available = list.filter(r => r.is_booked !== 'Booked').length;
                        const formattedDate = new Date(date).toLocaleDateString('en-US', {
                            weekday: 'short',
                            day: 'numeric',
                            month: 'long',
                            year: 'numeric',
                            timeZone: 'UTC'
                        });

                       const chips = list.map(function(d) {
    if (d.is_booked === 'Booked') {
        const b = d.booking || {};
        bookedInfo[d.room_id + '_' + d.date] = b;

        const tip = b.customer_name
            ? `${b.customer_name} | ${b.mobile} | ${b.booking_no}`
            : 'Booked';

        return `<button type="button" class="room-chip is-booked"
                    data-room-id="${d.room_id}" data-date="${d.date}"
                    data-room-no="${esc(d.room_number)}"
                    title="${esc(tip)}">${d.room_number}</button>`;
    }
    return `<button type="button" class="room-chip room-btn"
                data-room-id="${d.room_id}" data-date="${d.date}"
                title="৳ ${d.price_per_night} / night"
                onclick="addBooking(${d.room_id}, '${d.room_number}', ${d.price_per_night}, '${d.date}', '${d.date}')">${d.room_number}</button>`;
}).join('');

                        $container.append(`
                            <div class="date-group">
                                <div class="date-head">
                                    <span class="date-title">${formattedDate}</span>
                                    <span class="date-count">${available} available</span>
                                </div>
                                <div class="room-grid">${chips}</div>
                            </div>
                        `);
                    });

                    // Re-apply highlight for already selected rooms
                    $('#booking_data tbody tr').each(function() {
                        highlightRoomDates($(this).data('id'), $(this).attr('data-check-in'), $(this).attr('data-check-out'));
                    });
                },
            });
        }
    }
var bookedInfo = {};   // key: roomId_date

function esc(s) {
    return $('<div>').text(s ?? '').html();   // XSS safe
}
    CallBack("list");

    // ---------- Add booking row ----------
    function toISO(date) {
        return new Date(date).toISOString().split('T')[0];
    }

    // Clicking a selected room again unselects it
    function removeRoomDate(id, date) {
        let row = $('#booking_data tbody tr[data-id="' + id + '"]');

        if (!row.length) {
            $('.room-btn[data-room-id="' + id + '"][data-date="' + date + '"]').removeClass('selected-room');
            return;
        }

        let ci = row.attr('data-check-in');
        let co = row.find('.check-out-date').val();

        // Single-day booking: remove the whole row
        if (ci === co) {
            clearRoomHighlight(id);
            row.remove();
            updateTotalPrice();
            return;
        }

        let newCi = ci;
        let newCo = co;

        if (date === ci) {
            // First day unselected: move check-in forward by one day
            newCi = toISO(addDays(ci, 1));
            row.attr('data-check-in', newCi);
            row.find('.check-out-date').attr('data-check-in', newCi).data('check-in', newCi);
            row.find('td:eq(3)').html(formatDate(newCi) +
                '<input type="hidden" name="table_check_in_date[]" value="' + newCi + '">');
        } else {
            // Middle or last day unselected: move check-out to the previous day
            newCo = toISO(addDays(date, -1));
            row.find('.check-out-date').val(newCo);
            row.attr('data-check-out', newCo);
        }

        clearRoomHighlight(id);
        highlightRoomDates(id, newCi, newCo);
        updateDayCount(row);
        updateNextDay(row);
    }

    function addBooking(id, roomNumber, price, checkIn, checkOut) {
        // Already selected: unselect on click
        if ($('.room-btn[data-room-id="' + id + '"][data-date="' + checkIn + '"]').hasClass('selected-room')) {
            removeRoomDate(id, checkIn);
            return;
        }

        $('.room-btn[data-room-id="' + id + '"][data-date="' + checkIn + '"]').addClass('selected-room');

        let rowExists = false;
        let existingRow;

        $('#booking_data tbody tr').each(function() {
            let existingRoom = $(this).find("td:eq(1)").text().trim();
            if (existingRoom === String(roomNumber)) {
                rowExists = true;
                existingRow = $(this);
                return false;
            }
        });

        if (rowExists) {
            let existingCheckIn = existingRow.find("td:eq(3)").text();
            let existingCheckOut = existingRow.find(".check-out-date").val();

            if (new Date(checkIn) < new Date(existingCheckIn)) {
                existingRow.attr('data-check-in', checkIn);
                existingRow.find('.check-out-date').attr('data-check-in', checkIn).data('check-in', checkIn);
                existingRow.find("td:eq(3)").html(formatDate(checkIn) +
                    '<input type="hidden" name="table_check_in_date[]" value="' + checkIn + '">');
            }
            if (new Date(checkOut) > new Date(existingCheckOut)) {
                existingRow.find(".check-out-date").val(checkOut);
                existingRow.attr('data-check-out', checkOut);
            }
            clearRoomHighlight(id);
            highlightRoomDates(id, existingRow.attr('data-check-in'), existingRow.find('.check-out-date').val());
            updateDayCount(existingRow);
            updateNextDay(existingRow);
        } else {
            let nextDay = formatDate(addDays(checkOut, 1));

            let newRow = `
            <tr data-id="${id}" data-check-in="${checkIn}" data-check-out="${checkOut}">
                <td>${id}<input type="hidden" name="table_room_id[]" value="${id}"></td>
                <td><strong>${roomNumber}</strong><input type="hidden" name="table_room_number[]" value="${roomNumber}"></td>
                <td>${price}<input type="hidden" name="table_room_price[]" value="${price}"></td>
                <td>${formatDate(checkIn)}<input type="hidden" name="table_check_in_date[]" value="${checkIn}"></td>
                <td><input type="date" class="form-control form-control-sm check-out-date" name="table_check_out_date[]" value="${checkIn}" data-room-id="${id}" data-check-in="${checkIn}"></td>
                <td class="next-day">${nextDay}</td>
                <td class="day-count">${calculateDays(checkIn, checkOut)}</td>
                <td><button type="button" class="delete-booking">Delete</button></td>
            </tr>`;
            $('#booking_data tbody').append(newRow);
            highlightRoomDates(id, checkIn, checkOut);
            updateTotalPrice();
        }
    }

    function updateNextDay(row) {
        let checkOut = row.find(".check-out-date").val();
        row.find(".next-day").text(formatDate(addDays(checkOut, 1)));
    }

    // Check-out change: highlight + recalculation
    $(document).on('change', '.check-out-date', function() {
        let row = $(this).closest('tr');
        let roomId = row.data('id');
        let checkIn = row.attr('data-check-in');
        let checkOut = $(this).val();

        clearRoomHighlight(roomId);
        highlightRoomDates(roomId, checkIn, checkOut);
        row.attr('data-check-out', checkOut);

        updateDayCount(row);
        updateNextDay(row);
        updateTotalPrice();
    });

    function calculateDays(start, end) {
        let startDate = new Date(start);
        let endDate = new Date(end);
        startDate.setHours(0, 0, 0, 0);
        endDate.setHours(0, 0, 0, 0);
        endDate.setDate(endDate.getDate() + 1);
        let diffInDays = (endDate - startDate) / (1000 * 60 * 60 * 24);
        return Math.max(1, Math.round(diffInDays));
    }

    function addDays(date, days) {
        let result = new Date(date);
        result.setDate(result.getDate() + days);
        return result;
    }

    function formatDate(date) {
        let d = new Date(date);
        let month = String(d.getMonth() + 1).padStart(2, '0');
        let day = String(d.getDate()).padStart(2, '0');
        return `${month}/${day}/${d.getFullYear()}`;
    }

    function updateDayCount(row) {
        let checkIn = row.find("td:eq(3)").text();
        let checkOut = row.find(".check-out-date").val();
        row.find(".day-count").text(calculateDays(checkIn, checkOut));
        updateTotalPrice();
    }

    // Delete row
    $(document).on('click', '.delete-booking', function() {
        let row = $(this).closest('tr');
        clearRoomHighlight(row.data('id'));
        row.remove();
        updateTotalPrice();
    });

    // Availability check when check-out changes
    $(document).on('change', '.check-out-date', function() {
        let newCheckOut = $(this).val();
        let checkIn = $(this).data('check-in');
        let roomId = $(this).data('room-id');
        let row = $(this).closest('tr');

        if (new Date(newCheckOut) <= new Date(checkIn)) {
            alert("❌ Check-Out date must be after Check-In date.");
            $(this).val(checkIn);
            return;
        }

        let url =
            "{{ route('room_booking_search', ['id' => '__ID__', 'startDate' => '__START__', 'endDate_2' => '__END__']) }}"
            .replace('__ID__', roomId)
            .replace('__START__', checkIn)
            .replace('__END__', newCheckOut);

        $.ajax({
            url: url,
            type: 'GET',
            success: function(response) {
                let isConflict = response.some(day => day.is_booked === "Booked");

                if (isConflict) {
                    let bookedDates = response
                        .filter(day => day.is_booked === "Booked")
                        .map(day => day.date)
                        .join(', ');

                    alert(`❌ Room is NOT available for the selected dates. \nBooked dates: ${bookedDates}`);

                    $(row).find('.check-out-date').val(checkIn);
                    updateDayCount(row);
                    updateNextDay(row);
                }
            },
            error: function() {
                alert("⚠️ Error checking room availability.");
                $(row).find('.check-out-date').val(checkIn);
            }
        });
    });

    $('#searchBtn').on('click', function() {
        CallBack("list");
    });

 $('#kt_ecommerce_booking_submit').on('submit', function (e) {
    if (this.dataset.submitting === '1') {   // double click / double submit
        e.preventDefault();
        return;
    }
    if ($('#booking_data tbody tr').length === 0) {
        e.preventDefault();
        alert('Please select at least one room.');
        return;
    }
    this.dataset.submitting = '1';
    $('#kt_ecommerce_booking_submit_btn')
        .prop('disabled', true)
        .attr('data-kt-indicator', 'on');   // "Please wait..." dekhabe
});

// Back button diye fire ashle button abar chalu
window.addEventListener('pageshow', function (e) {
    if (e.persisted) {
        $('#kt_ecommerce_booking_submit')[0].dataset.submitting = '0';
        $('#kt_ecommerce_booking_submit_btn').prop('disabled', false).removeAttr('data-kt-indicator');
    }
});

    // ---------- Customer lookup ----------
    $(document).ready(function() {
        $('#customer_mobile').on('change', function() {
            loadCustomerDetails($(this).val());
        });
    });

    function loadCustomerDetails(customer_mobile) {
        if (!customer_mobile) return;
        let url = '{{ route('get_customer', ['customer_mobile' => ':customer_mobile']) }}';
        url = url.replace(':customer_mobile', customer_mobile);
        $.ajax({
            url: url,
            type: "GET",
            dataType: "json",
            success: function(data) {
                if (data) {
                    $('#customer_name').val(data.customer_name);
                    $('#nid_number').val(data.nid_number);
                    $('#customer_address').val(data.customer_address);
                }
            },
            error: function() {
                console.log('Error fetching customer data');
            }
        });
    }

    // ---------- Totals ----------
    
function updateTotalPrice() {
    let netTotal = 0;

    // Calculate total room rent
    $('#booking_data tbody tr').each(function () {
        const price = parseFloat(
            $(this).find('input[name="table_room_price[]"]').val()
        ) || 0;

        const days = parseInt($(this).find('.day-count').text()) || 1;

        netTotal += price * days;
    });

    // Discount cannot exceed Net Total
    let discount = parseFloat($('#discount_amount').val()) || 0;
    discount = Math.max(0, discount);
    discount = Math.min(discount, netTotal);

    $('#discount_amount').val(discount);

    // Grand Total = Net Total - Discount
    const grandTotal = Math.max(0, netTotal - discount);

    // Received Amount
    const received = Math.max(
        0,
        parseFloat($('#paid_amount').val()) || 0
    );

    // Due = Grand Total - Received
    const due = grandTotal - received;

    $('#total_price').val(
        netTotal.toLocaleString('en-BD', {
            minimumFractionDigits: 2,
            maximumFractionDigits: 2
        })
    );

    $('#grand_total').val(
        grandTotal.toLocaleString('en-BD', {
            minimumFractionDigits: 2,
            maximumFractionDigits: 2
        })
    );

    $('#due_amount').val(
        due < 0
            ? 'Advance: ' + Math.abs(due).toLocaleString('en-BD', {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2
            })
            : due.toLocaleString('en-BD', {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2
            })
    );

    // Empty state
    $('#booking_empty').toggle(
        $('#booking_data tbody tr').length === 0
    );
}

$(document).on(
    'input',
    '#paid_amount, #discount_amount',
    updateTotalPrice
);

$(document).ready(updateTotalPrice);


    // ---------- Highlight helpers ----------
    function getDatesBetween(start, end) {
        let dates = [];
        let current = new Date(start);
        let last = new Date(end);
        while (current <= last) {
            dates.push(current.toISOString().split('T')[0]);
            current.setDate(current.getDate() + 1);
        }
        return dates;
    }

    function highlightRoomDates(roomId, start, end) {
        getDatesBetween(start, end).forEach(date => {
            $('.room-btn[data-room-id="' + roomId + '"][data-date="' + date + '"]').addClass('selected-room');
        });
    }

    function clearRoomHighlight(roomId) {
        $('.room-btn[data-room-id="' + roomId + '"]').removeClass('selected-room');
    }

    // ---------- Payment method ----------
    function togglePaymentFields() {
        const $opt = $('#payment_method_id option:selected');
        if (!$opt.length) return;

        const type = $opt.attr('data-type');
        const needsRef = $opt.attr('data-ref') === '1';
        const number = $opt.attr('data-number');
        const paid = parseFloat($('#paid_amount').val()) || 0;
        const isCash = type === 'cash';
        const refRequired = needsRef && paid > 0;

        $('#pay_ref_wrap').toggle(!isCash);
        $('#pay_sender_wrap').toggle(type === 'mobile_banking');

        $('#pay_ref_label')
            .text(type === 'bank' ? 'Reference / Cheque No' : 'Transaction ID')
            .toggleClass('required', refRequired);
        $('#transaction_id').prop('required', refRequired);

        if (isCash) $('#transaction_id').val('');
        if (type !== 'mobile_banking') $('#sender_number').val('');

        if (number && !isCash) {
            $('#pay_hint').text('Receiving account: ' + number).show();
        } else {
            $('#pay_hint').hide();
        }
    }

    $(document).on('change', '#payment_method_id', togglePaymentFields);
    $(document).on('input', '#paid_amount', togglePaymentFields);
    $(document).ready(togglePaymentFields);


    $(document).on('click', '.room-chip.is-booked', function () {
    const key = $(this).data('room-id') + '_' + $(this).data('date');
    const b = bookedInfo[key];
    const roomNo = $(this).data('room-no');

    if (!b || !b.booking_no) {
        alert('Room ' + roomNo + ' is booked.');
        return;
    }

    const html = `
        <div style="text-align:left;line-height:1.9">
            <b>Booking No:</b> ${esc(b.booking_no)}<br>
            <b>Customer:</b> ${esc(b.customer_name)}<br>
            <b>Mobile:</b> ${esc(b.mobile)}<br>
            <b>Check In:</b> ${esc(b.check_in)}<br>
            <b>Check Out:</b> ${esc(b.check_out)}<br>
            <b>Days:</b> ${esc(b.total_days)}<br>
            <b>Payment:</b> ${esc(b.payment_status)}
        </div>`;

    if (window.Swal) {
        Swal.fire({ title: 'Room ' + roomNo + ' – Booked', html: html, confirmButtonText: 'Close' });
    } else {
        alert(`Room ${roomNo}\nBooking: ${b.booking_no}\nCustomer: ${b.customer_name}\nMobile: ${b.mobile}\n${b.check_in} → ${b.check_out}`);
    }
});
</script>
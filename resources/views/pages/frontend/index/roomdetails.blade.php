@extends('pages.frontend.layout.App')
@php
    $typeName = $room->types->type_name ?? 'Room';
    $thumb = fe_img($room->thumbnail_image);
    $images = collect([$thumb])->merge($room->details->map(fn ($d) => fe_img($d->image_path)))->unique()->values();
    $points = collect(preg_split('/\r\n|\r|\n/', (string) $room->description))->map(fn ($l) => trim($l))->filter()->values();
    $phone = $company->company_mobile ?? '';
    $wa = preg_replace('/\D/', '', config('resort.whatsapp'));
@endphp
@section('Resort', $typeName . ' ' . $room->room_number . ' – ' . ($company->company_name ?? 'Beach Valley Eco Resort'))
@section('og_image', $thumb)
@section('navclass', 'solid')
@section('content')
<section class="phero"><div class="wrap"><h1>{{ $typeName }} · {{ $room->room_number }}</h1>
    <div class="crumbs"><a href="{{ url('/') }}">Home</a> / <a href="{{ route('room2.index') }}">Rooms</a> / {{ $room->room_number }}</div></div></section>
<section class="sec">
    <div class="wrap rd">
        <div>
            <div class="gal-main">
                <img id="galMain" src="{{ $images[0] }}" alt="{{ $typeName }} {{ $room->room_number }}" fetchpriority="high" data-lb="room" data-src="{{ $images[0] }}">
                @if($images->count() > 1)<button class="gal-nav p" id="galP" aria-label="Previous">‹</button><button class="gal-nav n" id="galN" aria-label="Next">›</button>@endif
            </div>
            @if($images->count() > 1)
            <div class="thumbs">@foreach($images as $i => $src)<button type="button" class="{{ $i === 0 ? 'on' : '' }}" aria-label="Photo {{ $i + 1 }}"><img src="{{ $src }}" alt="" loading="lazy"></button>@endforeach</div>
            @endif

            <div class="facts">
                <div class="fact"><span>Room</span><b>{{ $room->room_number }}</b></div>
                <div class="fact"><span>Type</span><b>{{ $typeName }}</b></div>
                <div class="fact"><span>Capacity</span><b>{{ $room->capacity }} guests</b></div>
            </div>

            <h2 style="font-size:1.8rem">About this room</h2>
            @if($points->count())
                <ul class="checks">@foreach($points as $p)<li>{{ $p }}</li>@endforeach</ul>
            @else
                <p style="color:var(--ink-2)">A comfortable, eco-friendly {{ strtolower($typeName) }} close to the beach, with sea views, 24-hour electricity and complimentary breakfast.</p>
            @endif
            <p class="note" style="text-align:left">Check-in 12:30 PM · Check-out 11:00 AM</p>
        </div>

        <aside class="side">
            <div class="price">৳{{ number_format((float) $room->price_per_night) }} <small>/ night</small></div>
            <ul><li><span>Room</span><b>{{ $room->room_number }}</b></li><li><span>Type</span><b>{{ $typeName }}</b></li><li><span>Guests</span><b>{{ $room->capacity }}</b></li></ul>

            @if (session('success'))<div class="alert ok" style="margin-bottom:14px">{{ session('success') }}</div>@endif
            @if ($errors->any())<div class="alert bad" style="margin-bottom:14px">{{ $errors->first() }}</div>@endif

            @if(config('resort.frontend_booking_enabled'))
                <form method="POST" action="{{ route('book.room') }}" style="display:grid;gap:12px">@csrf
                    <input type="hidden" name="room_id" value="{{ $room->id }}">
                    <div class="fld"><label>Name</label><input name="customer_name" value="{{ old('customer_name') }}" required></div>
                    <div class="fld"><label>Mobile</label><input name="customer_phone" value="{{ old('customer_phone') }}" inputmode="tel" placeholder="01XXXXXXXXX" required></div>
                    <div class="fld"><label>Address</label><input name="customer_address" value="{{ old('customer_address') }}" required></div>
                    <div class="fld"><label for="check_in_date">Arrival</label><input type="date" id="check_in_date" name="arrival_date" min="{{ now()->toDateString() }}" value="{{ old('arrival_date') }}" required></div>
                    <div class="fld"><label for="check_out_date">Departure</label><input type="date" id="check_out_date" name="departure_date" min="{{ now()->toDateString() }}" value="{{ old('departure_date') }}" required></div>
                    <button class="btn btn-gold btn-block" type="submit">Request booking</button>
                </form>
            @else
                @if($wa)<a class="btn btn-gold btn-block" target="_blank" rel="noopener" href="https://wa.me/{{ $wa }}?text={{ rawurlencode('Hello! I want to book room ' . $room->room_number . ' (' . $typeName . ').') }}">Book on WhatsApp</a>@endif
                @if($phone)<a class="btn btn-dark-line btn-block" href="tel:{{ preg_replace('/[^\d+]/', '', $phone) }}">Call {{ $phone }}</a>@endif
                <p class="note">Reservations are confirmed by phone.</p>
            @endif

            @if($bookings->count())
                <p class="note" style="text-align:left;margin-top:18px"><b>Already booked:</b><br>@foreach($bookings->take(6) as $b){{ \Carbon\Carbon::parse($b['start'])->format('d M') }} – {{ \Carbon\Carbon::parse($b['end'])->format('d M') }}@if(!$loop->last) · @endif @endforeach</p>
            @endif
        </aside>
    </div>
</section>

@if($related->count())
<section class="sec alt"><div class="wrap"><div class="sec-head"><h2>You may also like</h2></div>
    <div class="rooms">@foreach($related as $room)@include('pages.frontend.index._room_card', ['room' => $room])@endforeach</div></div></section>
@endif
@push('scripts')<script>window.__gal=@json($images);</script>@endpush
@endsection

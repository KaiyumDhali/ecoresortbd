@extends('pages.frontend.layout.App')
@section('navclass', '')
@section('og_image', $sliders->first() ? fe_img($sliders->first()->slider_image) : asset('assets2/img/resort-story-img.jpg'))

@section('content')
<section class="hero">
    <div class="hero-slides" aria-hidden="true">
        @forelse($sliders as $i => $s)
            <div class="hero-slide {{ $i === 0 ? 'on' : '' }}">
                <img src="{{ fe_img($s->slider_image) }}" alt="" @if($i === 0) fetchpriority="high" @else loading="lazy" @endif decoding="async">
            </div>
        @empty
            <div class="hero-slide on"><img src="{{ asset('assets2/img/resort-story-img.jpg') }}" alt="" fetchpriority="high"></div>
        @endforelse
    </div>
    <div class="wrap">
        <span class="eyebrow" style="color:var(--gold)">Saint Martin Island · Bangladesh</span>
        <h1>Wake up to the <em>sea</em>,<br>right at your door.</h1>
        <p class="lead">Eco-friendly wood &amp; bamboo cottages on West Beach — every cottage with a view of the sea, 24-hour power and breakfast included.</p>
        <div class="hero-btns">
            <a class="btn btn-gold" href="{{ route('room2.index') }}">Explore rooms</a>
            <a class="btn btn-line" href="{{ route('contact.index') }}">Contact us</a>
        </div>
    </div>
    @if($sliders->count() > 1)
    <div class="dots">@foreach($sliders as $i => $s)<button class="{{ $i === 0 ? 'on' : '' }}" aria-label="Slide {{ $i + 1 }}"></button>@endforeach</div>
    @endif
</section>

<div class="bar"><div class="wrap">
    <form method="GET" action="{{ route('rooms.search') }}">
        <div class="fld"><label for="check_in_date">Check-in</label><input type="date" id="check_in_date" name="check_in_date" min="{{ now()->toDateString() }}" value="{{ now()->toDateString() }}" required></div>
        <div class="fld"><label for="check_out_date">Check-out</label><input type="date" id="check_out_date" name="check_out_date" min="{{ now()->toDateString() }}" value="{{ now()->addDay()->toDateString() }}" required></div>
        <div class="fld"><label for="capacity">Guests</label>
            <select id="capacity" name="capacity">@foreach([1,2,3,4,5,6] as $n)<option value="{{ $n }}" @selected($n == 2)>{{ $n }} {{ $n == 1 ? 'guest' : 'guests' }}</option>@endforeach</select></div>
        <button class="btn btn-sea" type="submit">Check availability</button>
    </form>
</div></div>

<section class="sec">
    <div class="wrap">
        <div class="split">
            <div class="pics rv">
                <img src="{{ asset('assets2/img/328712599_1157630461497820_2600237647450996729_n.jpg') }}" alt="Beach Valley Eco Resort" loading="lazy" width="520" height="650">
                <img class="sm" src="{{ asset('assets2/img/resot/resot-2.jpg') }}" alt="" loading="lazy">
            </div>
            <div class="rv">
                <span class="eyebrow">Welcome</span>
                <h2>A calm, natural getaway by the beach</h2>
                <p style="color:var(--ink-2)">Beach Valley Eco Resort blends nature, comfort and eco-friendly living. Enjoy gentle waves, fresh air and green surroundings — perfect for family trips, couple retreats or time with friends.</p>
                <ul class="checks">
                    <li>Eco-friendly wood, bamboo &amp; thatch cottages</li>
                    <li>Right on West Beach — step out of the gate to the sea</li>
                    <li>24-hour electricity, complimentary breakfast, own restaurant</li>
                </ul>
                <a class="btn btn-dark-line" href="{{ route('about.index') }}">More about us</a>
            </div>
        </div>
    </div>
</section>

<section class="sec alt" id="rooms">
    <div class="wrap">
        <div class="sec-head rv"><span class="eyebrow">Stay</span><h2>Rooms &amp; cottages</h2><p>Choose the stay that fits your group and budget.</p></div>
        <div class="rooms">
            @foreach($rooms as $room)
                @include('pages.frontend.index._room_card', ['room' => $room])
            @endforeach
        </div>
        <p style="text-align:center;margin-top:44px"><a class="btn btn-sea" href="{{ route('room2.index') }}">View all rooms</a></p>
    </div>
</section>

<section class="sec">
    <div class="wrap">
        <div class="sec-head rv"><span class="eyebrow">Why us</span><h2>Everything for a restful stay</h2></div>
        <div class="feats">
            <div class="feat rv"><i>🌿</i><h3>Eco cottages</h3><p>Built from wood, bamboo and thatch to blend into the island.</p></div>
            <div class="feat rv"><i>🌊</i><h3>Sea view</h3><p>Every cottage sees the sea — from the window or the veranda.</p></div>
            <div class="feat rv"><i>⚡</i><h3>24h power</h3><p>Reliable electricity round the clock for guests.</p></div>
            <div class="feat rv"><i>🍽️</i><h3>Own restaurant</h3><p>Free breakfast, lunch &amp; dinner on order, night-time BBQ.</p></div>
        </div>
    </div>
</section>

@if($galleryImages->count())
<section class="sec alt">
    <div class="wrap">
        <div class="sec-head rv"><span class="eyebrow">Gallery</span><h2>Moments at the resort</h2></div>
        <div class="mason">
            @foreach($galleryImages as $g)
                <button type="button" data-lb="home" data-src="{{ fe_img($g->image) }}" aria-label="Open photo"><img src="{{ fe_img($g->image) }}" alt="Resort photo" loading="lazy" decoding="async"></button>
            @endforeach
        </div>
        <p style="text-align:center;margin-top:36px"><a class="btn btn-dark-line" href="{{ route('gallery.index.fronend') }}">See full gallery</a></p>
    </div>
</section>
@endif

<section class="sec cta">
    <div class="wrap rv">
        <h2>Your room by the sea is waiting</h2>
        <p>Call or message us to reserve your dates — we reply fast.</p>
        <a class="btn btn-gold" href="{{ route('contact.index') }}">Reserve now</a>
    </div>
</section>
@endsection

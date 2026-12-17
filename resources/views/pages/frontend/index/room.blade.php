@extends('pages.frontend.layout.App')
@section('Resort', 'Rooms & Rates – ' . ($company->company_name ?? 'Beach Valley Eco Resort'))
@section('navclass', 'solid')
@section('content')
<section class="phero"><img class="bg" src="{{ asset('assets2/img/resot/resot-3.jpg') }}" alt="" fetchpriority="high"><div class="wrap"><h1>{{ $searched ? 'Available rooms' : 'Rooms & rates' }}</h1>
    <div class="crumbs"><a href="{{ url('/') }}">Home</a> / Rooms</div></div></section>
<section class="sec">
    <div class="wrap">
        <form class="bar-inline" method="GET" action="{{ route('rooms.search') }}" style="background:var(--sand);border-radius:var(--r);padding:20px;display:grid;grid-template-columns:repeat(auto-fit,minmax(160px,1fr));gap:14px;align-items:end;margin-bottom:44px">
            <div class="fld"><label for="check_in_date">Check-in</label><input type="date" id="check_in_date" name="check_in_date" min="{{ now()->toDateString() }}" value="{{ old('check_in_date', $fields['check_in_date'] ?? now()->toDateString()) }}" required>@error('check_in_date')<div class="err">{{ $message }}</div>@enderror</div>
            <div class="fld"><label for="check_out_date">Check-out</label><input type="date" id="check_out_date" name="check_out_date" min="{{ now()->toDateString() }}" value="{{ old('check_out_date', $fields['check_out_date'] ?? now()->addDay()->toDateString()) }}" required>@error('check_out_date')<div class="err">{{ $message }}</div>@enderror</div>
            <div class="fld"><label for="capacity">Guests</label><select id="capacity" name="capacity">@foreach(range(1,8) as $n)<option value="{{ $n }}" @selected(($fields['capacity'] ?? 2) == $n)>{{ $n }}</option>@endforeach</select></div>
            <button class="btn btn-sea" type="submit">Check availability</button>
        </form>

        @if($searched)
            <p style="text-align:center;color:var(--muted);margin:-20px 0 30px">{{ $rooms->count() }} room(s) free {{ \Carbon\Carbon::parse($fields['check_in_date'])->format('d M') }} – {{ \Carbon\Carbon::parse($fields['check_out_date'])->format('d M Y') }}. <a class="link" href="{{ route('room2.index') }}">Show all rooms</a></p>
        @endif

        @if($rooms->isEmpty())
            <div class="empty"><h3>No rooms free for those dates</h3><p>Try nearby dates, or call us — we may be able to help.</p><a class="btn btn-sea" href="{{ route('contact.index') }}">Contact us</a></div>
        @else
            <div class="rooms">@foreach($rooms as $room)@include('pages.frontend.index._room_card', ['room' => $room])@endforeach</div>
        @endif
    </div>
</section>
@endsection

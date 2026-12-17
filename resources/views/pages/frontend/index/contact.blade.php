@extends('pages.frontend.layout.App')
@section('Resort', 'Contact – ' . ($company->company_name ?? 'Beach Valley Eco Resort'))
@section('navclass', 'solid')
@section('content')
<section class="phero"><div class="wrap"><h1>Contact us</h1><div class="crumbs"><a href="{{ url('/') }}">Home</a> / Contact</div></div></section>
<section class="sec">
    <div class="wrap grid2">
        <div class="info">
            @if($company->company_address)<div class="it"><i>📍</i><div><b>Address</b><span>{{ $company->company_address }}</span></div></div>@endif
            @if($company->company_mobile)<div class="it"><i>📞</i><div><b>Mobile / WhatsApp</b><a href="tel:{{ preg_replace('/[^\d+]/', '', $company->company_mobile) }}">{{ $company->company_mobile }}</a></div></div>@endif
            @if($company->company_phone)<div class="it"><i>☎️</i><div><b>Phone</b><a href="tel:{{ preg_replace('/[^\d+]/', '', $company->company_phone) }}">{{ $company->company_phone }}</a></div></div>@endif
            @if($company->company_email)<div class="it"><i>✉️</i><div><b>Email</b><a href="mailto:{{ $company->company_email }}">{{ $company->company_email }}</a></div></div>@endif
            @if($company->factory_address)<div class="it"><i>🏢</i><div><b>Dhaka office</b><span>{{ $company->factory_address }}</span></div></div>@endif
        </div>
        <form class="form" method="POST" action="{{ route('contact.send') }}">
            @csrf
            <h2 style="font-size:1.9rem;margin:0">Send a message</h2>
            @if(session('success'))<div class="alert ok">{{ session('success') }}</div>@endif
            <div class="two">
                <div class="fld"><label for="name">Full name</label><input id="name" name="name" value="{{ old('name') }}" required>@error('name')<div class="err">{{ $message }}</div>@enderror</div>
                <div class="fld"><label for="phone">Phone</label><input id="phone" name="phone" value="{{ old('phone') }}" inputmode="tel" placeholder="01XXXXXXXXX">@error('phone')<div class="err">{{ $message }}</div>@enderror</div>
            </div>
            <div class="fld"><label for="email">Email</label><input id="email" type="email" name="email" value="{{ old('email') }}" required>@error('email')<div class="err">{{ $message }}</div>@enderror</div>
            <div class="fld"><label for="message">Message</label><textarea id="message" name="message" rows="5" required>{{ old('message') }}</textarea>@error('message')<div class="err">{{ $message }}</div>@enderror</div>
            <input class="hp" type="text" name="website" tabindex="-1" autocomplete="off" aria-hidden="true">
            <button class="btn btn-sea" type="submit">Send message</button>
        </form>
    </div>
</section>
@endsection

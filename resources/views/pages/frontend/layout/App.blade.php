@php
    $siteName = $company->company_name ?? 'Beach Valley Eco Resort';
    $pageTitle = trim($__env->yieldContent('Resort')) ?: $siteName.' – Eco Resort on Saint Martin Island';
    $pageDesc  = trim($__env->yieldContent('description')) ?: 'Stay at '.$siteName.', a peaceful beachfront eco resort in Saint Martin Island, Bangladesh. Cottages, duplex and couple rooms steps from the sea.';
    $pageImg   = trim($__env->yieldContent('og_image')) ?: asset('assets2/img/resort-story-img.jpg');
    $wa = preg_replace('/\D/', '', config('resort.whatsapp'));
    $tel = preg_replace('/[^\d+]/', '', $company->company_mobile ?? '');
    $route = request()->route()?->getName();
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $pageTitle }}</title>
    <meta name="description" content="{{ $pageDesc }}">
    <meta name="theme-color" content="#0b6e7f">
    <link rel="canonical" href="{{ url()->current() }}">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="{{ $siteName }}">
    <meta property="og:title" content="{{ $pageTitle }}">
    <meta property="og:description" content="{{ $pageDesc }}">
    <meta property="og:image" content="{{ $pageImg }}">
    <meta property="og:url" content="{{ url()->current() }}">
    <link rel="icon" href="{{ asset('assets2/img/fav-icon.png') }}" type="image/png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,500;0,600;0,700;1,500&family=Inter:wght@400;500;600&display=swap">
    <link rel="stylesheet" href="{{ asset('assets2/premium/premium.css') }}?v={{ filemtime(public_path('assets2/premium/premium.css')) }}">
    <script type="application/ld+json">
    {!! json_encode([
        '@context' => 'https://schema.org', '@type' => 'Resort', 'name' => $siteName,
        'url' => url('/'), 'telephone' => $company->company_mobile ?? null, 'email' => $company->company_email ?? null,
        'image' => $pageImg, 'address' => ['@type' => 'PostalAddress', 'streetAddress' => $company->company_address ?? null, 'addressCountry' => 'BD'],
        'priceRange' => '৳1000 - ৳8000',
    ], JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE) !!}
    </script>
    @stack('head')
</head>
<body>
<a href="#main" class="skip">Skip to content</a>

<header class="nav @yield('navclass')">
    <div class="wrap">
        <a class="brand" href="{{ route('index.view') }}" aria-label="{{ $siteName }} home">
            @if(!empty($company->company_logo_one))<img src="{{ fe_img($company->company_logo_one) }}" alt="" width="46" height="46">@endif
            <span>{{ \Illuminate\Support\Str::limit($siteName, 22, '') }}</span>
        </a>
        <button class="burger" aria-label="Menu" aria-expanded="false" aria-controls="menu"><span></span><span></span><span></span></button>
        <ul class="menu" id="menu">
            <li><a href="{{ route('index.view') }}" class="{{ $route=='index.view'?'on':'' }}">Home</a></li>
            <li><a href="{{ route('room2.index') }}" class="{{ in_array($route,['room2.index','rooms.search','roomdetails.index'])?'on':'' }}">Rooms</a></li>
            <li><a href="{{ route('gallery.index.fronend') }}" class="{{ $route=='gallery.index.fronend'?'on':'' }}">Gallery</a></li>
            <li><a href="{{ route('about.index') }}" class="{{ $route=='about.index'?'on':'' }}">About</a></li>
            <li><a href="{{ route('contact.index') }}" class="{{ $route=='contact.index'?'on':'' }}">Contact</a></li>
            <li class="nav-cta"><a class="btn btn-gold" href="{{ route('room2.index') }}">Book your stay</a></li>
        </ul>
    </div>
</header>

<main id="main">@yield('content')</main>

<footer class="foot">
    <div class="wrap">
        <div class="cols">
            <div>
                <div class="brand">@if(!empty($company->company_logo_two))<img src="{{ fe_img($company->company_logo_two) }}" alt="" loading="lazy" height="46">@endif<span>{{ $siteName }}</span></div>
                <p>A quiet beachfront eco resort on Saint Martin Island – coral shores, sea breeze and simple, comfortable stays.</p>
            </div>
            <div>
                <h4>Explore</h4>
                <ul>
                    <li><a href="{{ route('room2.index') }}">Rooms &amp; rates</a></li>
                    <li><a href="{{ route('gallery.index.fronend') }}">Gallery</a></li>
                    <li><a href="{{ route('about.index') }}">About us</a></li>
                    <li><a href="{{ route('contact.index') }}">Contact</a></li>
                </ul>
            </div>
            <div>
                <h4>Contact</h4>
                <ul>
                    @if(!empty($company->company_mobile))<li><a href="tel:{{ $tel }}">📞 {{ $company->company_mobile }}</a></li>@endif
                    @if(!empty($company->company_phone))<li><a href="tel:{{ preg_replace('/[^\d+]/','',$company->company_phone) }}">📞 {{ $company->company_phone }}</a></li>@endif
                    @if(!empty($company->company_email))<li><a href="mailto:{{ $company->company_email }}">✉️ {{ $company->company_email }}</a></li>@endif
                </ul>
            </div>
            <div>
                <h4>Find us</h4>
                <p>{{ $company->company_address ?? '' }}</p>
                @if(true)<p><a href="{{ $company->fb_url ?: 'https://www.facebook.com/beachvalleyresort/' }}" target="_blank" rel="noopener">Follow us on Facebook →</a></p>@endif
            </div>
        </div>
        <div class="bot">
            <span>© {{ date('Y') }} {{ $siteName }}. All rights reserved.</span>
            <span>Built by <a href="http://nrbtelecom.com/nrbit/index.php" target="_blank" rel="noopener">NRB Telecom Ltd.</a></span>
        </div>
    </div>
</footer>

<div class="fab">
    @if($wa)<a class="wa" href="https://wa.me/{{ $wa }}?text={{ rawurlencode('Hello! I would like to book a room.') }}" target="_blank" rel="noopener" aria-label="WhatsApp">💬</a>@endif
    @if($tel)<a class="ph" href="tel:{{ $tel }}" aria-label="Call us">📞</a>@endif
</div>

<div class="lb" id="lb" role="dialog" aria-modal="true" aria-label="Photo viewer">
    <button class="x" aria-label="Close">×</button><button class="p" aria-label="Previous">‹</button>
    <img src="" alt=""><button class="n" aria-label="Next">›</button><span class="c"></span>
</div>

<script src="{{ asset('assets2/premium/premium.js') }}?v={{ filemtime(public_path('assets2/premium/premium.js')) }}" defer></script>
@stack('scripts')
</body>
</html>

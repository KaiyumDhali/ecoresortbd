@extends('pages.frontend.layout.App')
@section('Resort', 'About – ' . ($company->company_name ?? 'Beach Valley Eco Resort'))
@section('navclass', 'solid')
@push('head')<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@400;500;600&display=swap"><style>.bn{font-family:'Hind Siliguri',var(--sans)}</style>@endpush
@section('content')
<section class="phero"><img class="bg" src="{{ asset('assets2/img/resort-story-img.jpg') }}" alt="" fetchpriority="high"><div class="wrap"><h1>About us</h1>
    <div class="crumbs bn">সেন্টমার্টিন দ্বীপের West Beach-এ, সমুদ্রের একেবারে গা ঘেঁষে।</div></div></section>

<section class="sec bn"><div class="wrap"><div class="split">
    <div class="pics rv"><img src="{{ asset('assets2/img/resot/resot-1.jpg') }}" alt="Beach Valley Eco Resort" loading="lazy"></div>
    <div class="rv">
        <span class="eyebrow">Our story</span>
        <h2>কেন Beach Valley Eco Resort?</h2>
        <p>Beach Valley একটি পরিবেশবান্ধব Eco Resort। কাঠ, বাঁশ ও ছনের সমন্বয়ে তৈরি আমাদের কটেজগুলো সেন্টমার্টিনের প্রাকৃতিক পরিবেশের সঙ্গে মিল রেখে সাজানো।</p>
        <p>রিসোর্টটি একেবারে সমুদ্রের গা ঘেঁষে। গেট দিয়ে বের হলেই সমুদ্র। আমাদের প্রতিটি কটেজ থেকেই সমুদ্র দেখা যায় — কোনো রুমে জানালা দিয়ে, কোনো রুমে বারান্দা থেকে।</p>
        <ul class="checks"><li>পরিবেশবান্ধব কটেজ</li><li>সমুদ্রের গা ঘেঁষে</li><li>প্রতিটি কটেজ থেকে সমুদ্র দেখা যায়</li></ul>
    </div></div></div></section>

<section class="sec alt bn"><div class="wrap">
    <div class="sec-head rv"><span class="eyebrow">Getting here</span><h2>কীভাবে আসবেন?</h2><p>জাহাজঘাট দ্বীপের পূর্বে; রিসোর্ট পশ্চিম পাশে West Beach-এ, গলাচিপার কাছাকাছি।</p></div>
    <div class="feats">
        <div class="feat rv"><i>🚢</i><h3>জাহাজঘাটে নামুন</h3><p>দ্বীপের পূর্ব দিকে</p></div>
        <div class="feat rv"><i>🛺</i><h3>অটোরিকশা নিন</h3><p>প্রায় ২০ মিনিট · ৩–৩.৫ কিমি · সাধারণত ৳২০০–৩০০</p></div>
        <div class="feat rv"><i>🏝️</i><h3>Beach Valley-তে পৌঁছান</h3><p>West Beach, গলাচিপার কাছে</p></div>
    </div></div></section>

<section class="sec bn"><div class="wrap">
    <div class="sec-head rv"><span class="eyebrow">Good to know</span><h2>সুবিধা ও সময়সূচি</h2></div>
    <div class="feats">
        <div class="feat rv"><i>⚡</i><h3>২৪ ঘণ্টা বিদ্যুৎ</h3><p>জেনারেটর/সোলারের মাধ্যমে অতিথিদের জন্য সার্বক্ষণিক বিদ্যুৎ।</p></div>
        <div class="feat rv"><i>🍳</i><h3>Breakfast ৭:০০–৯:৩০</h3><p>থাকার সঙ্গেই complimentary। সকাল ১০টার পর বন্ধ।</p></div>
        <div class="feat rv"><i>🍽️</i><h3>নিজস্ব রেস্টুরেন্ট</h3><p>দুপুর ও রাতের খাবার অর্ডারে; রাতে মাছ ও মুরগির BBQ।</p></div>
        <div class="feat rv"><i>🕛</i><h3>Check-in ১২:৩০ · Check-out ১১:০০</h3><p>Check-out-এর পরও লাগেজ Reception-এ রেখে বিচ, hammock, beach chair, charging ব্যবহার করতে পারবেন।</p></div>
    </div></div></section>

<section class="sec cta"><div class="wrap rv"><h2 class="bn">সমুদ্রের পাশে আপনার রুম প্রস্তুত থাকবে</h2><a class="btn btn-gold" href="{{ route('contact.index') }}">Contact us</a></div></section>
@endsection

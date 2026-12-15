@extends('pages.frontend.layout.App')

@section('content')
<link href="https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@400;500;600&family=Noto+Serif+Bengali:wght@500;700&display=swap" rel="stylesheet">
<style>
.bv{--deep:#0a3340;--lag:#1f8a8c;--foam:#e8f4f3;--sun:#f0b23e;--ink:#10252b;font-family:'Hind Siliguri',system-ui,sans-serif;color:var(--ink);line-height:1.8;font-size:1.05rem}
.bv *{box-sizing:border-box}
.bv h1,.bv h2,.bv h3{font-family:'Noto Serif Bengali','Hind Siliguri',serif;font-weight:700;line-height:1.3;margin:0}
.bv p{margin:0 0 1em}
.bv-w{max-width:1140px;margin:0 auto;padding:0 22px}
.bv-sec{padding:84px 0}
.bv-btn{display:inline-block;padding:12px 28px;border-radius:40px;background:var(--sun);color:var(--ink);font-weight:600;text-decoration:none;margin:6px 10px 6px 0}
.bv-btn--o{background:transparent;border:2px solid #fff;color:#fff}
.bv-btn:hover{color:var(--ink);filter:brightness(1.08)}.bv-btn--o:hover{color:#fff;background:rgba(255,255,255,.12)}
.bv-h2{font-size:clamp(1.7rem,3.6vw,2.6rem);margin-bottom:20px}

/* hero */
.bv-hero{position:relative;color:#fff;background:var(--deep) center/cover;padding:170px 0 150px}
.bv-hero::before{content:"";position:absolute;inset:0;background:linear-gradient(180deg,rgba(10,51,64,.55),rgba(10,51,64,.88))}
.bv-hero .bv-w{position:relative}
.bv-hero h1{font-size:clamp(2.6rem,7.5vw,5.8rem);color:#fff;max-width:12ch}
.bv-hero p{max-width:42ch;font-size:1.25rem;margin:22px 0 28px;color:#d4ecea}
.bv-wave{position:absolute;left:0;right:0;bottom:-1px;line-height:0}
.bv-wave svg{width:100%;height:70px;display:block}

/* poem */
.bv-poem{background:var(--foam);text-align:center}
.bv-poem p{font-family:'Noto Serif Bengali',serif;font-size:clamp(1.15rem,2.4vw,1.6rem);margin:0 0 .35em;color:var(--deep)}
.bv-poem p.last{margin-top:1.1em;font-size:clamp(1.3rem,3vw,2rem);color:var(--lag)}

/* why */
.bv-why{display:grid;grid-template-columns:5fr 6fr;gap:56px;align-items:center}
.bv-img{position:relative}
.bv-img img{width:100%;border-radius:4px;display:block;aspect-ratio:4/5;object-fit:cover;background:var(--lag)}
.bv-img span{position:absolute;right:-14px;bottom:28px;background:var(--sun);padding:10px 18px;font-weight:600;border-radius:3px}
.bv-tiles{display:grid;grid-template-columns:repeat(3,1fr);gap:14px;margin-top:26px}
.bv-tile{background:var(--foam);padding:16px;border-radius:4px;font-weight:500;line-height:1.5}
.bv-tile i{display:block;color:var(--lag);font-size:1.6rem;margin-bottom:8px}

/* route */
.bv-route{background:var(--deep);color:#fff}
.bv-route .bv-h2{color:#fff}
.bv-steps{display:grid;grid-template-columns:repeat(3,1fr);gap:0;margin:36px 0;counter-reset:s}
.bv-step{padding:0 26px 0 0;border-top:2px solid var(--sun);padding-top:18px;counter-increment:s}
.bv-step::before{content:counter(s);display:inline-block;width:34px;height:34px;line-height:34px;text-align:center;border-radius:50%;background:var(--sun);color:var(--ink);font-weight:700;margin-bottom:10px}
.bv-step b{display:block;font-size:1.2rem}
.bv-step span{color:#b9d9d6}
.bv-stats{display:flex;flex-wrap:wrap;gap:16px}
.bv-stat{flex:1 1 180px;background:rgba(255,255,255,.07);padding:18px 22px;border-radius:4px}
.bv-stat b{display:block;font-family:'Noto Serif Bengali',serif;font-size:1.9rem;color:var(--sun)}

/* power + food */
.bv-two{display:grid;grid-template-columns:1fr 1.4fr;gap:28px}
.bv-card{border:1px solid #cfe3e2;padding:34px;border-radius:4px}
.bv-big{font-family:'Noto Serif Bengali',serif;font-size:5.5rem;line-height:1;color:var(--lag);font-weight:700}
.bv-meal{display:flex;gap:16px;padding:14px 0;border-top:1px solid #d9e8e7}
.bv-meal:first-of-type{border-top:0}
.bv-meal i{color:var(--lag);font-size:1.5rem;width:30px;text-align:center;margin-top:4px}
.bv-meal b{display:block}

/* day rhythm */
.bv-day{background:var(--foam)}
.bv-ruler{position:relative;height:12px;background:#c5dedc;border-radius:12px;margin:96px 0 96px}
.bv-band{position:absolute;left:0;width:41.67%;top:0;bottom:0;background:var(--lag);border-radius:12px 0 0 12px}
.bv-band em{position:absolute;left:0;bottom:22px;font-style:normal;font-weight:600;color:var(--deep);white-space:nowrap}
.bv-mk{position:absolute;top:-6px;width:4px;height:24px;background:var(--deep);border-radius:2px}
.bv-mk span{position:absolute;white-space:nowrap;transform:translateX(-50%);text-align:center;font-weight:600;line-height:1.35;left:2px}
.bv-mk.up span{bottom:34px}.bv-mk.dn span{top:36px}
.bv-mk.end span{transform:translateX(-100%);left:4px;text-align:right}
.bv-mk small{display:block;font-weight:400;color:#4b6a6f}
.bv-notes{display:grid;grid-template-columns:repeat(2,1fr);gap:24px}
.bv-notes>div{background:#fff;padding:26px;border-radius:4px;border-left:4px solid var(--sun)}
.bv-notes h3{font-size:1.25rem;margin-bottom:10px}

/* after checkout */
.bv-chips{display:flex;flex-wrap:wrap;gap:12px;margin:20px 0 26px}
.bv-chips span{padding:10px 20px;border-radius:40px;background:var(--foam);font-weight:500}
.bv-chips i{color:var(--lag);margin-right:8px}
.bv-cta{background:var(--lag);color:#fff;text-align:center;padding:64px 0}
.bv-cta h2{color:#fff;margin-bottom:18px}

@media(max-width:860px){
 .bv-sec{padding:60px 0}.bv-hero{padding:130px 0 110px}
 .bv-why,.bv-two,.bv-notes{grid-template-columns:1fr}
 .bv-steps{grid-template-columns:1fr;gap:20px}.bv-img span{right:10px}
 .bv-tiles{grid-template-columns:1fr}.bv-ruler{margin:90px 0}
 .bv-mk span,.bv-band em{font-size:.9rem}
}
</style>

<main class="bv">
 <section class="bv-hero" style="background-image:url('{{ asset('assets2/img/resort-story-img.jpg') }}')">
  <div class="bv-w">
   <h1>Beach Valley Eco Resort</h1>
   <p>সেন্টমার্টিন দ্বীপের West Beach-এ, সমুদ্রের একেবারে গা ঘেঁষে।</p>
   <a class="bv-btn" href="{{ route('contact.index') }}">Contact us</a>
   <a class="bv-btn bv-btn--o" href="#route">কীভাবে আসবেন</a>
  </div>
  <div class="bv-wave"><svg viewBox="0 0 1440 70" preserveAspectRatio="none"><path fill="#e8f4f3" d="M0 40c240 40 480 40 720 10s480-30 720 5v15H0z"/></svg></div>
 </section>

 <section class="bv-sec bv-poem">
  <div class="bv-w">
   <p>সেন্টমার্টিন দ্বীপে এসে যদি আপনি চান—</p>
   <p>সমুদ্রের খুব কাছে থাকতে,</p>
   <p>রুমের ভেতর থেকেই সমুদ্র দেখতে,</p>
   <p>জানালা দিয়ে নীল জলরাশি উপভোগ করতে,</p>
   <p>আর রাতে ঘুমানোর সময় শুনতে চান সমুদ্রের ঢেউয়ের মৃদু গর্জন—</p>
   <p class="last">তাহলে আপনাকে স্বাগতম Beach Valley Eco Resort-এ।</p>
  </div>
 </section>

 <section class="bv-sec">
  <div class="bv-w bv-why">
   <div class="bv-img">
    <img src="{{ asset('assets2/img/resot/resot-1.jpg') }}" alt="Beach Valley Eco Resort" loading="lazy">
    <span>কাঠ, বাঁশ ও ছনের কটেজ</span>
   </div>
   <div>
    <h2 class="bv-h2">কেন Beach Valley Eco Resort?</h2>
    <p>Beach Valley একটি পরিবেশবান্ধব Eco Resort। কাঠ, বাঁশ ও ছনের সমন্বয়ে তৈরি আমাদের কটেজগুলো সেন্টমার্টিনের প্রাকৃতিক পরিবেশের সঙ্গে মিল রেখে সাজানো।</p>
    <p>রিসোর্টটি একেবারে সমুদ্রের গা ঘেঁষে। রিসোর্টের গেট দিয়ে বের হলেই আপনি সমুদ্রের কাছে পৌঁছে যাবেন। সামনের সৈকতে বসে সমুদ্র দেখতে, পানিতে গোসল করতে, অথবা শুধু ঢেউয়ের শব্দ শুনে নিরিবিলি সময় কাটাতে পারবেন।</p>
    <p>আর সবচেয়ে গুরুত্বপূর্ণ বিষয়, আমাদের প্রতিটি কটেজ থেকেই সমুদ্র দেখা যায়। কোনো রুমে জানালা দিয়ে, কোনো রুমে বারান্দা থেকে।</p>
    <div class="bv-tiles">
     <div class="bv-tile"><i class="fa fa-leaf"></i>পরিবেশবান্ধব কটেজ</div>
     <div class="bv-tile"><i class="fa fa-sun-o"></i>সমুদ্রের গা ঘেঁষে</div>
     <div class="bv-tile"><i class="fa fa-bed"></i>প্রতিটি কটেজ থেকে সমুদ্র দেখা যায়</div>
    </div>
   </div>
  </div>
 </section>

 <section class="bv-sec bv-route" id="route">
  <div class="bv-w">
   <h2 class="bv-h2">কীভাবে আসবেন?</h2>
   <p style="max-width:62ch">সেন্টমার্টিনের জাহাজঘাট দ্বীপের পূর্ব দিকে। রিসোর্টটি দ্বীপের পশ্চিম পাশে, West Beach-এ, গলাচিপার কাছাকাছি।</p>
   <div class="bv-steps">
    <div class="bv-step"><b>জাহাজঘাটে নামুন</b><span>দ্বীপের পূর্ব দিকে</span></div>
    <div class="bv-step"><b>অটোরিকশা নিন</b><span>পশ্চিম পাশের West Beach-এর দিকে</span></div>
    <div class="bv-step"><b>Beach Valley-তে পৌঁছান</b><span>গলাচিপার কাছাকাছি</span></div>
   </div>
   <div class="bv-stats">
    <div class="bv-stat"><b>৩ - ৩.৫ কিমি</b>জাহাজঘাট থেকে দূরত্ব</div>
    <div class="bv-stat"><b>প্রায় ২০ মিনিট</b>অটোরিকশায় সময়</div>
    <div class="bv-stat"><b>৳২০০ - ৩০০</b>সাধারণ ভাড়া, পর্যটকের চাপে কম-বেশি হতে পারে</div>
   </div>
  </div>
 </section>

 <section class="bv-sec">
  <div class="bv-w bv-two">
   <div class="bv-card">
    <div class="bv-big">২৪</div>
    <h3 style="margin:8px 0 12px">ঘণ্টা বিদ্যুৎ</h3>
    <p>সেন্টমার্টিনে জাতীয় গ্রিডের বিদ্যুৎ নেই। প্রতিটি রিসোর্টকে জেনারেটর, সোলার বা অন্য ব্যবস্থায় নিজে বিদ্যুৎ তৈরি করতে হয়। Beach Valley-তে অতিথিদের জন্য ২৪ ঘণ্টা বিদ্যুৎ সার্ভিস আছে।</p>
   </div>
   <div class="bv-card">
    <h3 style="margin-bottom:12px">আমাদের নিজস্ব রেস্টুরেন্ট</h3>
    <div class="bv-meal"><i class="fa fa-coffee"></i><div><b>Breakfast Complimentary</b>থাকার সঙ্গেই সকালের নাশতা।</div></div>
    <div class="bv-meal"><i class="fa fa-cutlery"></i><div><b>দুপুর ও রাতের খাবার</b>পেমেন্ট করে অর্ডার করতে পারবেন।</div></div>
    <div class="bv-meal"><i class="fa fa-fire"></i><div><b>রাতে BBQ</b>মাছ ও মুরগির BBQ কেজি হিসেবে পাওয়া যায়।</div></div>
   </div>
  </div>
 </section>

 <section class="bv-sec bv-day">
  <div class="bv-w">
   <h2 class="bv-h2">সকাল থেকে দুপুর: সময়গুলো মনে রাখুন</h2>
   <div class="bv-ruler" aria-label="সকাল ৭টা থেকে দুপুর ১টা পর্যন্ত সময়রেখা">
    <div class="bv-band"><em>Breakfast ৭:০০ - ৯:৩০</em></div>
    <div class="bv-mk dn" style="left:50%"><span>১০:০০<small>Breakfast বন্ধ</small></span></div>
    <div class="bv-mk up" style="left:66.67%"><span>১১:০০<small>Check-out</small></span></div>
    <div class="bv-mk dn end" style="left:91.67%"><span>১২:৩০<small>Check-in</small></span></div>
   </div>
   <div class="bv-notes">
    <div>
     <h3>Breakfast-এর সময়</h3>
     <p>সকাল ৭টা থেকে ৯টা ৩০ মিনিট পর্যন্ত। সকাল ১০টার পর Breakfast দেওয়া হয় না, কারণ তখন Check-out করা অতিথিদের রুম প্রস্তুত এবং দুপুরের রান্নার প্রস্তুতি শুরু হয়ে যায়। অনুগ্রহ করে নির্ধারিত সময়ের মধ্যে নাশতা সেরে নেবেন।</p>
    </div>
    <div>
     <h3>Check-in ও Check-out</h3>
     <p>Check-in দুপুর ১২টা ৩০ মিনিট, Check-out সকাল ১১টা। সেন্টমার্টিনের যাতায়াত জাহাজের সময়সূচির ওপর নির্ভর করে। ঢাকা থেকে লম্বা পথ পাড়ি দিয়ে আসা অতিথির রুম ১২:৩০-এ তৈরি রাখতে আগের অতিথিকে ১১টার মধ্যে Check-out করতে হয়। এতে সবাই ভালো সার্ভিস পাবেন।</p>
    </div>
   </div>
  </div>
 </section>

 <section class="bv-sec">
  <div class="bv-w">
   <h2 class="bv-h2">Check-out-এর পরও আপনি আমাদের অতিথি</h2>
   <p style="max-width:70ch">সকাল ১১টায় রুম ছাড়লেও ভ্রমণ শেষ হয়ে যায় না। লাগেজ আমাদের Reception-এ নিরাপদে রেখে যেতে পারবেন এবং জাহাজ ছাড়ার সময় পর্যন্ত রিসোর্টের পরিবেশ ও সুবিধা উপভোগ করতে পারবেন।</p>
   <div class="bv-chips">
    <span><i class="fa fa-sun-o"></i>Beach</span>
    <span><i class="fa fa-shower"></i>Common Toilet</span>
    <span><i class="fa fa-umbrella"></i>Beach Chair</span>
    <span><i class="fa fa-moon-o"></i>Hammock</span>
    <span><i class="fa fa-plug"></i>Mobile Charging</span>
    <span><i class="fa fa-suitcase"></i>Luggage at Reception</span>
   </div>
  </div>
 </section>

 <section class="bv-cta">
  <div class="bv-w">
   <h2>সমুদ্রের পাশে আপনার রুম প্রস্তুত থাকবে</h2>
   <a class="bv-btn" href="{{ route('contact.index') }}">Contact us</a>
  </div>
 </section>
</main>
@endsection
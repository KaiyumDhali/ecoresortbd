@extends('pages.frontend.layout.App')

@section('content')
    @php
        $images = $room->details
            ->map(fn($d) => asset(Storage::url($d->image_path)))
            ->values();
        $points = collect(preg_split('/\r\n|\r|\n/', (string) $room->description))
            ->map(fn($l) => trim($l))
            ->filter()
            ->values();
        $typeName = $room->types?->type_name ?? 'Room';
        $thumbUrl = $room->thumbnail_image ? asset(Storage::url($room->thumbnail_image)) : null;
    @endphp

    <main class="rd-page">
        <div class="rd-wrap">

            {{-- Breadcrumb --}}
            <nav class="rd-breadcrumb">
                <a href="{{ url('/') }}">Home</a>
                <span>/</span>
                <a href="{{ url('/') }}#rooms">Rooms</a>
                <span>/</span>
                <strong>{{ $typeName }} - {{ $room->room_number }}</strong>
            </nav>

            {{-- Hero (thumbnail, full image) --}}
            <section class="rd-hero">
                @if ($thumbUrl)
                    <img src="{{ $thumbUrl }}" alt="{{ $typeName }}" class="rd-zoom">
                    <span class="rd-zoom-hint">Click to enlarge</span>
                @else
                    <div class="rd-hero-empty"></div>
                @endif
            </section>

            {{-- Title --}}
            <div class="rd-head">
                <span class="rd-badge">{{ $typeName }}</span>
                <h1>{{ $typeName }} <small>Room {{ $room->room_number }}</small></h1>
            </div>

            <div class="rd-grid">

                {{-- LEFT --}}
                <div class="rd-main">

                    {{-- Quick facts --}}
                    <div class="rd-facts">
                        <div class="rd-fact">
                            <span class="rd-fact-label">Room No</span>
                            <span class="rd-fact-value">{{ $room->room_number }}</span>
                        </div>
                        <div class="rd-fact">
                            <span class="rd-fact-label">Type</span>
                            <span class="rd-fact-value">{{ $typeName }}</span>
                        </div>
                        <div class="rd-fact">
                            <span class="rd-fact-label">Capacity</span>
                            <span class="rd-fact-value">{{ $room->capacity }} Guests</span>
                        </div>
                    </div>

                    {{-- Gallery --}}
                    @if ($images->count())
                        <h2 class="rd-title">Gallery</h2>
                        <div class="rd-gallery" id="rdGallery">
                            <div class="rd-stage">
                                <div class="rd-stage-bg" id="rdBg"></div>
                                <img id="rdMain" src="{{ $images[0] }}" alt="Room image" class="rd-zoom-gallery">
                                @if ($images->count() > 1)
                                    <button type="button" class="rd-nav rd-prev" id="rdPrev" aria-label="Previous">&#8249;</button>
                                    <button type="button" class="rd-nav rd-next" id="rdNext" aria-label="Next">&#8250;</button>
                                @endif
                                <span class="rd-count" id="rdCount">1 / {{ $images->count() }}</span>
                            </div>

                            @if ($images->count() > 1)
                                <div class="rd-thumbs" id="rdThumbs">
                                    @foreach ($images as $i => $src)
                                        <button type="button" class="rd-thumb {{ $i === 0 ? 'active' : '' }}"
                                            data-index="{{ $i }}">
                                            <img src="{{ $src }}" alt="">
                                        </button>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    @endif

                    {{-- Services --}}
                    <h2 class="rd-title">Room Services</h2>
                    @if ($points->count())
                        <ul class="rd-services">
                            @foreach ($points as $point)
                                <li>{{ $point }}</li>
                            @endforeach
                        </ul>
                    @else
                        <p class="rd-muted">No description available.</p>
                    @endif
                </div>

                {{-- RIGHT --}}
                <aside class="rd-side">
    <div class="rd-card rd-card-disabled">
        <div class="rd-price">
            <span class="rd-currency">৳</span>{{ number_format((float) $room->price_per_night) }}
            <small>/ night</small>
        </div>

        <ul class="rd-card-list">
            <li><span>Room</span><strong>{{ $typeName }}</strong></li>
            <li><span>Room No</span><strong>{{ $room->room_number }}</strong></li>
            <li><span>Capacity</span><strong>{{ $room->capacity }} Guests</strong></li>
        </ul>

        {{-- Booking apatoto bondho. Chalu korte chaile niche-r button ta
             <a href="{{ route('...') }}" class="rd-btn rd-btn-primary">Book Now</a> kore din --}}
        <button type="button" class="rd-btn rd-btn-disabled" disabled>
            Booking
        </button>

        <p class="rd-note">Please contact us for reservation.</p>

        @if (!empty($company?->phone))
            <a href="tel:{{ $company->phone }}" class="rd-btn rd-btn-ghost" style="margin-top:12px;">
                Call: {{ $company->phone }}
            </a>
        @endif
    </div>
</aside>

            </div>
        </div>
    </main>

    {{-- Lightbox --}}
    <div class="rd-lb" id="rdLb">
        <button type="button" class="rd-lb-close" id="rdLbClose" aria-label="Close">&times;</button>
        <button type="button" class="rd-lb-nav rd-lb-prev" id="rdLbPrev" aria-label="Previous">&#8249;</button>
        <img id="rdLbImg" src="" alt="">
        <button type="button" class="rd-lb-nav rd-lb-next" id="rdLbNext" aria-label="Next">&#8250;</button>
        <span class="rd-lb-count" id="rdLbCount"></span>
    </div>

    <style>
        .rd-page { background: #faf9f7; padding: 100px 0 80px; color: #222; }
        .rd-wrap { max-width: 1180px; margin: 0 auto; padding: 0 20px; }

        /* Breadcrumb */
        .rd-breadcrumb { font-size: 13px; color: #888; margin-bottom: 18px; display: flex; gap: 8px; flex-wrap: wrap; }
        .rd-breadcrumb a { color: #888; text-decoration: none; }
        .rd-breadcrumb a:hover { color: #1f6f9f; }
        .rd-breadcrumb strong { color: #222; font-weight: 600; }

        /* Hero: natural size, full image */
        .rd-hero { position: relative; border-radius: 18px; overflow: hidden; background: #f0eee9; text-align: center; }
        .rd-hero img { display: block; width: 100%; height: auto; max-height: 640px; object-fit: contain; margin: 0 auto; cursor: zoom-in; }
        .rd-hero-empty { height: 300px; background: linear-gradient(135deg, #cfd8dc, #eceff1); }
        .rd-zoom-hint { position: absolute; right: 14px; bottom: 14px; background: rgba(0,0,0,.6); color: #fff; font-size: 12px; padding: 5px 12px; border-radius: 20px; pointer-events: none; }
        .rd-zoom-gallery { cursor: zoom-in; }

        /* Title */
        .rd-head { margin: 24px 0 0; }
        .rd-badge { display: inline-block; background: #e6f1f8; color: #1f6f9f; padding: 6px 14px; border-radius: 30px; font-size: 12px; letter-spacing: 1.5px; text-transform: uppercase; margin-bottom: 10px; font-weight: 600; }
        .rd-head h1 { font-size: 38px; font-weight: 700; margin: 0; line-height: 1.15; color: #222; }
        .rd-head h1 small { display: block; font-size: 17px; font-weight: 400; color: #777; margin-top: 6px; }

        /* Layout */
        .rd-grid { display: grid; grid-template-columns: minmax(0, 1fr) 340px; gap: 36px; margin-top: 36px; align-items: start; }

        /* Facts */
        .rd-facts { display: grid; grid-template-columns: repeat(3, 1fr); gap: 14px; margin-bottom: 38px; }
        .rd-fact { background: #fff; border: 1px solid #eee; border-radius: 12px; padding: 16px 18px; }
        .rd-fact-label { display: block; font-size: 12px; color: #999; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 4px; }
        .rd-fact-value { font-size: 17px; font-weight: 600; color: #222; }

        .rd-title { font-size: 22px; font-weight: 700; margin: 0 0 18px; padding-bottom: 12px; position: relative; }
        .rd-title::after { content: ""; position: absolute; left: 0; bottom: 0; width: 44px; height: 3px; background: #1f6f9f; border-radius: 3px; }

        /* Gallery */
        .rd-gallery { margin-bottom: 42px; }
        .rd-stage { position: relative; height: 480px; border-radius: 14px; overflow: hidden; background: #222; }
        .rd-stage-bg { position: absolute; inset: -30px; background-size: cover; background-position: center; filter: blur(28px) brightness(.7); transition: background-image .3s; }
        #rdMain { position: relative; z-index: 1; width: 100%; height: 100%; object-fit: contain; display: block; }
        .rd-nav { position: absolute; z-index: 2; top: 50%; transform: translateY(-50%); width: 44px; height: 44px; border: 0; border-radius: 50%; background: rgba(255,255,255,.9); color: #222; font-size: 28px; line-height: 1; cursor: pointer; box-shadow: 0 4px 14px rgba(0,0,0,.25); transition: .2s; }
        .rd-nav:hover { background: #1f6f9f; color: #fff; }
        .rd-prev { left: 14px; }
        .rd-next { right: 14px; }
        .rd-count { position: absolute; z-index: 2; right: 14px; bottom: 14px; background: rgba(0,0,0,.6); color: #fff; font-size: 12px; padding: 4px 12px; border-radius: 20px; }
        .rd-thumbs { display: flex; gap: 10px; margin-top: 12px; overflow-x: auto; padding-bottom: 4px; }
        .rd-thumb { flex: 0 0 110px; height: 76px; padding: 0; border: 2px solid transparent; border-radius: 8px; overflow: hidden; background: #ddd; cursor: pointer; opacity: .65; transition: .2s; }
        .rd-thumb img { width: 100%; height: 100%; object-fit: cover; display: block; }
        .rd-thumb:hover { opacity: 1; }
        .rd-thumb.active { border-color: #1f6f9f; opacity: 1; }

        /* Services */
        .rd-services { list-style: none; padding: 0; margin: 0; display: grid; grid-template-columns: 1fr 1fr; gap: 14px 24px; }
        .rd-services li { position: relative; padding-left: 30px; font-size: 15px; line-height: 1.5; color: #444; }
        .rd-services li::before { content: "\2713"; position: absolute; left: 0; top: 1px; width: 20px; height: 20px; border-radius: 50%; background: #e6f1f8; color: #1f6f9f; font-size: 12px; font-weight: 700; display: flex; align-items: center; justify-content: center; }
        .rd-muted { color: #888; }

        /* Side card */
        .rd-side { position: sticky; top: 100px; }
        .rd-card { background: #fff; border: 1px solid #eee; border-radius: 16px; padding: 28px; box-shadow: 0 12px 40px rgba(0,0,0,.07); }
        .rd-price { font-size: 36px; font-weight: 700; color: #1f6f9f; line-height: 1; }
        .rd-price .rd-currency { font-size: 24px; margin-right: 2px; }
        .rd-price small { font-size: 14px; color: #888; font-weight: 400; }
        .rd-card-list { list-style: none; padding: 0; margin: 22px 0; border-top: 1px solid #f0f0f0; }
        .rd-card-list li { display: flex; justify-content: space-between; padding: 12px 0; border-bottom: 1px solid #f0f0f0; font-size: 14px; }
        .rd-card-list span { color: #888; }
        .rd-btn { display: block; text-align: center; padding: 14px; border-radius: 10px; font-weight: 600; font-size: 14px; letter-spacing: .5px; text-decoration: none; transition: .2s; }
        .rd-btn-primary { background: #1f6f9f; color: #fff; margin-bottom: 10px; }
        .rd-btn-primary:hover { background: #17577d; color: #fff; }
        .rd-btn-ghost { border: 1px solid #ddd; color: #333; }
        .rd-btn-ghost:hover { border-color: #1f6f9f; color: #1f6f9f; }
        .rd-note { font-size: 12px; color: #999; text-align: center; margin: 16px 0 0; }
        .rd-card-disabled .rd-price { color: #9aa3a9; }
.rd-btn-disabled {
    width: 100%;
    border: 0;
    background: #e3e6e8;
    color: #8b949a;
    cursor: not-allowed;
    margin-bottom: 0;
}
.rd-btn-disabled:hover { background: #e3e6e8; color: #8b949a; }
        /* Lightbox */
        .rd-lb { position: fixed; inset: 0; z-index: 99999; background: rgba(0,0,0,.92); display: none; align-items: center; justify-content: center; }
        .rd-lb.open { display: flex; }
        .rd-lb img { max-width: 92vw; max-height: 90vh; object-fit: contain; box-shadow: 0 10px 50px rgba(0,0,0,.5); }
        .rd-lb-close { position: absolute; top: 18px; right: 24px; background: none; border: 0; color: #fff; font-size: 44px; line-height: 1; cursor: pointer; }
        .rd-lb-nav { position: absolute; top: 50%; transform: translateY(-50%); width: 50px; height: 50px; border: 0; border-radius: 50%; background: rgba(255,255,255,.15); color: #fff; font-size: 32px; cursor: pointer; transition: .2s; }
        .rd-lb-nav:hover { background: rgba(255,255,255,.35); }
        .rd-lb-prev { left: 20px; }
        .rd-lb-next { right: 20px; }
        .rd-lb-count { position: absolute; bottom: 20px; left: 50%; transform: translateX(-50%); color: #fff; font-size: 13px; background: rgba(0,0,0,.5); padding: 4px 14px; border-radius: 20px; }

        /* Responsive */
        @media (max-width: 991px) {
            .rd-grid { grid-template-columns: 1fr; }
            .rd-side { position: static; }
        }
        @media (max-width: 575px) {
            .rd-page { padding-top: 80px; }
            .rd-hero { border-radius: 12px; }
            .rd-head h1 { font-size: 26px; }
            .rd-head h1 small { font-size: 14px; }
            .rd-facts { grid-template-columns: 1fr; }
            .rd-stage { height: 280px; }
            .rd-services { grid-template-columns: 1fr; }
            .rd-thumb { flex-basis: 84px; height: 60px; }
        }
    </style>

    <script>
        (function () {
            var images = @json($images);
            var heroSrc = @json($thumbUrl);

            /* ---------- Lightbox ---------- */
            var lb = document.getElementById('rdLb');
            var lbImg = document.getElementById('rdLbImg');
            var lbCount = document.getElementById('rdLbCount');
            var lbList = [];
            var lbIdx = 0;

            function lbShow(i) {
                lbIdx = (i + lbList.length) % lbList.length;
                lbImg.src = lbList[lbIdx];
                lbCount.textContent = lbList.length > 1 ? (lbIdx + 1) + ' / ' + lbList.length : '';
            }
            function lbOpen(list, i) {
                lbList = list;
                lbShow(i);
                lb.classList.add('open');
                document.body.style.overflow = 'hidden';
                var multi = list.length > 1;
                document.getElementById('rdLbPrev').style.display = multi ? '' : 'none';
                document.getElementById('rdLbNext').style.display = multi ? '' : 'none';
            }
            function lbClose() {
                lb.classList.remove('open');
                document.body.style.overflow = '';
            }

            document.getElementById('rdLbClose').addEventListener('click', lbClose);
            document.getElementById('rdLbPrev').addEventListener('click', function (e) { e.stopPropagation(); lbShow(lbIdx - 1); });
            document.getElementById('rdLbNext').addEventListener('click', function (e) { e.stopPropagation(); lbShow(lbIdx + 1); });
            lb.addEventListener('click', function (e) { if (e.target === lb) lbClose(); });

            document.addEventListener('keydown', function (e) {
                if (!lb.classList.contains('open')) return;
                if (e.key === 'Escape') lbClose();
                if (e.key === 'ArrowLeft') lbShow(lbIdx - 1);
                if (e.key === 'ArrowRight') lbShow(lbIdx + 1);
            });

            /* Hero click -> open thumbnail */
            var hero = document.querySelector('.rd-zoom');
            if (hero && heroSrc) {
                hero.addEventListener('click', function () { lbOpen([heroSrc], 0); });
            }

            /* ---------- Gallery ---------- */
            if (!images.length) return;

            var main = document.getElementById('rdMain');
            var bg = document.getElementById('rdBg');
            var count = document.getElementById('rdCount');
            var thumbs = document.querySelectorAll('.rd-thumb');
            var current = 0;

            function show(i) {
                current = (i + images.length) % images.length;
                main.src = images[current];
                bg.style.backgroundImage = 'url("' + images[current] + '")';
                count.textContent = (current + 1) + ' / ' + images.length;
                thumbs.forEach(function (t, idx) {
                    t.classList.toggle('active', idx === current);
                });
                if (thumbs[current]) {
                    thumbs[current].scrollIntoView({ block: 'nearest', inline: 'center', behavior: 'smooth' });
                }
            }

            show(0);

            var prev = document.getElementById('rdPrev');
            var next = document.getElementById('rdNext');
            if (prev) prev.addEventListener('click', function (e) { e.stopPropagation(); show(current - 1); });
            if (next) next.addEventListener('click', function (e) { e.stopPropagation(); show(current + 1); });
            thumbs.forEach(function (t) {
                t.addEventListener('click', function () { show(parseInt(t.dataset.index, 10)); });
            });

            /* Gallery main image click -> open lightbox */
            main.addEventListener('click', function () { lbOpen(images, current); });

            /* Page keyboard nav (only when lightbox is closed) */
            document.addEventListener('keydown', function (e) {
                if (lb.classList.contains('open')) return;
                if (e.key === 'ArrowLeft') show(current - 1);
                if (e.key === 'ArrowRight') show(current + 1);
            });
        })();
    </script>
@endsection
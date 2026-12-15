@extends('pages.frontend.layout.App')

@section('content')
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Marcellus&family=Mulish:wght@400;600&display=swap" rel="stylesheet">

<style>
    .gx {
        --gx-night: #14202a;
        --gx-slate: #24384a;
        --gx-glacier: #a9c1cf;
        --gx-mist: #eef2f4;
        --gx-brass: #b8924f;
        font-family: 'Mulish', system-ui, sans-serif;
        background: var(--gx-mist);
        color: var(--gx-night);
    }
    .gx *, .gx *::before, .gx *::after { box-sizing: border-box; }
    .gx button { font: inherit; }

    /* ---------- Hero ---------- */
    .gx-hero {
        position: relative;
        background: var(--gx-night);
        color: #fff;
        padding: 120px 0 56px;
        overflow: hidden;
    }
    .gx-hero__bg {
        position: absolute; inset: 0;
        background-size: cover; background-position: center;
        opacity: .22; filter: blur(2px); transform: scale(1.05);
    }
    .gx-hero__inner {
        position: relative; z-index: 1;
        max-width: 1240px; margin: 0 auto; padding: 0 24px 56px;
        display: flex; justify-content: space-between; align-items: flex-end; gap: 32px; flex-wrap: wrap;
    }
    .gx-hero h1 {
        font-family: 'Marcellus', serif; font-weight: 400;
        font-size: clamp(2.8rem, 8vw, 6.5rem);
        line-height: .98; letter-spacing: -.01em;
        margin: 0; color: #fff;
    }
    .gx-hero p { max-width: 34ch; margin: 0; font-size: 1.05rem; line-height: 1.6; color: var(--gx-glacier); }
    .gx-hero__count { display: block; margin-top: 14px; font-size: .9rem; color: #fff; opacity: .8; }

    /* ---------- Marquee (continuous running images) ---------- */
    .gx-marq {
        position: relative; z-index: 1; overflow: hidden;
        margin-top: 14px;
        -webkit-mask-image: linear-gradient(to right, transparent, #000 7%, #000 93%, transparent);
                mask-image: linear-gradient(to right, transparent, #000 7%, #000 93%, transparent);
    }
    .gx-track { display: flex; width: max-content; will-change: transform; animation: gxRun var(--dur, 60s) linear infinite; }
    .gx-marq--rev .gx-track { animation-direction: reverse; }
    .gx-marq:hover .gx-track, .gx-marq:focus-within .gx-track { animation-play-state: paused; }
    @keyframes gxRun { to { transform: translateX(calc(var(--shift, 1000px) * -1)); } }

    .gx-set { display: flex; gap: 14px; padding-right: 14px; flex-shrink: 0; }
    .gx-chip {
        flex: 0 0 auto; width: 300px; height: 210px;
        padding: 0; border: 0; overflow: hidden; cursor: pointer;
        border-radius: 3px; background: var(--gx-slate);
    }
    .gx-chip img { width: 100%; height: 100%; object-fit: cover; display: block; transition: transform .6s cubic-bezier(.2,.7,.2,1), filter .4s; filter: saturate(.9); }
    .gx-chip:hover img, .gx-chip:focus-visible img { transform: scale(1.08); filter: saturate(1.1); }
    .gx-chip:focus-visible { outline: 3px solid var(--gx-brass); outline-offset: -3px; }
    .gx-marq + .gx-marq .gx-chip { width: 240px; height: 170px; }
    @media (max-width: 575px) {
        .gx-chip { width: 220px; height: 154px; }
        .gx-marq + .gx-marq .gx-chip { width: 180px; height: 126px; }
        .gx-hero { padding-top: 96px; }
    }

    /* ---------- Mosaic grid ---------- */
    .gx-wrap { max-width: 1240px; margin: 0 auto; padding: 80px 24px 104px; }
    .gx-head { display: flex; justify-content: space-between; align-items: flex-end; gap: 20px; flex-wrap: wrap; margin-bottom: 36px; }
    .gx-head h2 { font-family: 'Marcellus', serif; font-weight: 400; font-size: clamp(1.9rem, 4vw, 3rem); line-height: 1.1; margin: 0; color: var(--gx-night); }
    .gx-head p { margin: 0; max-width: 36ch; color: var(--gx-slate); line-height: 1.6; }
    .gx-head::after { content: ""; order: 3; flex-basis: 100%; height: 2px; background: linear-gradient(to right, var(--gx-brass) 72px, rgba(20,32,42,.12) 72px); }

    .gx-grid {
        display: grid; gap: 14px;
        grid-template-columns: repeat(4, 1fr);
        grid-auto-rows: 220px;
        grid-auto-flow: dense;
    }
    .gx-item:nth-child(10n+1) { grid-column: span 2; grid-row: span 2; }
    .gx-item:nth-child(10n+4) { grid-row: span 2; }
    .gx-item:nth-child(10n+6) { grid-column: span 2; }
    .gx-item:nth-child(10n+9) { grid-row: span 2; }
    @media (max-width: 991px) { .gx-grid { grid-template-columns: repeat(3, 1fr); grid-auto-rows: 200px; } }
    @media (max-width: 575px) {
        .gx-grid { grid-template-columns: repeat(2, 1fr); grid-auto-rows: 150px; gap: 8px; }
        .gx-wrap { padding: 56px 14px 72px; }
    }

    .gx-item {
        position: relative; display: block; width: 100%; height: 100%;
        padding: 0; border: 0; overflow: hidden; cursor: zoom-in;
        background: var(--gx-slate); border-radius: 3px;
    }
    .gx-item img { display: block; width: 100%; height: 100%; object-fit: cover; transition: transform .7s cubic-bezier(.2,.7,.2,1); }
    .gx-item::after {
        content: ""; position: absolute; inset: 0;
        background: linear-gradient(to top, rgba(20,32,42,.82), rgba(20,32,42,0) 55%);
        opacity: 0; transition: opacity .4s;
    }
    .gx-item:hover img, .gx-item:focus-visible img { transform: scale(1.06); }
    .gx-item:hover::after, .gx-item:focus-visible::after { opacity: 1; }
    .gx-item__cap {
        position: absolute; left: 0; right: 0; bottom: 0; z-index: 1;
        padding: 18px 20px; text-align: left;
        font-family: 'Marcellus', serif; font-size: 1.15rem; color: #fff;
        opacity: 0; transform: translateY(8px); transition: opacity .35s, transform .35s;
    }
    .gx-item:hover .gx-item__cap, .gx-item:focus-visible .gx-item__cap { opacity: 1; transform: none; }
    .gx-item:focus-visible { outline: 3px solid var(--gx-brass); outline-offset: 3px; }
    @media (hover: none) {
        .gx-item::after { opacity: 1; }
        .gx-item__cap { opacity: 1; transform: none; font-size: 1rem; padding: 12px 14px; }
    }

    .gx-empty { text-align: center; padding: 80px 0; color: var(--gx-slate); }
    .gx-empty h2 { font-family: 'Marcellus', serif; font-weight: 400; }

    /* ---------- Lightbox ---------- */
    .gx-lb {
        position: fixed; inset: 0; z-index: 99999;
        display: none; align-items: center; justify-content: center;
        background: rgba(10, 17, 23, .96); padding: 56px 72px;
    }
    .gx-lb.is-open { display: flex; animation: gxFade .25s ease; }
    @keyframes gxFade { from { opacity: 0; } to { opacity: 1; } }
    .gx-lb figure { margin: 0; text-align: center; max-width: 100%; }
    .gx-lb img { max-width: 100%; max-height: calc(100vh - 160px); object-fit: contain; display: block; margin: 0 auto; }
    .gx-lb figcaption { margin-top: 16px; color: #fff; font-family: 'Marcellus', serif; font-size: 1.2rem; }
    .gx-lb__count { display: block; margin-top: 4px; font: 400 .85rem 'Mulish', sans-serif; color: var(--gx-glacier); }
    .gx-lb button {
        position: absolute; background: none; border: 0; color: #fff;
        font-size: 2.2rem; line-height: 1; cursor: pointer; padding: 12px 16px;
        opacity: .75; transition: opacity .2s, color .2s;
    }
    .gx-lb button:hover, .gx-lb button:focus-visible { opacity: 1; color: var(--gx-brass); outline: none; }
    .gx-lb__close { top: 12px; right: 14px; }
    .gx-lb__prev { left: 8px; top: 50%; transform: translateY(-50%); }
    .gx-lb__next { right: 8px; top: 50%; transform: translateY(-50%); }
    @media (max-width: 575px) { .gx-lb { padding: 56px 12px; } }

    @media (prefers-reduced-motion: reduce) {
        .gx-track { animation: none; }
        .gx-marq { overflow-x: auto; -webkit-mask-image: none; mask-image: none; }
        .gx-item img, .gx-item__cap, .gx-chip img { transition: none; }
        .gx-lb.is-open { animation: none; }
    }
</style>

@php
    $imgs  = $galleryImages->values();
    $total = $imgs->count();
    $half  = intdiv($total, 2);
    // Row 2 starts from the middle so both rows never show the same photo side by side
    $order2 = $total ? array_merge(range($half, $total - 1), $half ? range(0, $half - 1) : []) : [];
@endphp

<main class="gx">
    <!-- Hero + running images -->
    <section class="gx-hero">
        @if ($total)
            <div class="gx-hero__bg" style="background-image:url('{{ asset('storage/' . $imgs->first()->image) }}')"></div>
        @endif
        <div class="gx-hero__inner">
            <h1>Resort<br>Gallery</h1>
            <div>
                <p>Mountain mornings, quiet rooms and long evenings. Take a look around before you arrive.</p>
                <span class="gx-hero__count">{{ $total }} photos</span>
            </div>
        </div>

        @if ($total)
            {{-- Row 1: moves left --}}
            <div class="gx-marq" data-speed="55">
                <div class="gx-track">
                    <div class="gx-set">
                        @foreach ($imgs as $i => $image)
                            <button type="button" class="gx-chip" data-i="{{ $i }}" aria-label="Open photo: {{ $image->title ?? 'Resort photo' }}">
                                <img src="{{ asset('storage/' . $image->image) }}" alt="{{ $image->title ?? 'Resort photo' }}" loading="lazy">
                            </button>
                        @endforeach
                    </div>
                </div>
            </div>

            {{-- Row 2: moves right --}}
            <div class="gx-marq gx-marq--rev" data-speed="40">
                <div class="gx-track">
                    <div class="gx-set">
                        @foreach ($order2 as $i)
                            <button type="button" class="gx-chip" data-i="{{ $i }}" aria-label="Open photo: {{ $imgs[$i]->title ?? 'Resort photo' }}">
                                <img src="{{ asset('storage/' . $imgs[$i]->image) }}" alt="{{ $imgs[$i]->title ?? 'Resort photo' }}" loading="lazy">
                            </button>
                        @endforeach
                    </div>
                </div>
            </div>
        @endif
    </section>

    <!-- Mosaic grid -->
    <section class="gx-wrap">
        @if ($total === 0)
            <div class="gx-empty">
                <h2>No photos yet</h2>
                <p>Gallery images will appear here once they are uploaded.</p>
            </div>
        @else
            <div class="gx-head">
                <h2>Every corner, up close</h2>
                <p>Tap any photo to view it full size.</p>
            </div>
            <div class="gx-grid" id="gxGrid">
                @foreach ($imgs as $image)
                    <button type="button" class="gx-item"
                        data-src="{{ asset('storage/' . $image->image) }}"
                        data-title="{{ $image->title ?? 'Resort photo' }}"
                        aria-label="Open photo: {{ $image->title ?? 'Resort photo' }}">
                        <img src="{{ asset('storage/' . $image->image) }}" alt="{{ $image->title ?? 'Resort photo' }}" loading="lazy">
                        @if (!empty($image->title))
                            <span class="gx-item__cap">{{ $image->title }}</span>
                        @endif
                    </button>
                @endforeach
            </div>
        @endif
    </section>

    <!-- Lightbox -->
    <div class="gx-lb" id="gxLb" role="dialog" aria-modal="true" aria-label="Photo viewer">
        <button type="button" class="gx-lb__close" aria-label="Close">&times;</button>
        <button type="button" class="gx-lb__prev" aria-label="Previous photo">&#8249;</button>
        <figure>
            <img src="" alt="" id="gxLbImg">
            <figcaption><span id="gxLbTitle"></span><span class="gx-lb__count" id="gxLbCount"></span></figcaption>
        </figure>
        <button type="button" class="gx-lb__next" aria-label="Next photo">&#8250;</button>
    </div>
</main>

<script>
    (function () {
        var items = Array.prototype.slice.call(document.querySelectorAll('.gx-item'));
        if (!items.length) return;

        /* ---------- Marquee: seamless infinite loop ---------- */
        function buildMarquee(marq) {
            var track = marq.querySelector('.gx-track');
            var firstSet = track.querySelector('.gx-set');
            // remove old clones (on resize)
            track.querySelectorAll('.gx-set[data-clone]').forEach(function (n) { n.remove(); });

            var setW = firstSet.getBoundingClientRect().width;
            if (!setW) return;
            var copies = Math.ceil(marq.clientWidth / setW) + 1; // enough sets to always fill the screen
            for (var c = 0; c < copies; c++) {
                var clone = firstSet.cloneNode(true);
                clone.setAttribute('data-clone', '1');
                clone.setAttribute('aria-hidden', 'true');
                clone.querySelectorAll('button').forEach(function (b) { b.tabIndex = -1; });
                track.appendChild(clone);
            }
            var speed = parseFloat(marq.dataset.speed) || 50; // px per second
            track.style.setProperty('--shift', setW + 'px');
            track.style.setProperty('--dur', (setW / speed) + 's');
        }
        var marqs = Array.prototype.slice.call(document.querySelectorAll('.gx-marq'));
        function buildAll() { marqs.forEach(buildMarquee); }
        buildAll();
        window.addEventListener('load', buildAll);
        var t;
        window.addEventListener('resize', function () { clearTimeout(t); t = setTimeout(buildAll, 200); });

        /* ---------- Lightbox ---------- */
        var lb = document.getElementById('gxLb');
        var img = document.getElementById('gxLbImg');
        var title = document.getElementById('gxLbTitle');
        var count = document.getElementById('gxLbCount');
        var current = 0, lastFocus = null, startX = 0;

        function show(i) {
            current = (i + items.length) % items.length;
            var el = items[current];
            img.src = el.dataset.src;
            img.alt = el.dataset.title;
            title.textContent = el.dataset.title;
            count.textContent = (current + 1) + ' / ' + items.length;
        }
        function open(i) {
            lastFocus = document.activeElement;
            show(i);
            lb.classList.add('is-open');
            document.body.style.overflow = 'hidden';
            lb.querySelector('.gx-lb__close').focus();
        }
        function close() {
            lb.classList.remove('is-open');
            document.body.style.overflow = '';
            if (lastFocus) lastFocus.focus();
        }

        items.forEach(function (el, i) { el.addEventListener('click', function () { open(i); }); });
        // Clicking a running image (incl. clones) opens the same photo in the lightbox
        marqs.forEach(function (m) {
            m.addEventListener('click', function (e) {
                var chip = e.target.closest('.gx-chip');
                if (chip) open(parseInt(chip.dataset.i, 10));
            });
        });

        lb.querySelector('.gx-lb__close').addEventListener('click', close);
        lb.querySelector('.gx-lb__prev').addEventListener('click', function () { show(current - 1); });
        lb.querySelector('.gx-lb__next').addEventListener('click', function () { show(current + 1); });
        lb.addEventListener('click', function (e) { if (e.target === lb) close(); });

        document.addEventListener('keydown', function (e) {
            if (!lb.classList.contains('is-open')) return;
            if (e.key === 'Escape') close();
            if (e.key === 'ArrowLeft') show(current - 1);
            if (e.key === 'ArrowRight') show(current + 1);
        });

        lb.addEventListener('touchstart', function (e) { startX = e.changedTouches[0].clientX; }, { passive: true });
        lb.addEventListener('touchend', function (e) {
            var dx = e.changedTouches[0].clientX - startX;
            if (Math.abs(dx) > 50) show(current + (dx < 0 ? 1 : -1));
        }, { passive: true });
    })();
</script>
@endsection
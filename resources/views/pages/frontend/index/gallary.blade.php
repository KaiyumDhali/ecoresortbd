@extends('pages.frontend.layout.App')
@section('Resort', 'Gallery – ' . ($company->company_name ?? 'Beach Valley Eco Resort'))
@section('navclass', 'solid')
@section('content')
<section class="phero"><div class="wrap"><h1>Gallery</h1><div class="crumbs"><a href="{{ url('/') }}">Home</a> / Gallery</div></div></section>
<section class="sec">
    <div class="wrap">
        @if($galleryImages->isEmpty())
            <div class="empty">Photos coming soon.</div>
        @else
            <div class="mason">
                @foreach($galleryImages as $g)
                    <button type="button" data-lb="g" data-src="{{ fe_img($g->image) }}" aria-label="Open photo {{ $loop->iteration }}"><img src="{{ fe_img($g->image) }}" alt="Resort photo {{ $loop->iteration }}" loading="lazy" decoding="async"></button>
                @endforeach
            </div>
        @endif
    </div>
</section>
@endsection

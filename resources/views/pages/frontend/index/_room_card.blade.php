<article class="card rv">
    <a class="ph" href="{{ route('roomdetails.index', $room->id) }}">
        <img src="{{ fe_img($room->thumbnail_image) }}" alt="{{ $room->types->type_name ?? 'Room' }} {{ $room->room_number }}" loading="lazy" decoding="async" width="600" height="450">
        <span class="tag">{{ $room->types->type_name ?? 'Room' }}</span>
    </a>
    <div class="bd">
        <h3>Room {{ $room->room_number }}</h3>
        <div class="meta"><span>👥 Up to {{ $room->capacity }} guests</span><span>🌊 Sea view</span></div>
        <div class="ft">
            <div class="price">৳{{ number_format((float) $room->price_per_night) }} <small>/ night</small></div>
            <a class="link" href="{{ route('roomdetails.index', $room->id) }}">Details →</a>
        </div>
    </div>
</article>

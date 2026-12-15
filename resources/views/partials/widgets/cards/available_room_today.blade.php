
<a href="{{ route('room.index') }}"
   class="card mb-4"
   style="
        width: 100%;
        max-width: 400px; /* optional max-width for large screens */
        height: auto; /* auto height for mobile */
        min-height: 120px; /* optional max-width for large screens */
        background-color: #ffffff;
        border-radius: 12px;
               border: 1px solid #d1fae5; /* soft green border */
   box-shadow: 0 4px 12px rgba(34,197,94,0.15); /* soft green shadow */
        transition: transform 0.2s, box-shadow 0.2s;
   ">

    <div class="card-body d-flex flex-column flex-md-row align-items-center justify-content-center justify-content-md-start p-3">

        <!-- Icon -->
        <div class="mb-2 mb-md-0 text-center text-md-start">
            <i class="fa-solid fa-bed text-success" style="font-size: 40px;"></i>
        </div>

        <!-- Text -->
        <div class="text-center text-md-start ms-md-3">
            <div class="fw-semibold fs-6 text-muted text-center">Free Rooms Today</div>
            <div class="text-black fw-bold fs-4 mt-1">
                {{ $todayAvailableRoomCount }}
            </div>
        </div>

    </div>
</a>

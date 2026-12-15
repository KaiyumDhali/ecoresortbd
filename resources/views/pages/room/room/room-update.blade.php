<x-default-layout>
    <div class="app-main flex-column flex-row-fluid" id="kt_app_main">
        <div class="d-flex flex-column flex-column-fluid">

            <!--begin::Toolbar-->
            <div id="kt_app_toolbar" class="app-toolbar py-3 py-lg-6">
                <div id="kt_app_toolbar_container" class="app-container d-flex flex-stack">
                    <div class="page-title d-flex flex-column justify-content-center flex-wrap me-3">
                        <h1 class="page-heading d-flex text-dark fw-bold fs-3 flex-column justify-content-center my-0">
                            Update Room</h1>
                        <ul class="breadcrumb breadcrumb-separatorless fw-semibold fs-7 my-0 pt-1">
                            <li class="breadcrumb-item text-muted">
                                <a href="{{ route('room.index') }}" class="text-muted text-hover-primary">Rooms</a>
                            </li>
                            <li class="breadcrumb-item"><span class="bullet bg-gray-400 w-5px h-2px"></span></li>
                            <li class="breadcrumb-item text-muted">Room {{ $room->room_number }}</li>
                        </ul>
                    </div>
                </div>
            </div>
            <!--end::Toolbar-->

            <!--begin::Content-->
            <div id="kt_app_content" class="app-content flex-column-fluid">
                <div id="kt_app_content_container" class="app-container">

                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form id="kt_ecommerce_add_category_form" class="form" method="POST"
                        action="{{ route('room.update', $room->id) }}" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <input type="hidden" name="floor" value="{{ $room->floor ?? 1 }}">

                        <!--begin::Room information-->
                        <div class="card card-flush mb-7">
                            <div class="card-header">
                                <div class="card-title">
                                    <h2>Room Information</h2>
                                </div>
                            </div>
                            <div class="card-body pt-0">
                                <div class="row g-7">

                                    <div class="col-12 col-md-6">
                                        <label class="required form-label">Room Type</label>
                                        <select class="form-select form-select-sm" data-control="select2"
                                            name="roomtype_id">
                                            <option value="">Select Room Type</option>
                                            @foreach ($allRoomType as $key => $value)
                                                <option value="{{ $key }}"
                                                    {{ old('roomtype_id', $room->roomtype_id) == $key ? 'selected' : '' }}>
                                                    {{ $value }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="col-12 col-md-6">
                                        <label class="form-label">Room Number</label>
                                        <input type="text" name="room_number" class="form-control form-control-sm"
                                            placeholder="Room Number"
                                            value="{{ old('room_number', $room->room_number) }}">
                                    </div>

                                    <div class="col-12 col-md-4">
                                        <label class="required form-label">Capacity</label>
                                        <input type="text" name="capacity" class="form-control form-control-sm"
                                            placeholder="Capacity" value="{{ old('capacity', $room->capacity) }}"
                                            required>
                                    </div>

                                    <div class="col-12 col-md-4">
                                        <label class="form-label">Price per night</label>
                                        <div class="input-group input-group-sm">
                                            <span class="input-group-text">৳</span>
                                            <input type="text" name="price_per_night" class="form-control"
                                                placeholder="Price"
                                                value="{{ old('price_per_night', $room->price_per_night) }}">
                                        </div>
                                    </div>

                                    <div class="col-12 col-md-4">
                                        <label class="required form-label">Status</label>
                                        <select class="form-select form-select-sm" data-control="select2"
                                            name="status">
                                            <option value="">--Select Status--</option>
                                            <option value="1"
                                                {{ old('status', $room->status) == 1 ? 'selected' : '' }}>Active
                                            </option>
                                            <option value="0"
                                                {{ old('status', $room->status) == 0 ? 'selected' : '' }}>Disable
                                            </option>
                                        </select>
                                    </div>

                                    <div class="col-12">
                                        <label class="form-label">Description</label>
                                        <textarea name="description" rows="6" class="form-control form-control-sm"
                                            placeholder="Write one point per line (press Enter for a new line)">{{ old('description', $room->description) }}</textarea>
                                        <div class="text-muted fs-8 mt-2">Press Enter to write each point on a new
                                            line.</div>
                                    </div>

                                </div>
                            </div>
                        </div>
                        <!--end::Room information-->

                        <!--begin::Room images-->
                        <div class="card card-flush mb-7">
                            <div class="card-header">
                                <div class="card-title">
                                    <h2>Room Images</h2>
                                </div>
                            </div>
                            <div class="card-body pt-0">

                                @if (isset($room) && $room->roomimage && $room->roomimage->count())
                                    {{-- Thumbnail --}}
                                <label class="form-label">Thumbnail Image</label>
                                @if ($room->thumbnail_image)
                                    <div class="mb-4">
                                        <div class="border rounded overflow-hidden" style="width:140px;height:100px;">
                                            <img id="currentThumb"
                                                src="{{ asset(Storage::url($room->thumbnail_image)) }}"
                                                alt="Thumbnail" class="w-100 h-100" style="object-fit:cover;">
                                        </div>
                                    </div>
                                @else
                                    <div class="text-muted fs-8 mb-2">No thumbnail uploaded yet.</div>
                                @endif

                                <input type="file" class="form-control form-control-sm mb-2" id="thumbnail_image"
                                    name="thumbnail_image" accept="image/png, image/jpeg, image/jpg" />
                                <div id="thumbPreview" class="mb-7"></div>
                                
                                
                                <label class="form-label">Current images</label>
                                    <div class="d-flex flex-wrap gap-4 mb-7">
                                        @foreach ($room->roomimage as $image)
                                            <div class="position-relative border rounded overflow-hidden"
                                                style="width:140px;height:100px;">
                                                <img src="{{ asset(Storage::url($image->image_path)) }}" alt="Room image"
                                                    class="w-100 h-100" style="object-fit:cover;">
                                                <a class="btn btn-icon btn-sm btn-danger position-absolute top-0 end-0 m-1"
                                                    style="width:26px;height:26px;"
                                                    onclick="return confirm('Are you sure you want to delete ?')"
                                                    href="{{ route('room_image_destroy', $image->id) }}"
                                                    title="Delete image">
                                                    <i class="fa fa-trash fs-8"></i>
                                                </a>
                                            </div>
                                        @endforeach
                                    </div>
                                @endif

                                <label class="form-label">Add new images</label>
                                <input type="file" class="form-control form-control-sm" id="image"
                                    name="image[]" multiple accept="image/png, image/jpeg, image/jpg" />
                                <div id="newPreview" class="d-flex flex-wrap gap-4 mt-4"></div>
                            </div>
                        </div>
                        <!--end::Room images-->

                        <div class="d-flex justify-content-end my-5">
                            <a href="{{ route('room.index') }}" id="kt_ecommerce_add_product_cancel"
                                class="btn btn-sm btn-light me-3">Cancel</a>
                            <button type="submit" id="kt_ecommerce_add_category_submit"
                                class="btn btn-sm btn-success">
                                <span class="indicator-label">Save</span>
                                <span class="indicator-progress">Please wait...
                                    <span class="spinner-border spinner-border-sm align-middle ms-2"></span></span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
            <!--end::Content-->
        </div>
    </div>

    <script>
        // Preview newly selected images before saving
        document.getElementById('image').addEventListener('change', function () {
            var box = document.getElementById('newPreview');
            box.innerHTML = '';
            Array.prototype.forEach.call(this.files, function (file) {
                var img = document.createElement('img');
                img.src = URL.createObjectURL(file);
                img.className = 'border rounded';
                img.style.cssText = 'width:140px;height:100px;object-fit:cover;';
                box.appendChild(img);
            });
        });

        document.getElementById('thumbnail_image').addEventListener('change', function () {
    var box = document.getElementById('thumbPreview');
    box.innerHTML = '';
    if (this.files.length) {
        var img = document.createElement('img');
        img.src = URL.createObjectURL(this.files[0]);
        img.className = 'border rounded';
        img.style.cssText = 'width:140px;height:100px;object-fit:cover;';
        box.appendChild(img);
    }
});
    </script>
</x-default-layout>
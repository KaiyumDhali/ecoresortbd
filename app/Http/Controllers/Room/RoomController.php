<?php

namespace App\Http\Controllers\Room;

use App\Http\Controllers\Controller;
use App\Models\Room;
use App\Models\RoomDetail;
use App\Models\RoomType;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use validator;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Storage;

class RoomController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $rooms = Room::all();
        $allRoomType = RoomType::pluck('type_name', 'id')->all();
        return view('pages.room.room.index', compact('rooms', 'allRoomType'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // Return a view for creating a new room
        $allRoomType = RoomType::pluck('type_name', 'id')->all();
        return view('pages.room.room.room-add', compact('allRoomType'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'room_number' => [
                'required',
                'string',
                'max:255',
                Rule::unique('rooms')->ignore($request->id),
            ],
            'thumbnail_image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048', // Validate thumbnail
            'image.*' => 'nullable|image|mimes:jpeg,png,jpg|max:2048' // Validate gallery images
        ]);
    
        $input = $request->all();
    
        // Handle thumbnail image
        if ($request->hasFile('thumbnail_image')) {
            $thumbnail = $request->file('thumbnail_image');
            $thumbnailName = now()->format('d-m-Y-H-i-s') . '-' . \Illuminate\Support\Str::random(8) . '.' . $thumbnail->extension();
            $thumbnailPath = $thumbnail->storeAs('public/images/room', $thumbnailName);
    
            // Save the path to the database
            $input['thumbnail_image'] = str_replace('public/', '', $thumbnailPath); 
        }
    
        // Create Room
        $room = Room::create($input);
    
        // Handle multiple gallery images
        if ($request->hasFile('image')) {
            foreach ($request->file('image') as $image) {
                $name = now()->format('d-m-Y-H-i-s') . '-' . \Illuminate\Support\Str::random(8) . '.' . $image->extension();
                $imagePath = $image->storeAs('public/images/room', $name);
    
                RoomDetail::create([
                    'room_id' => $room->id,
                    'image_path' => str_replace('public/', '', $imagePath),
                ]);
            }
        }
    
        return redirect()->route('room.index')->with([
            'message' => 'Room created successfully!',
            'alert-type' => 'success'
        ]);
    }
    

    /**
     * Display the specified resource.
     */
    public function show(Room $room)
    {
        return view('pages.room.room.room-show', compact('room'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        // dd($id);

        $allRoomType = RoomType::pluck('type_name', 'id')->all();

        $room = Room::with('roomimage')->find($id);

        // dd($allRoomType);

        return view('pages.room.room.room-update', compact('room','allRoomType'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
{
    $request->validate([
        'room_number' => ['required','string','max:255', Rule::unique('rooms','room_number')->ignore($id)],
        'thumbnail_image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        'update_image.*' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        'image.*' => 'nullable|image|mimes:jpeg,png,jpg|max:2048', // new images
    ]);

    $room = Room::findOrFail($id);

    // Update room fields except images
    $room->update($request->except(['thumbnail_image','update_image','image']));

    // Update thumbnail if uploaded
    if($request->hasFile('thumbnail_image')){
        if($room->thumbnail_image && Storage::exists('public/'.$room->thumbnail_image)){
            Storage::delete('public/'.$room->thumbnail_image);
        }
        $file = $request->file('thumbnail_image');
        $path = $file->storeAs('public/images/room', now()->format('d-m-Y-H-i-s').'-'.\Illuminate\Support\Str::random(8).'.'.$file->extension());
        $room->thumbnail_image = str_replace('public/', '', $path);
        $room->save();
    }

    // Update existing gallery images
    if($request->hasFile('update_image')){
        foreach($request->file('update_image') as $imageId => $file){
            $image = RoomDetail::find($imageId);
            if($image){
                if(Storage::exists('public/'.$image->image_path)){
                    Storage::delete('public/'.$image->image_path);
                }
                $path = $file->storeAs('public/images/room', now()->format('d-m-Y-H-i-s').'-'.\Illuminate\Support\Str::random(8).'.'.$file->extension());
                $image->image_path = str_replace('public/', '', $path);
                $image->save();
            }
        }
    }

    // Add new gallery images
    if($request->hasFile('image')){
        foreach($request->file('image') as $file){
            $path = $file->storeAs('public/images/room', now()->format('d-m-Y-H-i-s').'-'.\Illuminate\Support\Str::random(8).'.'.$file->extension());
            RoomDetail::create([
                'room_id' => $room->id,
                'image_path' => str_replace('public/', '', $path),
            ]);
        }
    }

    return redirect()->route('room.index')->with([
        'message' => 'Room updated successfully!',
        'alert-type' => 'success'
    ]);
}

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Room $room)
    {
        $room->delete();

        return back()->with([
            'message' => 'Successfully deleted!',
            'alert-type' => 'danger'
        ]);
    }


    public function imageDestroy($id)
    {
        $roomDetail = RoomDetail::find($id);

        // dd(Storage::url($galleryDetail->image_path));

        // if ($roomDetail->image_path != Null) {
            Storage::delete($roomDetail->image_path);
            $roomDetail->delete();
        // } else {
        //     //            dd('File does not exists.');
        // }
        return redirect()->route('room.index', $roomDetail->room_id)->with([
            'message' => 'File successfully deleted. !',
            'alert-type' => 'danger'
        ]);
    }



}

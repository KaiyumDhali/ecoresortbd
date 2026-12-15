<?php

namespace App\Http\Controllers\frontend;

use App\Models\cr;
use Illuminate\Http\Request;
use App\Models\FrontendModel;
use App\Models\Customer;
use App\Models\Booking;
use App\Models\CompanySetting;
use App\Models\Slider;
use App\Models\Gallery;
use App\Models\Room;
use App\Models\FrontendBookings;
use App\Http\Controllers\Controller;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;


class FrontendController extends Controller
{
    /**
     * Display a listing of the resource.
     */
     public function index()
    {
        $galleryImages = Gallery::all(); // Fetch all gallery images
        $sliders = Slider::all(); 
        $company=CompanySetting::first();
    $booking = Booking::with(['room'])->get();
    
            //  dd($booking);
    
        
        // Fetch all rooms from the database
        $rooms = FrontendModel::with('details','types')->limit(3)->get();


        return view('pages.frontend.index.index', compact('rooms','booking','sliders','galleryImages','company'));
    }
    
    
    
            public function gallary()
    {
        $galleryImages = Gallery::latest()->get();
 $company=CompanySetting::first();
        return view('pages.frontend.index.gallary', compact('galleryImages','company'));
    }
    
    
    public function roomview()
    {
        // Fetch rooms with their detailed information
        $rooms = Room::paginate(6);
       
       
        $company=CompanySetting::first();
        return view('pages.frontend.index.room', compact('rooms','company'));
    }
    public function aboutview()
    {
        $company=CompanySetting::first();
        return view('pages.frontend.index.about',compact('company'));
    }

    public function contactview()
    {
        $company=CompanySetting::first();
        $contact = CompanySetting::first();
        return view('pages.frontend.index.contact',compact('contact','company'));
    }
    public function roomdetails($id)
    {
        $room = FrontendModel::with(['details', 'room_type'])->findOrFail($id);
        $company = CompanySetting::first();
    
        // Fetch bookings where status is not 'canceled' (Booking_status != 2)
        $bookings = FrontendBookings::where('room_id', $id)
            ->where('Booking_status', '!=', 2) // Exclude canceled bookings
            ->get(['check_in_date', 'check_out_date'])
            ->map(function ($booking) {
                return [
                    'start' => $booking->check_in_date,
                    'end' => \Carbon\Carbon::parse($booking->check_out_date)->format('Y-m-d'), // Include departure day
                ];
            });
    
        // Pass room details and availability to the view
        return view('pages.frontend.index.roomdetails', compact('room', 'bookings', 'company'));
    }
    
    
    

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(cr $cr)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(cr $cr)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, cr $cr)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(cr $cr)
    {
        //
    }
    public function search(Request $request)
    {
        $company = CompanySetting::first();
        $validatedData = $request->validate([
            'check_in_date' => ['required', 'date'],
            'check_out_date' => ['required', 'date'],
            'capacity' => ['nullable', 'integer'], // Optional capacity filter
        ]);
    
        $roomsQuery = FrontendModel::with('details')
            ->where('status', 1)
            ->where(function ($query) use ($validatedData) {
                $query->whereDoesntHave('booking', function (Builder $q) use ($validatedData) {
                    $q->where('booking_status', '!=', 2) // Ignore rooms with booking_status = 2
                      ->where(function ($q) use ($validatedData) {
                          $q->where('check_in_date', '<=', $validatedData['check_out_date'])
                            ->where('check_out_date', '>=', $validatedData['check_in_date']);
                      });
                });
            });
    
        // Apply capacity filter if provided
        if (!empty($validatedData['capacity'])) {
            $roomsQuery->where('capacity', '>=', $validatedData['capacity']);
        }
    
        // Paginate the results
        $rooms = $roomsQuery->paginate(6);
    
        // Passing data to the view
        $searched = true;
        $fields = $validatedData;
    
        return view('pages.frontend.index.room', compact('rooms', 'searched', 'fields', 'company'));
    }
    
    
    
    
}

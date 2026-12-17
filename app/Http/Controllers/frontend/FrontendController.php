<?php

namespace App\Http\Controllers\frontend;

use App\Http\Controllers\Controller;
use App\Models\CompanySetting;
use App\Models\FrontendBookings;
use App\Models\FrontendModel;
use App\Models\Gallery;
use App\Models\Slider;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class FrontendController extends Controller
{
    private function ttl(): int
    {
        return config('resort.cache_ttl', 600);
    }

    /** Company settings are shown on every page, so keep them cached. */
    private function company(): ?CompanySetting
    {
        return Cache::remember('fe.company', $this->ttl(), fn () => CompanySetting::first());
    }

    private function activeRooms()
    {
        return Cache::remember('fe.rooms', $this->ttl(), fn () => FrontendModel::with('types:id,type_name')
            ->where('status', 1)
            ->orderBy('price_per_night')
            ->get(['id', 'roomtype_id', 'room_number', 'capacity', 'price_per_night', 'description', 'thumbnail_image']));
    }

    public function index()
    {
        return view('pages.frontend.index.index', [
            'company'  => $this->company(),
            'sliders'  => Cache::remember('fe.sliders', $this->ttl(), fn () => Slider::latest('id')->get(['id', 'slider_image'])),
            'rooms'    => $this->activeRooms()->take(6),
            'galleryImages' => Cache::remember('fe.gallery.home', $this->ttl(), fn () => Gallery::latest('id')->limit(8)->get(['id', 'image'])),
        ]);
    }

    public function gallary()
    {
        return view('pages.frontend.index.gallary', [
            'company' => $this->company(),
            'galleryImages' => Cache::remember('fe.gallery.all', $this->ttl(), fn () => Gallery::latest('id')->get(['id', 'image'])),
        ]);
    }

    public function roomview()
    {
        return view('pages.frontend.index.room', [
            'company' => $this->company(),
            'rooms' => $this->activeRooms(),
            'searched' => false,
            'fields' => [],
        ]);
    }

    public function aboutview()
    {
        return view('pages.frontend.index.about', ['company' => $this->company()]);
    }

    public function contactview()
    {
        $company = $this->company();
        return view('pages.frontend.index.contact', ['company' => $company, 'contact' => $company]);
    }

    public function contactSend(Request $request)
    {
        $data = $request->validate([
            'name'    => ['required', 'string', 'max:120'],
            'phone'   => ['nullable', 'string', 'max:20'],
            'email'   => ['required', 'email', 'max:150'],
            'message' => ['required', 'string', 'max:3000'],
            'website' => ['nullable', 'max:0'], // honeypot: bots fill it, humans never see it
        ]);

        $company = $this->company();
        if ($company?->company_email) {
            try {
                Mail::raw(
                    "Name: {$data['name']}\nPhone: " . ($data['phone'] ?? '-') . "\nEmail: {$data['email']}\n\n{$data['message']}",
                    fn ($m) => $m->to($company->company_email)->replyTo($data['email'])->subject('Website enquiry from ' . $data['name'])
                );
            } catch (\Throwable $e) {
                // Never lose an enquiry just because SMTP is down: keep it in the log.
                Log::warning('Contact mail failed', ['error' => $e->getMessage(), 'enquiry' => collect($data)->except('website')->all()]);
            }
        }

        return back()->with('success', 'Thank you! We have received your message and will get back to you shortly.');
    }

    public function roomdetails($id)
    {
        $room = FrontendModel::with(['details', 'types'])->where('status', 1)->findOrFail($id);

        $bookings = FrontendBookings::where('room_id', $id)
            ->where('Booking_status', '!=', 2)
            ->whereDate('check_out_date', '>=', Carbon::today())
            ->get(['check_in_date', 'check_out_date'])
            ->map(fn ($b) => [
                'start' => Carbon::parse($b->check_in_date)->format('Y-m-d'),
                'end'   => Carbon::parse($b->check_out_date)->format('Y-m-d'),
            ]);

        $related = $this->activeRooms()->where('id', '!=', $room->id)->take(3);

        return view('pages.frontend.index.roomdetails', [
            'room' => $room, 'bookings' => $bookings, 'company' => $this->company(), 'related' => $related,
        ]);
    }

    /** Availability search: rooms with no non-cancelled booking overlapping the requested dates. */
    public function search(Request $request)
    {
        $v = $request->validate([
            'check_in_date'  => ['required', 'date', 'after_or_equal:today'],
            'check_out_date' => ['required', 'date', 'after_or_equal:check_in_date'],
            'capacity'       => ['nullable', 'integer', 'min:1', 'max:50'],
        ]);

        $rooms = FrontendModel::with('types:id,type_name')
            ->where('status', 1)
            ->whereDoesntHave('booking', function ($q) use ($v) {
                $q->where('Booking_status', '!=', 2)
                  ->where('check_in_date', '<=', $v['check_out_date'])
                  ->where('check_out_date', '>=', $v['check_in_date']);
            })
            ->when(!empty($v['capacity']), fn ($q) => $q->where('capacity', '>=', $v['capacity']))
            ->orderBy('price_per_night')
            ->get(['id', 'roomtype_id', 'room_number', 'capacity', 'price_per_night', 'description', 'thumbnail_image']);

        return view('pages.frontend.index.room', [
            'company' => $this->company(), 'rooms' => $rooms, 'searched' => true, 'fields' => $v,
        ]);
    }
}

<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Booking;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class UpdateBookingStatus extends Command
{
    protected $signature = 'booking:update-status';
    protected $description = 'Update booking status from 0 to 2 after 12 hours';

    public function __construct()
    {
        parent::__construct();
    }

    public function handle()
    {
        Log::info("Booking status update command started...");

        $updated = Booking::where('Booking_status', 0)
            ->where('created_at', '<=', Carbon::now()->subHours(12))
            ->update(['Booking_status' => 2]);

        Log::info("Updated {$updated} bookings to status 2.");
        $this->info('Booking statuses updated successfully.');
    }
}

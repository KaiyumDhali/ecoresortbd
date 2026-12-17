<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Indexes for the hot availability/booking queries. Each is created only if missing,
 * so it is safe to run on the production DB.
 */
return new class extends Migration {
    private array $indexes = [
        'bookings' => [
            'idx_bookings_room_dates' => 'room_id, check_in_date, check_out_date',
            'idx_bookings_status'     => 'Booking_status',
            'idx_bookings_booking_no' => 'booking_no',
            'idx_bookings_customer'   => 'customer_id',
        ],
        'payment_details' => ['idx_payment_booking_no' => 'booking_no'],
        'rooms'           => ['idx_rooms_status_price' => 'status, price_per_night'],
        'room_details'    => ['idx_room_details_room' => 'room_id'],
        'customers'       => ['idx_customers_mobile' => 'customer_mobile'],
    ];

    public function up(): void
    {
        foreach ($this->indexes as $table => $defs) {
            if (!Schema::hasTable($table)) continue;
            foreach ($defs as $name => $cols) {
                $colNames = array_map('trim', explode(',', $cols));
                if (!Schema::hasColumns($table, $colNames) || $this->exists($table, $name)) continue;
                $quoted = implode(',', array_map(fn ($c) => "`$c`", $colNames));
                DB::statement("ALTER TABLE `$table` ADD INDEX `$name` ($quoted)");
            }
        }
    }

    public function down(): void
    {
        foreach ($this->indexes as $table => $defs) {
            foreach (array_keys($defs) as $name) {
                if (Schema::hasTable($table) && $this->exists($table, $name)) {
                    DB::statement("ALTER TABLE `$table` DROP INDEX `$name`");
                }
            }
        }
    }

    private function exists(string $table, string $name): bool
    {
        return !empty(DB::select("SHOW INDEX FROM `$table` WHERE Key_name = ?", [$name]));
    }
};

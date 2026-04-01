<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Convert existing month/year data to start_date/end_date
        $requests = DB::table('dtr_download_requests')
            ->whereNotNull('month')
            ->whereNotNull('year')
            ->whereNull('start_date')
            ->get();

        foreach ($requests as $request) {
            $startDate = Carbon::createFromDate($request->year, $request->month, 1)->startOfMonth();
            $endDate = Carbon::createFromDate($request->year, $request->month, 1)->endOfMonth();

            DB::table('dtr_download_requests')
                ->where('id', $request->id)
                ->update([
                    'start_date' => $startDate->format('Y-m-d'),
                    'end_date' => $endDate->format('Y-m-d'),
                ]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Optionally convert back from date range to month/year
        $requests = DB::table('dtr_download_requests')
            ->whereNotNull('start_date')
            ->get();

        foreach ($requests as $request) {
            $date = Carbon::parse($request->start_date);

            DB::table('dtr_download_requests')
                ->where('id', $request->id)
                ->update([
                    'month' => $date->month,
                    'year' => $date->year,
                ]);
        }
    }
};

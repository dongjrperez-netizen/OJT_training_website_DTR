<?php

namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\OjtTimeLogs;
use App\Models\OfficeLocation;
use Inertia\Inertia;
use Illuminate\Support\Facades\Auth;

class AdminSettingController extends Controller
{
    public function index() {
        return Inertia::render('Admin/Settings/index', [
            'ojttimelogs'    => OjtTimeLogs::latest()->first(),
            'officeLocation' => OfficeLocation::latest()->first(),
        ]);
    }

    public function store(Request $request) { 
        $validated = $request->validate([
            'time_in'  => 'required',
            'time_out' => 'required',
        ]);

        OjtTimeLogs::create([
            'user_id'  => Auth::id(),
            'time_in'  => $validated['time_in'],
            'time_out' => $validated['time_out'],
        ]);

        return redirect()->back()->with('message', 'Schedule updated successfully!');
    }

    public function storeOfficeLocation(Request $request)
    {
        $request->validate([
            'office_name'    => 'required|string|max:255',
            'latitude'       => 'required|numeric',
            'longitude'      => 'required|numeric',
            'allowed_radius' => 'required|integer|min:10|max:5000',
        ]);

        // isa lang ka office if naay exist e upadte niya
        OfficeLocation::updateOrCreate(
            ['id' => OfficeLocation::latest()->first()?->id ?? 0],
            [
                'user_id'        => Auth::id(),
                'office_name'    => $request->office_name,
                'latitude'       => $request->latitude,
                'longitude'      => $request->longitude,
                'allowed_radius' => $request->allowed_radius,
            ]
        );

        return redirect()->back()->with('message', 'Office location saved successfully!');
    }
    public function searchLocation(Request $request)
    {
        $query = $request->input('q');
        if (!$query) return response()->json([]);

        try {
            $response = \Illuminate\Support\Facades\Http::withHeaders([
                'User-Agent'      => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/120.0.0.0 Safari/537.36',
                'Accept'          => 'application/json, text/plain, */*',
                'Accept-Language' => 'en-US,en;q=0.9',
                'Referer'         => 'https://www.openstreetmap.org/',
            ])->timeout(15)->get('https://nominatim.openstreetmap.org/search', [
                'format'         => 'json',
                'q'              => $query,
                'limit'          => 7,
                'addressdetails' => 1,
                'countrycodes'   => 'ph',
            ]);

            if (!$response->successful()) {
                return response()->json(['error' => 'Search failed: ' . $response->status()], 500);
            }

            return response()->json($response->json());

        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}
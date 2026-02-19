<?php

namespace App\Http\Controllers;

use App\Models\QrSession;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Inertia\Inertia;
use App\Models\TimeLog;

class QrSessionController extends Controller
{
    public function index()
    {
        $qrSession = QrSession::with('generatedBy')
            ->whereDate('valid_from', '<=', today())
            ->whereDate('valid_until', '>=', today())
            ->latest()
            ->first();

        return Inertia::render('Qr/index', [
            'qrSession' => $qrSession,
            'scanUrl'   => $qrSession 
                            ? url('/qr/scan/' . $qrSession->token) 
                            : null,
        ]);
    }

    public function generate(Request $request)
    {
        $request->validate([
            'valid_until' => 'required|date|after_or_equal:today',  // ← remove valid_from validation
        ]);

        QrSession::where(function($q) use ($request) {
            $q->whereDate('valid_from', '<=', $request->valid_until)
            ->whereDate('valid_until', '>=', today());
        })->delete();

        QrSession::create([
            'token'        => Str::uuid(),
            'generated_by' => auth()->id(),
            'valid_from'   => today(),         
            'valid_until'  => $request->valid_until,
        ]);

        return redirect()->route('qr.index')->with('success', 'QR Code generated!');
    }
    public function print()
    {
        $qrSession = QrSession::with('generatedBy')
            ->whereDate('valid_from', '<=', today())
            ->whereDate('valid_until', '>=', today())
            ->latest()
            ->firstOrFail();

        return view('qr.print', [
            'qrSession' => $qrSession,
            'scanUrl'   => url('/qr/scan/' . $qrSession->token),
        ]);
    }
   
}
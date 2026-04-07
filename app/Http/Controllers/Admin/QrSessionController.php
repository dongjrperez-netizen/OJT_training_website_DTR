<?php

namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;

use App\Models\QrSession;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Inertia\Inertia;

class QrSessionController extends Controller
{
    public function index()
    {
        $qrSession = QrSession::with('generatedBy')
            ->where('is_active', true)
            ->first();

        return Inertia::render('Admin/Qr/index', [
            'qrSession' => $qrSession,
            'scanUrl'   => $qrSession 
                            ? url('/qr/scan/' . $qrSession->token) 
                            : null,
        ]);
    }

    public function generate(Request $request)
    {
        $request->validate([
            'valid_until' => 'required|date|after_or_equal:today',  
        ]);

        QrSession::where('is_active', true)->update(['is_active' => false]);

        QrSession::create([
            'token'        => Str::uuid(),
            'generated_by' => auth()->id(),
            'valid_from'   => today(),         
            'valid_until'  => $request->valid_until,
            'is_active'    => true,
        ]);

        return redirect()->route('qr.index')->with('success', 'New active QR Code generated!');
    }

    public function print()
    {
        $qrSession = QrSession::where('is_active', true)
            ->latest()
            ->firstOrFail();

        return view('qr.print', [
            'qrSession' => $qrSession,
            'scanUrl'   => url('/qr/scan/' . $qrSession->token),
        ]);
    }
}
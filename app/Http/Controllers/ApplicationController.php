<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;
use App\Models\Trainee;
use Illuminate\Support\Facades\DB;   
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log; // For logging errors

class ApplicationController extends Controller
{
    public function index() {
        return Inertia::render('ApplicationForm');
    }

    public function store(Request $request)
    {
        // Proper Validation with specific PDF checks
        $request->validate([
            'name'         => 'required|string|max:255',
            'email'        => 'required|email|unique:trainees,email',
            'school'       => 'required|string|max:255',
            'gender'       => 'required|in:Male,Female',
            'address'      => 'required|string|max:500',
            'phonenumber'  => 'required|numeric',
            // Validate all files are PDF and under 2MB
            'resume'             => 'required|file|mimes:pdf|max:2048',
            'consent_form'       => 'required|file|mimes:pdf|max:2048',
            'endorsement_letter' => 'required|file|mimes:pdf|max:2048',
        ], [
            // Custom messages to make it very clear for the user
            'mimes' => 'The :attribute must be a PDF file.',
            'max'   => 'The :attribute must not be larger than 2MB.',
            'unique' => 'This email has already submitted an application.',
        ]);

        return DB::transaction(function () use ($request) {
            $trainee = Trainee::create([
                'name'        => $request->name,
                'email'       => $request->email,
                'password'    => Hash::make($request->password ?? 'secret123'),
                'school'      => $request->school,
                'gender'      => $request->gender,
                'address'     => $request->address,
                'phonenumber' => $request->phonenumber,
                'status'      => 'pending',
            ]);

            $files = [
                'resume'             => $request->file('resume'),
                'consent_form'       => $request->file('consent_form'),
                'endorsement_letter' => $request->file('endorsement_letter'),
            ];

            foreach ($files as $type => $file) {
                if ($file) {
                    $path = $file->store('documents/' . $trainee->id, 'public');
                    DB::table('trainee_documents')->insert([
                        'trainee_id'    => $trainee->id,
                        'document_type' => $type,
                        'file_path'     => $path,
                        'created_at'    => now(),
                        'updated_at'    => now(),
                    ]);
                }
            }

            return redirect()->route('welcome')->with('success', 'Application submitted successfully!');
        });
    }
}
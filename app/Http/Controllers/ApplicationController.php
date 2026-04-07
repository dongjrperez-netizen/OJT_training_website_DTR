<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;
use App\Models\Trainee;
use App\Models\Department;
use App\Models\TraineesAssignment;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;

class ApplicationController extends Controller
{
    public function index()
    {
        $departments = Department::all(['id', 'name']);
        return Inertia::render('ApplicationForm', [
            'departments' => $departments,
            'success'     => session('success', false),
        ]);
    }

    public function store(Request $request)
    {
        try {
            Log::info('Application submission started', ['data' => $request->all()]);

            $request->validate([
                'dept_id'               => 'required|exists:departments,id',
                'first_name'            => 'required|string|max:255',
                'last_name'             => 'required|string|max:255',
                'middle_name'           => 'nullable|string|max:255',
                'phone'                 => 'required|string|max:20',
                'gender'                => 'required|in:Male,Female',
                'school'                => 'required|string|max:255',
                'school_id'             => 'required|string|max:100',
                'course'                => 'required|string|max:255',
                'ojt_hours'             => 'required|integer|min:1',
                'address'               => 'required|string|max:500',
                'email'                 => 'required|email|unique:trainees,email',
                'password'              => 'required|string|min:8|confirmed',
            ]);

            Log::info('Validation passed');

            return DB::transaction(function () use ($request) {
                $trainee = Trainee::create([
                    'dept_id'     => $request->dept_id,
                    'first_name'  => $request->first_name,
                    'last_name'   => $request->last_name,
                    'middle_name' => $request->middle_name,
                    'email'       => $request->email,
                    'password'    => Hash::make($request->password),
                    'school'      => $request->school,
                    'school_id'   => $request->school_id,
                    'course'      => $request->course,
                    'ojt_hours'   => $request->ojt_hours,
                    'gender'      => $request->gender,
                    'address'     => $request->address,
                    'phonenumber' => $request->phone,
                    'status'      => 'pending',
                ]);

                Log::info('Trainee created', ['trainee_id' => $trainee->id]);

                // Do NOT auto-assign to supervisor
                // Assignment will be done when:
                // 1. Admin approves and assigns, OR
                // 2. Supervisor accepts the trainee

                return redirect()->route('application.index')->with('success', true);
            });
        } catch (\Exception $e) {
            Log::error('Application submission failed', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return back()->withErrors(['error' => $e->getMessage()])->withInput();
        }
    }
}
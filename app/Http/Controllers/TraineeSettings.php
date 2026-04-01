<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;
use App\Models\TraineesHours;
use App\Models\EmergencyContact;

class TraineeSettings extends Controller
{
    public function index()
    {
        $trainee = auth('trainee')->user();
        $trainee->load('department');

        return Inertia::render('Trainee/Setting/index', [
            'trainee'          => $trainee,
        ]);
    }

    public function updatePersonalInfo(Request $request)
    {
        $request->validate([
            'first_name'  => 'required|string|max:255',
            'last_name'   => 'required|string|max:255',
            'middle_name' => 'nullable|string|max:255',
            'gender'      => 'required|in:Male,Female',
            'school_id'   => 'required|string|max:100',
            'school'      => 'required|string|max:255',
            'course'      => 'required|string|max:255',
            'phonenumber' => 'required|string|max:20',
            'address'     => 'required|string|max:500',
        ]);

        $trainee = auth('trainee')->user();

        $trainee->update([
            'first_name'  => $request->first_name,
            'last_name'   => $request->last_name,
            'middle_name' => $request->middle_name,
            'gender'      => $request->gender,
            'school_id'   => $request->school_id,
            'school'      => $request->school,
            'course'      => $request->course,
            'phonenumber' => $request->phonenumber,
            'address'     => $request->address,
        ]);

        return redirect()->back()->with('success', 'Personal information updated successfully!');
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $trainee = auth('trainee')->user();

        if (!\Hash::check($request->current_password, $trainee->password)) {
            return back()->withErrors(['current_password' => 'Current password is incorrect.']);
        }

        $trainee->update([
            'password' => \Hash::make($request->password),
        ]);

        return redirect()->back()->with('success', 'Password updated successfully!');
    }

    public function storeEmergency(Request $request)
    {
        $request->validate([
            'name'         => 'required|string|max:255',
            'phonenumber'  => 'required|string|max:20',
            'relationship' => 'required|string|max:100',
            'address'      => 'required|string|max:500',
        ]);

        $trainee = auth('trainee')->user();

        EmergencyContact::create([
            'trainee_id'   => $trainee->id,
            'name'         => $request->name,
            'phonenumber'  => $request->phonenumber,
            'relationship' => $request->relationship,
            'address'      => $request->address,
        ]);

        return redirect()->back()->with('success', 'Emergency contact added!');
    }

    public function updateEmergency(Request $request, $id)
    {
        $request->validate([
            'name'         => 'required|string|max:255',
            'phonenumber'  => 'required|string|max:20',
            'relationship' => 'required|string|max:100',
            'address'      => 'required|string|max:500',
        ]);

        EmergencyContact::where('id', $id)
            ->where('trainee_id', auth('trainee')->id())
            ->update([
                'name'         => $request->name,
                'phonenumber'  => $request->phonenumber,
                'relationship' => $request->relationship,
                'address'      => $request->address,
            ]);

        return redirect()->back()->with('success', 'Emergency contact updated!');
    }
}
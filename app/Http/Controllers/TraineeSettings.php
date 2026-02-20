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

        return Inertia::render('Trainee/Setting/index', [
            'trainee'          => $trainee,
            'traineeHours'     => TraineesHours::where('trainee_id', $trainee->id)->first(),
            'emergencyContact' => EmergencyContact::where('trainee_id', $trainee->id)->first(),
        ]);
    }

    public function updateHours(Request $request)
    {
        $request->validate([
            'requiredhours' => 'required|numeric|min:1',
        ]);

        $trainee = auth('trainee')->user();

        TraineesHours::updateOrCreate(
            ['trainee_id' => $trainee->id],
            ['requiredhours' => $request->requiredhours]
        );

        return redirect()->back()->with('success', 'Required hours updated!');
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
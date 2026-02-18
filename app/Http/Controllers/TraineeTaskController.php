<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;
use Illuminate\Support\Facades\Hash;
class TraineeTaskController extends Controller
{
    public function index()
    {
        return Inertia::render('Trainee/index');
    }


}
<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;

class DTRController extends Controller
{
    public function index(){
        return Inertia::render('DTR/index');
    }
}
   

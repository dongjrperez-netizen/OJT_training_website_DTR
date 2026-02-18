<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\RolesController;
use App\Http\Controllers\PrivilegeController;
use App\Http\Controllers\SupervisorDashboardController;
use App\Http\Controllers\SupervisorTraineeController;
use App\Http\Controllers\TraineeController;
use App\Http\Controllers\TraineesDashboardController;
use App\Http\Controllers\DTRController;
use App\Http\Controllers\ApplicationController;
use App\Http\Controllers\TraineeTaskController;
use App\Http\Controllers\MyTaskController;
use Illuminate\Http\Request;
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return Inertia::render('Welcome', [
        'canLogin' => Route::has('login'),
        'canRegister' => Route::has('register'),
        'laravelVersion' => Application::VERSION,
        'phpVersion' => PHP_VERSION,
    ]);
})->name('welcome');

Route::get('/dashboard', function (Request $request) {
    abort_if(!$request->user()->hasPrivilege('view dashboard'), 403);
    return Inertia::render('Dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');



Route::middleware(['auth'])->group(function () {
      Route::resource('roles', RolesController::class);
});


Route::middleware('auth')->group(function () {
    Route::resource('privileges', PrivilegeController::class);
    Route::resource('employees', EmployeeController::class);
    Route::resource('supervisor', SupervisorDashboardController::class);
    Route::resource('dtr', DTRController::class);
});

Route::middleware(['auth'])->group(function () {
    Route::get('/task/index', [TaskController::class, 'index'])->name('task.index');
    Route::post('/task/store', [TaskController::class, 'store'])->name('task.store');
    Route::put('/task/{task}', [TaskController::class, 'update'])->name('task.update');
    Route::delete('/task/{task}', [TaskController::class, 'destroy'])->name('task.destroy');
});


Route::middleware('auth')->group(function () {
      Route::get('/trainee/index', [TraineeController::class, 'index'])->name('trainee.index');
      Route::get('/trainee/task', [TraineeController::class, 'task'])->name('trainee.task');
      Route::get('/trainee/{trainee}', [TraineeController::class, 'show'])->name('trainee.show');
      Route::post('/trainees/assign-supervisor', [TraineeController::class, 'assignSupervisor'])->name('trainee.assign-supervisor');
      Route::post('/trainee/create-account', [TraineeController::class, 'createAccount'])->name('trainee.create-account');
});

Route::middleware('auth')->group(function () {
      Route::get('/supervisor/trainee/index', [SupervisorTraineeController::class, 'index'])->name('supervisortrainee.index');
    
});


Route::get('/application', [ApplicationController::class, 'index'])->name('application.index');
Route::post('/application/store', [ApplicationController::class, 'store'])->name('application.store');


Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});


// intern route
Route::middleware(['auth:trainee'])->group(function () {
    Route::resource('traineedashboard', TraineesDashboardController::class);
    Route::get('/mytask', [MyTaskController::class, 'index'])->name('mytask.index');
});




Route::post('logout', [AuthenticatedSessionController::class, 'destroy'])
    ->name('logout');

require __DIR__.'/auth.php';

<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use App\Http\Controllers\EmployeeController;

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
use App\Http\Controllers\MyLogController;
use App\Http\Controllers\QrSessionController;
use App\Http\Controllers\TimeLogController;
use App\Http\Controllers\TraineeSettings;
use App\Http\Controllers\AdminSettingController;
use App\Http\Controllers\AdminDashboard;
use App\Http\Controllers\DtrDownloadRequestController;
use Illuminate\Http\Request;

use App\Http\Controllers\Admin\AdminTaskController;

use App\Http\Controllers\Supervisor\SupervisorTraineeDtrController;
use App\Http\Controllers\Supervisor\SupervisorTaskController;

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


Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth'])->group(function (){
    Route::get('/dashboard', [AdminDashboard::class, 'index'])->name('dashboard');

});
Route::middleware(['auth'])->group(function () {
      Route::resource('roles', RolesController::class);
});


Route::middleware('auth')->group(function () {
    Route::resource('privileges', PrivilegeController::class);
    Route::resource('employees', EmployeeController::class);
    Route::resource('supervisor', SupervisorDashboardController::class);
});

//Supervisor Routes
Route::middleware('auth')->group(function () {
    Route::get('/supervisordtr', [SupervisorTraineeDtrController::class, 'index'])->name('supervisordtr.index');
    Route::get('/intern/adddtr', [SupervisorTraineeDtrController::class, 'addDtr'])->name('intern.adddtr');
    Route::post('/supervisor/dtr/bulk',     [SupervisorTraineeDtrController::class, 'storeBulk'])->name('supervisordtr.store-bulk');


    Route::get('/task/index',        [SupervisorTaskController::class, 'index'])->name('task.index');
    Route::get('/task/create',       [SupervisorTaskController::class, 'create'])->name('task.create'); 
    Route::post('/task/store',       [SupervisorTaskController::class, 'store'])->name('task.store');
    Route::get('/task/{task}',       [SupervisorTaskController::class, 'show'])->name('task.show');
    Route::get('/task/{task}/edit',  [SupervisorTaskController::class, 'edit'])->name('task.edit');     
    Route::put('/tasks/{task}/update',   [SupervisorTaskController::class, 'update'])->name('task.update');
    Route::delete('/task/{task}',    [SupervisorTaskController::class, 'destroy'])->name('task.destroy');

    Route::get('/supervisor/trainee/index', [SupervisorTraineeController::class, 'index'])->name('supervisortrainee.index');

});


// Admin Routes
Route::middleware(['auth'])->group(function () {
    Route::get('/task/index/admin',        [AdminTaskController::class, 'index'])->name('task.index-admin');
    Route::get('/admin/tasks/{id}', [AdminTaskController::class, 'show'])->name('admin.tasks.show');


    // Trainee DTR
    Route::get('/dtr', [DtrController::class, 'index'])->name('dtr.index');
    Route::post('/dtr', [DtrController::class, 'store'])->name('dtr.store');
    Route::put('/dtr/{dtr}', [DtrController::class, 'update'])->name('dtr.update');
    Route::delete('/dtr/{dtr}', [DtrController::class, 'destroy'])->name('dtr.destroy');


    //Settings
    Route::get('/settings/admin', [AdminSettingController::class, 'index'])->name('settingsadmin.index');
    Route::post('/settings/admin/store', [AdminSettingController::class, 'store'])->name('settingsadmin.store');
    Route::post('/settings/office-location', [AdminSettingController::class, 'storeOfficeLocation'])->name('settings.office-location.store');
    Route::get('/api/search-location', [AdminSettingController::class, 'searchLocation'])
    ->name('api.search-location');


    //DTR Request
    Route::get('dtr/request/admin',[DtrDownloadRequestController::class, 'DtrRequestAdmin'])->name('adminsidedtrrequest.dtrrequestadmin');
    Route::get('/supervisor/dtr/requests', [DtrDownloadRequestController::class, 'DtrRequestSupervisor'])->name('supervisor.dtr.request.index');
    Route::patch('/dtr/requests/{dtrDownloadRequest}/approve', [DtrDownloadRequestController::class, 'approve'])->name('dtr.request.approve');
    Route::patch('/dtr/requests/{dtrDownloadRequest}/reject',  [DtrDownloadRequestController::class, 'reject'])->name('dtr.request.reject');
});





// Trainee Routes
Route::middleware('auth')->group(function () {
      Route::get('/trainee/index', [TraineeController::class, 'index'])->name('trainee.index');
      Route::get('/trainee/task', [TraineeController::class, 'task'])->name('trainee.task');
      Route::get('/trainee/{trainee}', [TraineeController::class, 'show'])->name('trainee.show');
      Route::post('/trainees/assign-supervisor', [TraineeController::class, 'assignSupervisor'])->name('trainee.assign-supervisor');
      Route::post('/trainee/create-account', [TraineeController::class, 'createAccount'])->name('trainee.create-account');
});


Route::middleware('auth')->group(function () {
    Route::get('/qr', [QrSessionController::class, 'index'])->name('qr.index');
    Route::post('/qr/generate', [QrSessionController::class, 'generate'])->name('qr.generate');
    Route::get('/qr/print', [QrSessionController::class, 'print'])->name('qr.print');
});




//intern registration
Route::get('/application', [ApplicationController::class, 'index'])->name('application.index');
Route::post('/application/store', [ApplicationController::class, 'store'])->name('application.store');

// intern route
Route::middleware(['auth:trainee'])->group(function () {
    Route::resource('traineedashboard', TraineesDashboardController::class);
    Route::get('/mytask', [MyTaskController::class, 'index'])->name('mytask.index');
    Route::get('/mylog',     [MyLogController::class, 'index'])->name('mylog.index');
    Route::get('/mylog/dtr', [MyLogController::class, 'dtr'])->name('mylog.dtr');
   

    Route::post('/dtr-requests', [DtrDownloadRequestController::class, 'store'])->name('dtr-requests.store');
    Route::get('/dtr/requests/{dtrDownloadRequest}/download', [DtrDownloadRequestController::class, 'download'])->name('dtr.request.download');

    Route::get('/scanner', [TimeLogController::class, 'scanner'])->name('scanner.index');
    Route::get('/qr/scan/{token}', [TimeLogController::class, 'scan'])->name('qr.scan');
    Route::post('/qr/confirm/{token}', [TimeLogController::class, 'confirmScan'])->name('qr.confirm');
    
    Route::get('/mytask/{task}', [MyTaskController::class, 'show'])->name('mytask.show');
    Route::put('/mytask/{task}/status', [MyTaskController::class, 'updateStatus'])->name('mytask.updateStatus');
    Route::put('/mytask/{task}/link', [MyTaskController::class, 'updateLink'])->name('mytask.updateLink');
    Route::post('/mytask/{task}/upload', [MyTaskController::class, 'uploadOutput'])->name('mytask.uploadOutput');
    Route::delete('/mytask/output/{image}', [MyTaskController::class, 'deleteOutput'])->name('mytask.deleteOutput');

});

Route::middleware('auth:trainee')->group(function () {
    Route::get('/settings',                       [TraineeSettings::class, 'index'])->name('trainee.settings');
    Route::put('/settings/hours',                 [TraineeSettings::class, 'updateHours'])->name('trainee.hours.update');
    Route::post('/settings/emergency',            [TraineeSettings::class, 'storeEmergency'])->name('trainee.emergency.store');
    Route::put('/settings/emergency/{id}',        [TraineeSettings::class, 'updateEmergency'])->name('trainee.emergency.update');
});






Route::post('logout', [AuthenticatedSessionController::class, 'destroy'])
    ->name('logout');

require __DIR__.'/auth.php';

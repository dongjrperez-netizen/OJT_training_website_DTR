<?php


namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;

use App\Models\QrSession;
use App\Models\Trainee;
use App\Models\TimeLog;
use App\Models\Task;
use App\Models\User;
use App\Models\Role;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Carbon\Carbon;

class AdminDashboard extends Controller
{
    private function computeMinutes(string $in, string $out): int
    {
        $inTime  = strtotime($in);
        $outTime = strtotime($out);
        if (!$inTime || !$outTime || $outTime <= $inTime) return 0;
        $minutes    = ($outTime - $inTime) / 60;
        $lunchStart = strtotime('12:00:00');
        $lunchEnd   = strtotime('13:00:00');
        if ($inTime < $lunchEnd && $outTime > $lunchStart) {
            $overlap  = min($outTime, $lunchEnd) - max($inTime, $lunchStart);
            $minutes -= $overlap / 60;
        }
        return (int) max($minutes, 0);
    }

    public function index()
    {
        // Auto-deactivate expired sessions
        QrSession::where('is_active', true)
            ->whereNotNull('valid_until')
            ->where('valid_until', '<', now())
            ->update(['is_active' => false]);

        $activeSession = QrSession::where('is_active', true)
            ->where(fn($q) => $q->whereNull('valid_until')->orWhere('valid_until', '>=', now()))
            ->first();

        $totalInterns    = Trainee::count();
        $presentToday    = TimeLog::whereDate('date', today())->distinct()->count('trainee_id');
        $supervisorRole  = Role::where('name', 'Supervisor')->first();
        $supervisorCount = $supervisorRole
            ? User::whereHas('roles', fn($q) => $q->where('roles.id', $supervisorRole->id))->count()
            : 0;

        $pendingTasks = Task::whereIn('status', ['pending', 'in_progress'])
            ->with('assignedTrainees')
            ->latest()
            ->limit(5)
            ->get()
            ->map(fn($t) => [
                'id'        => $t->id,
                'title'     => $t->task,
                'priority'  => $t->priority,
                'status'    => $t->status,
                'deadline'  => $t->deadline,
                'assignees' => $t->assignedTrainees?->map(fn($tr) => trim("{$tr->first_name} {$tr->middle_name} {$tr->last_name}"))->join(', ') ?: 'Unassigned',
            ]);

        $startOfMonth = Carbon::now()->startOfMonth();
        $endOfMonth   = Carbon::now()->endOfMonth();

        $topTrainees = TimeLog::with('trainee')
            ->whereBetween('date', [$startOfMonth, $endOfMonth])
            ->whereNotNull('morning_in')
            ->whereNotNull('morning_out')
            ->get()
            ->filter(fn($log) => $log->trainee !== null)
            ->groupBy('trainee_id')
            ->map(function ($logs) {
                $totalMinutes = 0;
                foreach ($logs as $log) {
                    if ($log->morning_in && $log->morning_out) {
                        $totalMinutes += $this->computeMinutes($log->morning_in, $log->morning_out);
                    }
                }
                $trainee = $logs->first()->trainee;
                return [
                    'name'  => $trainee ? trim("{$trainee->first_name} {$trainee->middle_name} {$trainee->last_name}") : '—',
                    'hours' => round($totalMinutes / 60, 1),
                ];
            })
            ->sortByDesc('hours')
            ->take(5)
            ->values();

        $dailyAttendance = TimeLog::with('trainee')
            ->whereDate('date', today())
            ->get()
            ->filter(fn($log) => $log->trainee !== null)
            ->map(fn($log) => [
                'name'          => trim("{$log->trainee->first_name} {$log->trainee->middle_name} {$log->trainee->last_name}"),
                'morning_in'    => $log->morning_in,
                'morning_out'   => $log->morning_out,
                'afternoon_in'  => $log->afternoon_in,
                'afternoon_out' => $log->afternoon_out,
            ])
            ->values();

        $pendingApprovals = Trainee::where('status', 'pending')
            ->latest()
            ->limit(5)
            ->get()
            ->map(fn($t) => [
                'id'     => $t->id,
                'name'   => trim("{$t->first_name} {$t->middle_name} {$t->last_name}"),
                'school' => $t->school ?? '—',
                'email'  => $t->email  ?? '—',
            ]);

        return Inertia::render('Admin/Dashboard', [
            'activeSession'    => $activeSession,
            'presentToday'     => $presentToday,
            'totalInterns'     => $totalInterns,
            'supervisorCount'  => $supervisorCount,
            'pendingTasks'     => $pendingTasks,
            'topTrainees'      => $topTrainees,
            'dailyAttendance'  => $dailyAttendance,
            'pendingApprovals' => $pendingApprovals,
            'stats' => [
                ['name' => 'Interns Present Today', 'value' => "{$presentToday} / {$totalInterns}", 'icon' => 'Users'],
                ['name' => 'Active QR Session',     'value' => $activeSession ? 'Yes' : 'No',       'icon' => 'CheckCircle'],
                ['name' => 'Supervisors',            'value' => $supervisorCount,                    'icon' => 'UserCheck'],
            ],
        ]);
    }
}
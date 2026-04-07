<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;

use App\Models\TimeLog;
use App\Models\Trainee;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Carbon\Carbon;

class DtrController extends Controller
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
        $logs = TimeLog::with('trainee')->latest('date')->get()
            ->map(fn($log) => [
                'id'            => $log->id,
                'trainee_id'    => $log->trainee_id,
                'student_name'  => $log->trainee 
                    ? trim("{$log->trainee->first_name} {$log->trainee->middle_name} {$log->trainee->last_name}")
                    : '—',
                'date'          => $log->date,
                'morning_in'    => $log->morning_in,
                'morning_out'   => $log->morning_out,
                'afternoon_in'  => $log->afternoon_in,
                'afternoon_out' => $log->afternoon_out,
                'hours'         => $log->morning_in && $log->morning_out
                    ? round($this->computeMinutes($log->morning_in, $log->morning_out) / 60, 1)
                    : null,
            ]);

        $trainees = Trainee::where('status', 'active')
            ->get()
            ->map(fn($t) => [
                'id'   => $t->id,
                'name' => trim("{$t->first_name} {$t->middle_name} {$t->last_name}"),
            ]);

        return Inertia::render('Admin/DTR/index', [
            'dtrLogs'  => $logs,
            'trainees' => $trainees,
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'trainee_id'  => 'required|exists:trainees,id',
            'date'        => 'required|date',
            'morning_in'  => 'nullable|date_format:H:i',
            'morning_out' => 'nullable|date_format:H:i',
        ]);

        TimeLog::create($request->only(['trainee_id', 'date', 'morning_in', 'morning_out']));

        return redirect()->route('dtr.index')->with('success', 'DTR log created.');
    }

    public function update(Request $request, TimeLog $dtr)
    {
        $request->validate([
            'trainee_id'  => 'required|exists:trainees,id',
            'date'        => 'required|date',
            'morning_in'  => 'nullable|date_format:H:i',
            'morning_out' => 'nullable|date_format:H:i',
        ]);

        $dtr->update($request->only(['trainee_id', 'date', 'morning_in', 'morning_out']));

        return redirect()->route('dtr.index')->with('success', 'DTR log updated.');
    }

    public function destroy(TimeLog $dtr)
    {
        $dtr->delete();
        return redirect()->route('dtr.index')->with('success', 'DTR log deleted.');
    }
}
<?php

namespace App\Http\Controllers;

use App\Models\DtrDownloadRequest;
use App\Models\TimeLog;
use App\Services\DtrService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;

class DtrDownloadRequestController extends Controller
{
    public function __construct(
        private readonly DtrService $dtrService,
    ) {}

    // -------------------------------------------------------------------------
    // Trainee routes  (guard: auth('trainee'))
    // -------------------------------------------------------------------------

    /**
     * Trainee submits a DTR download request.
     */
    public function store(Request $request)
    {
        $traineeId = auth('trainee')->id();

        $firstLog = TimeLog::where('trainee_id', $traineeId)->oldest('date')->value('date');

        DtrDownloadRequest::create([
            'trainee_id' => $traineeId,
            'start_date' => $firstLog ?? now()->toDateString(),
            'end_date'   => now()->toDateString(),
            'status'     => 'pending',
        ]);

        return back()->with('message', 'Download request submitted successfully!');
    }

    /**
     * Trainee downloads their approved DTR PDF.
     */
    public function download(DtrDownloadRequest $dtrDownloadRequest)
    {
        $trainee = auth('trainee')->user();

        return $this->dtrService->generateDtrPdf($dtrDownloadRequest, $trainee);
    }

    // -------------------------------------------------------------------------
    // Admin routes  (guard: auth / middleware: role:admin)
    // -------------------------------------------------------------------------

    /**
     * Admin sees all pending DTR requests.
     */
    public function DtrRequestAdmin()
    {
        return Inertia::render('DTR/request', [
            'dtrrequest' => $this->dtrService->getPendingRequests(),
            'role'       => 'admin',
        ]);
    }

    /**
     * Admin approves any DTR request.
     */
    public function adminApprove(Request $request, DtrDownloadRequest $dtrDownloadRequest)
    {
        $validated = $request->validate([
            'notes' => 'nullable|string|max:500',
        ]);

        $this->dtrService->approve($dtrDownloadRequest, Auth::id(), $validated['notes'] ?? null);

        return back()->with('message', 'DTR request approved successfully.');
    }

    /**
     * Admin rejects any DTR request.
     */
    public function adminReject(Request $request, DtrDownloadRequest $dtrDownloadRequest)
    {
        $validated = $request->validate([
            'notes' => 'nullable|string|max:500',
        ]);

        $this->dtrService->reject($dtrDownloadRequest, Auth::id(), $validated['notes'] ?? null);

        return back()->with('message', 'DTR request rejected.');
    }

    // -------------------------------------------------------------------------
    // Supervisor routes  (guard: auth / middleware: role:supervisor)
    // -------------------------------------------------------------------------

    /**
     * Supervisor sees pending requests scoped to their assigned trainees.
     */
    public function DtrRequestSupervisor()
    {
        return Inertia::render('DTR/request', [
            'dtrrequest' => $this->dtrService->getPendingRequestsForSupervisor(Auth::id()),
            'role'       => 'supervisor',
        ]);
    }

    /**
     * Supervisor approves a request — only if the trainee is assigned to them.
     */
    public function supervisorApprove(Request $request, DtrDownloadRequest $dtrDownloadRequest)
    {
        $validated = $request->validate([
            'notes' => 'nullable|string|max:500',
        ]);

        $this->authorizeForSupervisor($dtrDownloadRequest);

        $this->dtrService->approve($dtrDownloadRequest, Auth::id(), $validated['notes'] ?? null);

        return back()->with('message', 'DTR request approved successfully.');
    }

    /**
     * Supervisor rejects a request — only if the trainee is assigned to them.
     */
    public function supervisorReject(Request $request, DtrDownloadRequest $dtrDownloadRequest)
    {
        $validated = $request->validate([
            'notes' => 'nullable|string|max:500',
        ]);

        $this->authorizeForSupervisor($dtrDownloadRequest);

        $this->dtrService->reject($dtrDownloadRequest, Auth::id(), $validated['notes'] ?? null);

        return back()->with('message', 'DTR request rejected.');
    }

    // -------------------------------------------------------------------------
    // Private helpers
    // -------------------------------------------------------------------------

    /**
     * Abort 403 if the request's trainee is not assigned to the current supervisor.
     */
    private function authorizeForSupervisor(DtrDownloadRequest $dtrDownloadRequest): void
    {
        $isAssigned = DB::table('trainees_assignments')
            ->where('user_id', Auth::id())
            ->where('trainee_id', $dtrDownloadRequest->trainee_id)
            ->exists();

        abort_if(! $isAssigned, 403, 'You are not assigned to this trainee.');
    }
}
<?php

namespace App\Http\Controllers;

use App\Models\Complaint;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
    public function index()
    {
        $complaints = Complaint::latest()->get();
        $workers = User::where('role', 'worker')->get();
        
        $stats = [
            'total' => $complaints->count(),
            'pending' => $complaints->where('status', 'Reported')->count(),
            'in_progress' => $complaints->whereIn('status', ['Assigned', 'In Progress', 'On Hold'])->count(),
            'resolved' => $complaints->whereIn('status', ['Resolved', 'Closed'])->count(),
        ];

        return view('admin.dashboard', compact('complaints', 'workers', 'stats'));
    }

    public function show(Complaint $complaint)
    {
        $workers = User::where('role', 'worker')->get();
        return view('admin.complaints.show', compact('complaint', 'workers'));
    }

    public function verify(Request $request, Complaint $complaint)
    {
        if ($complaint->status !== 'Reported') {
            return back()->with('error', 'Complaint is already verified or further along.');
        }

        $timeline = $complaint->timeline ?? [];
        $timeline[] = [
            'status' => 'Verified',
            'message' => 'Complaint has been verified by admin.',
            'updated_by' => Auth::user()->name,
            'timestamp' => now()->toIso8601String(),
            'images' => []
        ];

        $complaint->update([
            'status' => 'Verified',
            'progress' => 20,
            'timeline' => $timeline
        ]);

        if ($complaint->user) {
            $complaint->user->notify(new \App\Notifications\ComplaintStatusUpdated(
                $complaint, 
                'Verified', 
                'Your complaint has been verified by the administration.'
            ));
        }

        return back()->with('success', 'Complaint verified successfully.');
    }

    public function assign(Request $request, Complaint $complaint)
    {
        $request->validate([
            'worker_id' => 'required|exists:users,_id',
        ]);

        if (in_array($complaint->status, ['Resolved', 'Closed'])) {
            return back()->with('error', 'This complaint is already finalized and cannot be reassigned.');
        }

        $worker = User::find($request->worker_id);

        $timeline = $complaint->timeline ?? [];
        $timeline[] = [
            'status' => 'Assigned',
            'message' => 'Complaint has been assigned to ' . $worker->name . '.',
            'updated_by' => Auth::user()->name,
            'timestamp' => now()->toIso8601String(),
            'images' => []
        ];

        $complaint->update([
            'assigned_to' => $request->worker_id,
            'status' => 'Assigned',
            'progress' => 40,
            'timeline' => $timeline
        ]);

        if ($complaint->user) {
            $complaint->user->notify(new \App\Notifications\ComplaintStatusUpdated(
                $complaint, 
                'Assigned', 
                'Your complaint has been assigned to a worker and will be addressed shortly.'
            ));
        }

        $worker = User::find($request->worker_id);
        if ($worker) {
            $worker->notify(new \App\Notifications\ComplaintStatusUpdated(
                $complaint, 
                'New Assignment', 
                'You have been assigned a new complaint.'
            ));
        }

        return back()->with('success', 'Worker assigned successfully.');
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Complaint;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class WorkerController extends Controller
{
    public function index()
    {
        $complaints = Complaint::where('assigned_to', Auth::id())->latest()->get();
        return view('worker.dashboard', compact('complaints'));
    }

    public function show(Complaint $complaint)
    {
        if ($complaint->assigned_to !== Auth::id()) {
            abort(403);
        }

        return view('worker.complaints.show', compact('complaint'));
    }

    public function updateStatus(Request $request, Complaint $complaint)
    {
        if ($complaint->assigned_to !== Auth::id()) {
            abort(403);
        }

        if (in_array($complaint->status, ['Resolved', 'Closed'])) {
            return back()->with('error', 'This complaint is already finalized and cannot be updated.');
        }

        $validated = $request->validate([
            'status' => 'required|in:In Progress,On Hold,Resolved,Closed',
            'message' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:5120',
        ]);

        $images = [];
        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('updates', 'public');
            $images[] = '/storage/' . $path;
        }

        $progressMap = [
            'In Progress' => 70,
            'On Hold' => 70,
            'Resolved' => 100,
            'Closed' => 100,
        ];

        $timeline = $complaint->timeline ?? [];
        $timeline[] = [
            'status' => $validated['status'],
            'message' => $validated['message'],
            'updated_by' => Auth::user()->name,
            'timestamp' => now()->toIso8601String(),
            'images' => $images
        ];

        $complaint->update([
            'status' => $validated['status'],
            'progress' => $progressMap[$validated['status']],
            'timeline' => $timeline
        ]);

        if ($complaint->user) {
            $complaint->user->notify(new \App\Notifications\ComplaintStatusUpdated(
                $complaint, 
                $validated['status'], 
                $validated['message']
            ));
        }

        return back()->with('success', 'Status updated successfully.');
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Complaint;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ComplaintController extends Controller
{
    public function index()
    {
        $complaints = Complaint::where('user_id', Auth::id())->latest()->get();
        return view('citizen.dashboard', compact('complaints'));
    }

    public function create()
    {
        return view('citizen.complaints.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'category' => 'required|string|in:roads,water,electricity,sanitation',
            'description' => 'required|string',
            'address' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:5120',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
        ]);

        $images = [];
        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('complaints', 'public');
            $images[] = '/storage/' . $path;
        }

        $complaint = Complaint::create([
            'title' => $validated['title'],
            'category' => $validated['category'],
            'description' => $validated['description'],
            'location' => [
                'address' => $validated['address'],
                'lat' => $validated['latitude'] ?? null,
                'lng' => $validated['longitude'] ?? null,
            ],
            'status' => 'Reported',
            'progress' => 10,
            'user_id' => Auth::id(),
            'timeline' => [
                [
                    'status' => 'Reported',
                    'message' => 'Complaint has been submitted and is pending verification.',
                    'updated_by' => Auth::user()->name,
                    'timestamp' => now()->toIso8601String(),
                    'images' => $images
                ]
            ],
            'comments' => []
        ]);

        return redirect()->route('citizen.dashboard')->with('success', 'Complaint submitted successfully.');
    }

    public function show(Complaint $complaint)
    {
        if ($complaint->user_id !== Auth::id()) {
            abort(403);
        }

        return view('citizen.complaints.show', compact('complaint'));
    }

    public function addComment(Request $request, Complaint $complaint)
    {
        // Ensure user has access
        $user = Auth::user();
        if ($user->role === 'citizen' && $complaint->user_id !== $user->_id) abort(403);
        if ($user->role === 'worker' && $complaint->assigned_to !== $user->_id) abort(403);

        if (in_array($complaint->status, ['Resolved', 'Closed'])) {
            return back()->with('error', 'Cannot comment on a finalized complaint.');
        }
        
        $request->validate(['message' => 'required|string']);

        $comments = $complaint->comments ?? [];
        $comments[] = [
            'message' => $request->message,
            'user_id' => $user->_id,
            'user_name' => $user->name,
            'user_role' => $user->role,
            'timestamp' => now()->toIso8601String()
        ];

        $complaint->update(['comments' => $comments]);

        return back()->with('success', 'Comment added successfully.');
    }
}

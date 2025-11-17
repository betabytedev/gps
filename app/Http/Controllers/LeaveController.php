<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Leave;
use Illuminate\Support\Facades\Auth;
class LeaveController extends Controller
{
   public function index()
    {
        return view('admin.hr.leaves'); // Blade view will handle AJAX fetching
    }

    // Fetch all leaves (AJAX GET)
    public function fetch()
    {
          $user = Auth::guard('employee')->user();

        // Superadmin can see all leaves
          if ($user->role->name === 'Super Admin') {
            $leaves = Leave::with('employee', 'approver')
                ->orderBy('created_at', 'desc')
                ->get();
        } else {
            // Employee sees only their own leaves
            $leaves = Leave::with('employee', 'approver')
                ->where('employee_id', $user->id)
                ->orderBy('created_at', 'desc')
                ->get();
        }

        return response()->json($leaves);
    }

    // Store leave request
    public function store(Request $request)
    {
        $request->validate([
            'type' => 'required|in:Sick,Casual,Earned',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'reason' => 'nullable|string',
        ]);

        $leave = Leave::create([
            'employee_id' => Auth::id(),
            'type' => $request->type,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'reason' => $request->reason,
        ]);

        return response()->json(['message' => 'Leave requested successfully', 'leave' => $leave]);
    }

    public function approve($id)
    {
         $user = Auth::guard('employee')->user();
        if ($user->role->name != 'Super Admin') {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $leave = Leave::findOrFail($id);
        $leave->status = 'Approved';
        $leave->approved_by = Auth::id();
        $leave->save();

        return response()->json(['message' => 'Leave approved', 'leave' => $leave]);
    }

    // Reject leave (Superadmin only)
    public function reject($id)
    {
        $user = Auth::guard('employee')->user();
        if ($user->role->name != 'Super Admin') {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $leave = Leave::findOrFail($id);
        $leave->status = 'Rejected';
        $leave->approved_by = Auth::id();
        $leave->save();

        return response()->json(['message' => 'Leave rejected', 'leave' => $leave]);
    }
}

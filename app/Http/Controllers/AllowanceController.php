<?php

namespace App\Http\Controllers;

use App\Models\Allowance;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AllowanceController extends Controller
{
    /**
     * Show the allowance management page.
     */
    public function index()
    {
        return view('admin.hr.allowance');
    }

    /**
     * Fetch all allowances (for employee or super admin)
     */
    public function fetch()
    {
        $user = Auth::guard('employee')->user();

        if ($user->role->name === 'Super Admin') {
            // Super admin sees all
            $allowances = Allowance::with('employee')->latest()->get();
        } else {
            // Employee sees only own
            $allowances = Allowance::with('employee')
                ->where('employee_id', $user->id)
                ->latest()
                ->get();
        }

        return response()->json($allowances);
    }

    /**
     * Store new allowance request (employee)
     */
    public function store(Request $request)
    {
        $request->validate([
            'type' => 'required|string|max:255',
            'amount' => 'required|numeric|min:0',
            'description' => 'nullable|string',
        ]);

        $user = Auth::guard('employee')->user();

        Allowance::create([
            'employee_id' => $user->id,
            'type' => $request->type,
            'amount' => $request->amount,
            'description' => $request->description,
            'status' => 'pending',
        ]);

        return response()->json(['message' => 'Allowance request submitted successfully.']);
    }

    /**
     * Approve allowance (Super Admin)
     */
    public function approve($id)
    {
        $user = Auth::guard('employee')->user();

        if ($user->role->name !== 'Super Admin') {
            return response()->json(['message' => 'Unauthorized.'], 403);
        }

        $allowance = Allowance::findOrFail($id);
        $allowance->update([
            'status' => 'approved',
            'approved_by' => $user->id,
            'approved_at' => now(),
        ]);

        return response()->json(['message' => 'Allowance approved successfully.']);
    }

    /**
     * Reject allowance (Super Admin)
     */
    public function reject($id)
    {
        $user = Auth::guard('employee')->user();

        if ($user->role->name !== 'Super Admin') {
            return response()->json(['message' => 'Unauthorized.'], 403);
        }

        $allowance = Allowance::findOrFail($id);
        $allowance->update([
            'status' => 'rejected',
            'approved_by' => $user->id,
            'approved_at' => now(),
        ]);

        return response()->json(['message' => 'Allowance rejected successfully.']);
    }

    /**
     * Delete pending allowance (Employee)
     */
    public function destroy($id)
    {
        $user = Auth::guard('employee')->user();

        $allowance = Allowance::where('employee_id', $user->id)->findOrFail($id);

        if ($allowance->status !== 'pending') {
            return response()->json(['message' => 'Only pending allowances can be deleted.'], 400);
        }

        $allowance->delete();

        return response()->json(['message' => 'Allowance deleted successfully.']);
    }
}

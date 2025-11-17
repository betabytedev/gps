<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Attendance;
use App\Models\Employee;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Exception;

class EmployeeAttendanceController extends Controller
{
    // List all attendance for an employee
    public function indexPage($id)
    {
        $employee = Employee::findOrFail($id);
        return view('admin.hr.attendance', compact('employee'));
    }
    public function index($id)
    {
        try {
            $attendance = Attendance::where('employee_id', $id)
                ->orderByDesc('date')
                ->get();

            return response()->json([
                'status' => true,
                'data' => $attendance
            ]);
        } catch (\Throwable $e) {
            return response()->json(['status' => false, 'message' => $e->getMessage()]);
        }
    }

    // Add or Update attendance
    public function store(Request $request)
    {
        $rules = [
            'employee_id' => ['required','exists:employees,id'],
            'date' => ['required','date'],
            'check_in' => ['nullable','date_format:H:i'],
            'check_out' => ['nullable','date_format:H:i'],
            'status' => ['required', Rule::in(['present','absent','leave','halfday'])],
            'note' => ['nullable','string','max:1000'],
        ];

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            // Update if exists, otherwise create new
            $attendance = Attendance::updateOrCreate(
                ['employee_id' => $request->employee_id, 'date' => $request->date],
                $request->only(['check_in','check_out','status','note'])
            );

            return response()->json([
                'status' => true,
                'message' => 'Attendance saved successfully.',
                'data' => $attendance
            ]);
        } catch (Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'Failed to save attendance: '.$e->getMessage()
            ], 500);
        }
    }

    // Delete attendance
    public function destroy($id)
    {
        try {
            $attendance = Attendance::findOrFail($id);
            $attendance->delete();

            return response()->json(['status' => true, 'message' => 'Deleted successfully']);
        } catch (Exception $e) {
            return response()->json(['status' => false, 'message' => 'Delete failed: '.$e->getMessage()], 500);
        }
    }
}

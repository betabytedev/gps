<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Salary;
use App\Models\Employee;
use Illuminate\Support\Facades\Validator;
use Exception;
use App\Models\Attendance;
use Carbon\Carbon;

class SalaryController extends Controller
{
    public function indexPage($employeeId)
    {
        $employee = Employee::findOrFail($employeeId);
        return view('admin.hr.salary', compact('employee'));
    }
    // List all salaries
    public function list($employeeId)
    {
        try {
            $salaries = Salary::with('employee')->where('employee_id', $employeeId)->orderByDesc('id')->get();

            return response()->json([
                'status' => true,
                'data' => $salaries
            ]);
        } catch (Exception $e) {
            return response()->json([
                'status' => false,
                'message' => $e->getMessage()
            ]);
        }
    }

    // Form data (employee list etc.)
    public function formData()
    {
        try {
            $employees = Employee::select('id', 'name')->where('status', 1)->get();

            return response()->json([
                'status' => true,
                'data' => ['employees' => $employees]
            ]);
        } catch (Exception $e) {
            return response()->json(['status' => false, 'message' => $e->getMessage()]);
        }
    }

    // Add salary manually
    public function add(Request $request)
    {

        $validator = Validator::make($request->all(), [
            'employee_id' => 'required|exists:employees,id',
            'basic_salary' => 'required|numeric|min:0',
            'allowance' => 'nullable|numeric|min:0',
            'deductions' => 'nullable|numeric|min:0',
            'net_salary' => 'required|numeric|min:0',
            'month' => 'required|integer|min:1|max:12',
            'year' => 'required|integer|min:2000|max:2100',
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => false, 'errors' => $validator->errors()]);
        }

        try {
            Salary::create([
                'employee_id' => $request->employee_id,
                'basic_salary' => $request->basic_salary,
                'allowance' => $request->allowance ?? 0,
                'deductions' => $request->deductions ?? 0,
                'net_salary' => $request->net_salary,
                'month' => $request->month,
                'year' => $request->year,
            ]);

            return response()->json(['status' => true, 'message' => 'Salary added successfully']);
        } catch (Exception $e) {
            return response()->json(['status' => false, 'message' => $e->getMessage()]);
        }
    }

    // Edit salary
    public function edit(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'id' => 'required|exists:salaries,id',
            'employee_id' => 'required|exists:employees,id',
            'basic_salary' => 'required|numeric|min:0',
            'allowance' => 'nullable|numeric|min:0',
            'deductions' => 'nullable|numeric|min:0',
            'net_salary' => 'required|numeric|min:0',
            'month' => 'required|integer|min:1|max:12',
            'year' => 'required|integer|min:2000|max:2100',
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => false, 'errors' => $validator->errors()]);
        }

        try {
            $salary = Salary::findOrFail($request->id);
            $salary->update([
                'employee_id' => $request->employee_id,
                'basic_salary' => $request->basic_salary,
                'allowance' => $request->allowance ?? 0,
                'deductions' => $request->deductions ?? 0,
                'net_salary' => $request->net_salary,
                'month' => $request->month,
                'year' => $request->year,
            ]);

            return response()->json(['status' => true, 'message' => 'Salary updated successfully']);
        } catch (Exception $e) {
            return response()->json(['status' => false, 'message' => $e->getMessage()]);
        }
    }

    // Delete salary
    public function delete(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'id' => 'required|exists:salaries,id',
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => false, 'errors' => $validator->errors()]);
        }

        try {
            Salary::findOrFail($request->id)->delete();
            return response()->json(['status' => true, 'message' => 'Salary deleted successfully']);
        } catch (Exception $e) {
            return response()->json(['status' => false, 'message' => $e->getMessage()]);
        }
    }
    // public function salarycalculation(Request $request)
    // {

    //     // Get month and year from request, default to current month/year
    //     $month = (int) $request->input('month', Carbon::now()->month);
    //     $year = (int) $request->input('year', Carbon::now()->year);

    //     // Fetch employees with attendance and salary data for the selected month/year
    //     $employees = Employee::with([
    //         'attendances' => function ($query) use ($month, $year) {
    //             $query->whereMonth('date', $month)
    //                 ->whereYear('date', $year);
    //         },
    //         'salaries' => function ($query) use ($month, $year) {
    //             $query->where('month', $month)
    //                 ->where('year', $year);
    //         }
    //     ])->get()->map(function ($employee) {

    //         // --- Attendance Summary ---
    //         $totalDays = $employee->attendances->count();
    //         $presentDays = $employee->attendances->where('status', 'present')->count();
    //         $absentDays = $employee->attendances->where('status', 'absent')->count();
    //         $leaveDays = $employee->attendances->where('status', 'leave')->count();
    //         $halfDays = $employee->attendances->where('status', 'halfday')->count();

    //         // --- Salary Data ---
    //         $salary = $employee->salaries->first();

    //         if (!$salary) {
    //             // If no salary record for this month, use latest salary as base
    //             $latestSalary = Salary::where('employee_id', $employee->id)
    //                 ->orderByDesc('year')
    //                 ->orderByDesc('month')
    //                 ->first();

    //             $basic = $latestSalary->basic_salary ?? 0;
    //             $allowance = $latestSalary->allowance ?? 0;
    //             $deductions = $latestSalary->deductions ?? 0;
    //         } else {
    //             $basic = $salary->basic_salary;
    //             $allowance = $salary->allowance;
    //             $deductions = $salary->deductions;
    //         }

    //         // --- Salary Calculation Based on Attendance ---
    //         $workingDays = 30; // Adjust if needed
    //         $attendedDays = $presentDays + ($halfDays * 0.5);
    //         $attendancePercent = $workingDays > 0 ? ($attendedDays / $workingDays) : 0;

    //         $netSalary = ($basic + $allowance - $deductions) * $attendancePercent;

    //         // --- Return formatted employee data ---
    //         return [
    //             'id' => $employee->id,
    //             'name' => $employee->name,
    //             'code' => $employee->code,
    //             'present_days' => $presentDays,
    //             'absent_days' => $absentDays,
    //             'leave_days' => $leaveDays,
    //             'half_days' => $halfDays,
    //             'basic_salary' => round($basic, 2),
    //             'allowance' => round($allowance, 2),
    //             'deductions' => round($deductions, 2),
    //             'net_salary' => round($netSalary, 2),
    //         ];
    //     });

    //     // Pass data to the view
    //     return view('admin.hr.salary_report', compact('employees', 'month', 'year'));
    // }

    public function filterSalary(Request $request)
    {
        // Validate inputs
        $request->validate([
            'month' => 'required|integer|min:1|max:12',
            'year'  => 'required|integer|min:2000',
        ]);

        $month = (int) $request->month;
        $year  = (int) $request->year;

        // Call your existing salary calculation logic for the filtered month/year
        $employees = $this->calculateSalaryData($month, $year);

        return view('admin.hr.salary_report', compact('employees', 'month', 'year'));
    }
    private function calculateSalaryData($month, $year)
    {
        return Employee::with([
            'attendances' => function ($query) use ($month, $year) {
                $query->whereMonth('date', $month)
                    ->whereYear('date', $year);
            },
            'salaries' => function ($query) use ($month, $year) {
                $query->where('month', $month)
                    ->where('year', $year);
            }
        ])->get()->map(function ($employee) {

            // Attendance Summary
            $totalDays = $employee->attendances->count();
            $presentDays = $employee->attendances->where('status', 'present')->count();
            $absentDays = $employee->attendances->where('status', 'absent')->count();
            $leaveDays = $employee->attendances->where('status', 'leave')->count();
            $halfDays = $employee->attendances->where('status', 'halfday')->count();

            // Salary Data
            $salary = $employee->salaries->first();
            if (!$salary) {
                $latestSalary = Salary::where('employee_id', $employee->id)
                    ->orderByDesc('year')
                    ->orderByDesc('month')
                    ->first();

                $basic = $latestSalary->basic_salary ?? 0;
                $allowance = $latestSalary->allowance ?? 0;
                $deductions = $latestSalary->deductions ?? 0;
            } else {
                $basic = $salary->basic_salary;
                $allowance = $salary->allowance;
                $deductions = $salary->deductions;
            }

            // Salary Calculation
            $workingDays = 30;
            $attendedDays = $presentDays + ($halfDays * 0.5);
            $attendancePercent = $workingDays > 0 ? ($attendedDays / $workingDays) : 0;

            $netSalary = ($basic + $allowance - $deductions) * $attendancePercent;

            return [
                'id' => $employee->id,
                'name' => $employee->name,
                'code' => $employee->code,
                'present_days' => $presentDays,
                'absent_days' => $absentDays,
                'leave_days' => $leaveDays,
                'half_days' => $halfDays,
                'basic_salary' => round($basic, 2),
                'allowance' => round($allowance, 2),
                'deductions' => round($deductions, 2),
                'net_salary' => round($netSalary, 2),
            ];
        });
    }
    public function salarycalculation(Request $request)
    {
        $month = (int) $request->input('month', Carbon::now()->month);
        $year = (int) $request->input('year', Carbon::now()->year);

        $employees = $this->calculateSalaryData($month, $year);

        return view('admin.hr.salary_report', compact('employees', 'month', 'year'));
    }



}

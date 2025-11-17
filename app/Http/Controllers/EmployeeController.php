<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Company;
use App\Models\Role;
use App\Models\Employee;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;


class EmployeeController extends Controller
{
      // List Employees page
    public function index()
    {
        return view('admin.employee');
    }

    // API endpoint for DataTable
    public function list()
    {
        $employees = Employee::with(['company', 'role'])->get(); // eager load relations
        return response()->json([
            'status' => true,
            'data' => $employees
        ]);
    }

    // Form Data for Add/Edit
    public function formData()
    {
        return response()->json([
            'status' => true,
            'data' => [
                'company' => Company::all(),
                'role' => Role::all(),
            ]
        ]);
    }

    // Add Employee
    public function add(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'company_id' => 'required|integer|exists:company,id',
            'mobile_number' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255|unique:employees,email',
            'role_id' => 'required|integer|exists:roles,id',
            'status' => 'required|integer',
            'kpi_target' => 'nullable|numeric',
            'reporting_manager' => 'nullable|string|max:255',
            'created_at' => 'nullable|date',
            'aadhar_pan_upload' => 'nullable|file|mimes:jpg,png,pdf',
            'password' => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => false, 'errors' => $validator->errors()]);
        }

        // ------------------- Generate Employee Code -------------------
        $lastEmployee = Employee::latest('id')->first();
        if ($lastEmployee && $lastEmployee->code) {
            $lastNumber = (int) str_replace('EMP-', '', $lastEmployee->code);
            $newCode = 'EMP-' . str_pad($lastNumber + 1, 3, '0', STR_PAD_LEFT);
        } else {
            $newCode = 'EMP-001';
        }

        $employee = Employee::create([
            'name' => $request->name,
            'company_id' => $request->company_id,
            'mobile_number' => $request->mobile_number,
            'email' => $request->email,
            'role_id' => $request->role_id,
            'status' => $request->status,
            'kpi_target' => $request->kpi_target,
            'reporting_manager' => $request->reporting_manager,
            'created_at' => $request->created_at ?? now(),
            'code' => $newCode,
            'password' => Hash::make($request->password),
            'aadhar_pan_upload' => $request->hasFile('aadhar_pan_upload')
                ? $request->file('aadhar_pan_upload')->store('public/employees')
                : null,
        ]);

        return response()->json(['status' => true, 'message' => 'Employee added successfully']);
    }



    // Edit Employee
    public function edit(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'id' => 'required|integer|exists:employees,id',
            'name' => 'nullable|string|max:255',
            'company_id' => 'nullable|integer|exists:company,id',
            'mobile_number' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255|unique:employees,email,' . $request->id,
            'role_id' => 'nullable|integer|exists:roles,id',
            'status' => 'nullable|integer',
            'kpi_target' => 'nullable|numeric',
            'reporting_manager' => 'nullable|string|max:255',
            'created_at' => 'nullable|date',
            'aadhar_pan_upload' => 'nullable|file|mimes:jpg,png,pdf',
             'password' => 'nullable',
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => false, 'errors' => $validator->errors()]);
        }

        $employee = Employee::findOrFail($request->id);

        $employee->fill($request->only([
            'name', 'company_id', 'mobile_number', 'email',
            'role_id', 'status', 'kpi_target', 'reporting_manager', 'created_at'
        ]));

        if ($request->hasFile('aadhar_pan_upload')) {
            if ($employee->aadhar_pan_upload) {
                Storage::delete($employee->aadhar_pan_upload);
            }
            $employee->aadhar_pan_upload = $request->file('aadhar_pan_upload')->store('public/employees');
        }
          // Only update password if provided
        if (!empty($request['password'])) {
            $employee->password = Hash::make($request['password']);
        }
        $employee->save();

        return response()->json(['status' => true, 'message' => 'Employee updated successfully']);
    }

    // Delete Employee
    public function delete(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'id' => 'required|integer|exists:employees,id',
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => false, 'errors' => $validator->errors()]);
        }

        $employee = Employee::findOrFail($request->id);

        if ($employee->aadhar_pan_upload) {
            Storage::delete($employee->aadhar_pan_upload);
        }

        $employee->delete();

        return response()->json(['status' => true, 'message' => 'Employee deleted successfully']);
    }
}

<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\InstallationAssignment;
use App\Models\Customer;
use App\Models\Product;
use App\Models\Employee;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Exception;

class InstallationController extends Controller
{
    public function index()
    {
        try {
            $customers = \App\Models\Customer::all();
            $technicians = \App\Models\Employee::where('role_id', 4)->get();

            return view('admin.installation', compact('customers', 'technicians'));
        } catch (Exception $e) {
            return back()->with('error', 'Error loading installation page: ' . $e->getMessage());
        }
    }

    public function store(Request $request)
    {
        try {
            $request->validate([
                'customer_id' => 'required|exists:customer,id',
                'technician_id' => 'required|exists:employees,id',
                'product_id' => 'required|exists:products,id',
                'scheduled_at' => 'nullable|date',
                'notes' => 'nullable|string',
            ]);

            $customer = Customer::find($request->customer_id);
            $technician = Employee::find($request->technician_id);
            $product = Product::find($request->product_id);

            InstallationAssignment::create([
                'customer_id' => $customer->id,
                'employee_id' => $technician->id,
                'product_id' => $product->id,
                'assigned_by' => Auth::id(),
                'job_number' => 'JOB-' . strtoupper(Str::random(8)),
                'status' => 'pending',
                'scheduled_at' => $request->scheduled_at,
                'notes' => $request->notes,
            ]);

            return response()->json(['success' => true, 'message' => 'Installation assignment created successfully.']);
        } catch (Exception $e) {
            return response()->json(['success' => false, 'message' => 'Error creating assignment: ' . $e->getMessage()]);
        }
    }

    public function update(Request $request, $id)
    {
        try {
            $request->validate([
                'customer_id' => 'required|exists:customer,id',
                'employee_id' => 'required|exists:employees,id',
                'product_id' => 'required|exists:products,id',
                'status' => ['required', Rule::in(['pending', 'in_progress', 'completed', 'cancelled'])],
                'scheduled_at' => 'nullable|date',
                'notes' => 'nullable|string',
            ]);

            $assignment = InstallationAssignment::findOrFail($id);
            $assignment->update($request->all());

            return response()->json(['success' => true, 'message' => 'Assignment updated successfully.']);
        } catch (Exception $e) {
            return response()->json(['success' => false, 'message' => 'Error updating assignment: ' . $e->getMessage()]);
        }
    }

    public function delete($id)
    {
        try {
            $assignment = InstallationAssignment::findOrFail($id);
            $assignment->delete();

            return response()->json(['success' => true, 'message' => 'Assignment deleted successfully.']);
        } catch (Exception $e) {
            return response()->json(['success' => false, 'message' => 'Error deleting assignment: ' . $e->getMessage()]);
        }
    }

    public function show($id)
    {
        try {
            $assignment = InstallationAssignment::with(['customer', 'technician', 'assigner','product'])->findOrFail($id);
            return response()->json(['success' => true, 'data' => $assignment]);
        } catch (Exception $e) {
            return response()->json(['success' => false, 'message' => 'Error loading details: ' . $e->getMessage()]);
        }
    }
    public function formdata()
    {
        try {
            $assignment = InstallationAssignment::with(['customer', 'employee', 'assigner','product'])->get();;
            return response()->json(['success' => true, 'data' => $assignment]);
        } catch (Exception $e) {
            return response()->json(['success' => false, 'message' => 'Error loading details: ' . $e->getMessage()]);
        }
    }




}

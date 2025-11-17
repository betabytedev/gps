<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Customer;
use App\Models\Company;
use App\Models\Product;
use App\Models\Employee;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Exception;

class CustomerController extends Controller
{
    // List Customers page
    public function index()
    {
        return view('admin.customer');
    }

    // API endpoint for DataTable
    public function list()
    {
        try {
            $customers = Customer::with(['company', 'employee'])->get();
            return response()->json(['status' => true, 'data' => $customers]);
        } catch (Exception $e) {
            return response()->json(['status' => false, 'message' => 'Error fetching customers', 'error' => $e->getMessage()]);
        }
    }

    // Form Data for Add/Edit
    public function formData()
    {
        try {
            return response()->json([
                'status' => true,
                'data' => [
                    'companies' => Company::select('id', 'name')->get(),
                    'employees' => Employee::select('id', 'name')->get(),
                ]
            ]);
        } catch (Exception $e) {
            return response()->json(['status' => false, 'message' => 'Error loading form data', 'error' => $e->getMessage()]);
        }
    }

    // Add Customer
    public function add(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'name' => 'required|string|max:255',
                'mobile' => 'required|string|max:15',
                'email' => 'nullable|email|max:255|unique:customer,email',
                'address' => 'nullable|string|max:500',
                'gst' => 'nullable|string|max:50',
                'pancard' => 'nullable|string|max:50',
                'company_id' => 'required|integer|exists:company,id',
                'employee_id' => 'nullable|integer|exists:employees,id',
                'status' => 'required|integer',
            ]);

            if ($validator->fails()) {
                return response()->json(['status' => false, 'errors' => $validator->errors()]);
            }

 
            // Create Customer
            $customer = Customer::create([
                'name' => $request->name,
                'mobile' => $request->mobile,
                'email' => $request->email,
                'address' => $request->address,
                'gst' => $request->gst,
                'pancard' => $request->pancard,
                'company_id' => $request->company_id,
                'employee_id' => $request->employee_id,
                'status' => $request->status,
            ]);

            return response()->json(['status' => true, 'message' => 'Customer added successfully']);
        } catch (Exception $e) {
            return response()->json(['status' => false, 'message' => 'Error adding customer', 'error' => $e->getMessage()]);
        }
    }

    // Edit Customer
    public function edit(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'id' => 'required|integer|exists:customer,id',
                'name' => 'nullable|string|max:255',
                'mobile' => 'nullable|string|max:15',
                'email' => 'nullable|email|max:255|unique:customer,email,' . $request->id,
                'address' => 'nullable|string|max:500',
                'gst' => 'nullable|string|max:50',
                'pancard' => 'nullable|string|max:50',
                'company_id' => 'nullable|integer|exists:company,id',
                'employee_id' => 'nullable|integer|exists:employees,id',
                'status' => 'nullable|integer',
            ]);

            if ($validator->fails()) {
                return response()->json(['status' => false, 'errors' => $validator->errors()]);
            }

            $customer = Customer::findOrFail($request->id);

            $customer->fill($request->only([
                'name',
                'mobile',
                'email',
                'address',
                'gst',
                'pancard',
                'company_id',
                'employee_id',
                'status'
            ]));

            $customer->save();

            return response()->json(['status' => true, 'message' => 'Customer updated successfully']);
        } catch (Exception $e) {
            return response()->json(['status' => false, 'message' => 'Error updating customer', 'error' => $e->getMessage()]);
        }
    }

    // Delete Customer
    public function delete(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'id' => 'required|integer|exists:customer,id',
            ]);

            if ($validator->fails()) {
                return response()->json(['status' => false, 'errors' => $validator->errors()]);
            }

            $customer = Customer::findOrFail($request->id);
            $customer->delete();

            return response()->json(['status' => true, 'message' => 'Customer deleted successfully']);
        } catch (Exception $e) {
            return response()->json(['status' => false, 'message' => 'Error deleting customer', 'error' => $e->getMessage()]);
        }
    }
    public function customerDropdownData(Request $request)
{

    try {
        $customer_id = $request->customer_id;

        if (!$customer_id) {
            return response()->json([

                'products' => [],
            ]);
        }

        $products = Product::where('customer_id', $customer_id)->get(['id', 'name']);
        // $vehicles = Vehicle::where('customer_id', $customer_id)->get(['id', 'name']);
        // $sims = Sim::where('customer_id', $customer_id)->get(['id', 'sim_number']);

        return response()->json([
            // 'vehicles' => $vehicles,
            // 'sims' => $sims,
            'products' => $products,
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'Error loading details: ' . $e->getMessage()
        ]);
    }
}
}

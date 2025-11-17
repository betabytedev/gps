<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Company;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\CompaniesImport;
use App\Exports\CompaniesExport;

class CompanyController extends Controller
{
    public function Index(){
         return view('admin.company');
    }

    /**
     * Fetch all companies for listing.
     */
    public function list()
    {
        try {
            $companies = Company::orderByDesc('id')->get();

            // Add extra computed fields
            foreach ($companies as $c) {
                $c->new_name = $c->name;
            }

            return response()->json([
                'status' => true,
                'data' => $companies
            ]);
        } catch (\Exception $e) {
            return response()->json(['status' => false, 'message' => $e->getMessage()]);
        }
    }

    /**
     * Store new company.
     */
    public function add(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name'             => 'required|string|max:255',
            'type'             => 'required|string|max:100',
            'address'          => 'nullable|string|max:255',
            'pincode'          => 'nullable|string|max:10',
            'person_name'      => 'nullable|string|max:255',
            'contact_number'   => 'nullable|string|max:15',
            'parent_id'        => 'nullable|integer',
            'account_holder_name' => 'nullable|string|max:255',
            'account_number'   => 'nullable|string|max:50',
            'bank_name'        => 'nullable|string|max:255',
            'ifsc_code'        => 'nullable|string|max:50',
            'branch_name'      => 'nullable|string|max:255',
            'status'           => 'required|string|max:50',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'errors' => $validator->errors(),
            ]);
        }

        try {
            $companyData = $request->only([
                'name', 'type', 'address', 'pincode', 'person_name', 'contact_number',
                'parent_id', 'account_holder_name', 'account_number', 'bank_name',
                'ifsc_code', 'branch_name', 'status'
            ]);
            Company::create($companyData);

            return response()->json([
                'status' => true,
                'message' => 'Company added successfully',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => $e->getMessage(),
            ]);
        }
    }

    /**
     * Update company.
     */
    public function edit(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'id'               => 'required|integer|exists:company,id',
            'name'             => 'required|string|max:255',
            'type'             => 'required|string|max:100',
            'address'          => 'nullable|string|max:255',
            'pincode'          => 'nullable|string|max:10',
            'person_name'      => 'nullable|string|max:255',
            'contact_number'   => 'nullable|string|max:15',
            'parent_id'        => 'nullable|integer',
            'account_holder_name' => 'nullable|string|max:255',
            'account_number'   => 'nullable|string|max:50',
            'bank_name'        => 'nullable|string|max:255',
            'ifsc_code'        => 'nullable|string|max:50',
            'branch_name'      => 'nullable|string|max:255',
            'status'           => 'required|string|max:50',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'errors' => $validator->errors(),
            ]);
        }

        try {
            $company = Company::find($request->id);
            $companyData = $request->only([
                'name', 'type', 'address', 'pincode', 'person_name', 'contact_number',
                'parent_id', 'account_holder_name', 'account_number', 'bank_name',
                'ifsc_code', 'branch_name', 'status'
            ]);
            $company->update($companyData);

            return response()->json([
                'status' => true,
                'message' => 'Company updated successfully',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => $e->getMessage(),
            ]);
        }
    }

    /**
     * Delete company.
     */
    public function delete(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'id' => 'required|integer|exists:company,id',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'errors' => $validator->errors(),
            ]);
        }

        try {
            Company::where('id', $request->id)->delete();

            return response()->json([
                'status' => true,
                'message' => 'Company deleted successfully',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => $e->getMessage(),
            ]);
        }
    }
 // Bulk upload companies via AJAX
    public function bulkUpload(Request $request)
    {
        $request->validate([
            'file' => 'required|mimetypes:text/plain,text/csv,application/vnd.ms-excel,application/csv,application/octet-stream'

        ]);

        try {
            Excel::import(new CompaniesImport, $request->file('file'));
            return response()->json([
                'status' => 'success',
                'message' => 'Companies uploaded successfully.'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Error uploading file: ' . $e->getMessage()
            ], 500);
        }
    }

    // Download sample CSV via AJAX
    public function downloadSample()
    {
        try {
            $columns = [
                'Company Name', 'Type', 'Address', 'Pin Code', 'Person Name',
                'Contact Number', 'Account Holder Name',
                'Account Number', 'Bank Name', 'IFSC Code', 'Branch Name', 'Status'
            ];

            $callback = function() use ($columns) {
                $file = fopen('php://output', 'w');
                fputcsv($file, $columns);
                fclose($file);
            };

            return response()->stream($callback, 200, [
                'Content-Type' => 'text/csv',
                'Content-Disposition' => 'attachment; filename="sample_companies.csv"',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Error generating sample CSV: ' . $e->getMessage()
            ], 500);
        }
    }
}


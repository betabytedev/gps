<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CRMAccount as Account;
use Illuminate\Support\Facades\Validator;
use Exception;

class AccountController extends Controller
{
     // Fetch form data (like status options)
    public function formData()
    {
        try {
            return response()->json([
                'status' => true,
                'data' => [
                    'status' => config('admin.account.status') // Example: [1 => 'Active', 0 => 'Inactive']
                ]
            ]);
        } catch (Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'Failed to load form data.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    // List all accounts
    public function list()
    {
        try {
            $data = Account::withCount(['contacts', 'deals'])->orderBy('id', 'desc')->get();
            return response()->json(['status' => true, 'data' => $data]);
        } catch (Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'Failed to fetch accounts.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    // Add new account
    public function add(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'name' => 'required|string|max:255',
                'phone' => 'nullable|string|max:20',
                'website' => 'nullable|url|max:255',
                'status' => 'required|in:0,1',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'status' => false,
                    'errors' => $validator->errors()
                ], 422);
            }

            $account = Account::create($request->only(['name', 'phone', 'website', 'status', 'created_at']));
            return response()->json(['status' => true, 'message' => 'Account added successfully!', 'data' => $account]);

        } catch (Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'Failed to add account.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    // Edit account
    public function edit(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'id' => 'required|exists:crm_accounts,id',
                'name' => 'required|string|max:255',
                'phone' => 'nullable|string|max:20',
                'website' => 'nullable|url|max:255',
                'status' => 'required|in:0,1',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'status' => false,
                    'errors' => $validator->errors()
                ], 422);
            }

            $account = Account::findOrFail($request->id);
            $account->update($request->only(['name', 'phone', 'website', 'status', 'created_at']));

            return response()->json(['status' => true, 'message' => 'Account updated successfully!']);

        } catch (Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'Failed to update account.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    // Delete account
    public function delete(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'id' => 'required|exists:accounts,id',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'status' => false,
                    'errors' => $validator->errors()
                ], 422);
            }

            $account = Account::findOrFail($request->id);
            $account->delete();

            return response()->json(['status' => true, 'message' => 'Account deleted successfully!']);

        } catch (Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'Failed to delete account.',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}

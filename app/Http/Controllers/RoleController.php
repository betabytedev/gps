<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Role;
use Illuminate\Support\Facades\Validator;
use Exception;

class RoleController extends Controller
{
    public function index()
    {
        return view('admin.roles'); // Blade file
    }

    public function fetch()
    {
        try {
            $roles = Role::orderBy('id', 'desc')->get();
            return response()->json(['status' => true, 'data' => $roles]);
        } catch (Exception $e) {
            return response()->json(['status' => false, 'message' => $e->getMessage()]);
        }
    }

    public function store(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'name' => 'required|string|max:255|unique:roles,name',
            ]);

            if ($validator->fails()) {
                return response()->json(['status' => false, 'errors' => $validator->errors()]);
            }

            Role::create($validator->validated());
            return response()->json(['status' => true, 'message' => 'Role added successfully.']);
        } catch (Exception $e) {
            return response()->json(['status' => false, 'message' => 'Failed to add role: ' . $e->getMessage()]);
        }
    }

    public function update(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'id' => 'required|exists:roles,id',
                'name' => 'required|string|max:255|unique:roles,name,' . $request->id,
            ]);

            if ($validator->fails()) {
                return response()->json(['status' => false, 'errors' => $validator->errors()]);
            }

            $role = Role::find($request->id);
            $role->update($validator->validated());

            return response()->json(['status' => true, 'message' => 'Role updated successfully.']);
        } catch (Exception $e) {
            return response()->json(['status' => false, 'message' => 'Failed to update role: ' . $e->getMessage()]);
        }
    }

    public function destroy(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'id' => 'required|exists:roles,id',
            ]);

            if ($validator->fails()) {
                return response()->json(['status' => false, 'errors' => $validator->errors()]);
            }

            Role::find($request->id)->delete();
            return response()->json(['status' => true, 'message' => 'Role deleted successfully.']);
        } catch (Exception $e) {
            return response()->json(['status' => false, 'message' => 'Failed to delete role: ' . $e->getMessage()]);
        }
    }
}

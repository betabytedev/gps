<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Permission;
use App\Models\Role;
class PermissionController extends Controller
{
      public function index()
    {
        $permissions = Permission::all();
        $roles = Role::all();
        return view('admin.permissions', compact('permissions', 'roles'));
    }

    // Update permissions for roles
    public function updateRoles(Request $request)
    {
        $permissions = Permission::all();

        foreach ($permissions as $permission) {
            // Get selected role IDs for this permission from request, default empty array
            $roleIds = $request->input('roles_' . $permission->id, []);

            // Convert strings to integers
            $roleIds = array_map('intval', $roleIds);

            // Convert to JSON string for database like [1,2,3]
            $permission->role_ids = json_encode($roleIds);

            // Save to database
            $permission->save();
        }

        return response()->json([
            'success' => true,
            'message' => 'Permissions updated successfully'
        ]);
    }

}

<?php
namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProfileController extends Controller
{
    // Show profile page
    public function index()
    {
        $employee = Auth::guard('employee')->user();
        return view('admin.profile', compact('employee'));
    }

    // Update profile
    public function update(Request $request)
    {
        $employee = Auth::guard('employee')->user();

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:employees,email,' . $employee->id,
            'password' => 'nullable|string|min:6|confirmed',
        ]);

        $employee->name = $request->name;
        $employee->email = $request->email;

        if ($request->password) {
            $employee->password = bcrypt($request->password);
        }

        $employee->save();

        return response()->json([
            'status' => 'success',
            'message' => 'Profile updated successfully!'
        ]);
    }
}

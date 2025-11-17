<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CustomerCategory;

class CustomerCategoryController extends Controller
{
    // Show main page
    public function index()
    {
        return view('admin.customer.category'); // adjust if your Blade is in another folder
    }

    // Get listing for DataTable
    public function list()
    {
        $categories = CustomerCategory::orderBy('created_at', 'desc')->get();
        return response()->json([
            'status' => true,
            'data' => $categories
        ]);
    }

    // Get form data (e.g., parent categories, status options)
    public function formData()
    {
        $categories = CustomerCategory::all();
        $status = [
            1 => 'Active',
            0 => 'Inactive',
        ];

        return response()->json([
            'status' => true,
            'data' => [
                'category' => $categories,
                'status' => $status
            ]
        ]);
    }

    // Add new category
    public function add(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $category = new CustomerCategory();
        $category->category_name = $request->name;
        $category->status = $request->status ?? 1;
        $category->save();

        return response()->json(['status' => true, 'message' => 'Category added successfully']);
    }

    // Edit existing category
    public function edit(Request $request)
    {
        $request->validate([
            'id' => 'required|exists:product_category,id',
            'name' => 'required|string|max:255',
        ]);

        $category = CustomerCategory::findOrFail($request->id);
        $category->category_name = $request->name;
        $category->status = $request->status ?? 1;
        $category->save();

        return response()->json(['status' => true, 'message' => 'Category updated successfully']);
    }

    // Delete category
    public function delete(Request $request)
    {
        $request->validate([
            'id' => 'required|exists:product_category,id',
        ]);

        CustomerCategory::destroy($request->id);

        return response()->json(['status' => true, 'message' => 'Category deleted successfully']);
    }
}

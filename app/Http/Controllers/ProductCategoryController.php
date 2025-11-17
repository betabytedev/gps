<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ProductCategory;

class ProductCategoryController extends Controller
{
    // Show main page
    public function index()
    {
        return view('admin.product.category'); // adjust if your Blade is in another folder
    }

    // Get listing for DataTable
    public function list()
    {
        $categories = ProductCategory::orderBy('created_at', 'desc')->get();
        return response()->json([
            'status' => true,
            'data' => $categories
        ]);
    }

    // Get form data (e.g., parent categories, status options)
    public function formData()
    {
        $categories = ProductCategory::all();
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

        $category = new ProductCategory();
        $category->name = $request->name;
        $category->parent_id = $request->parent_id ?: null;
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

        $category = ProductCategory::findOrFail($request->id);
        $category->name = $request->name;
        $category->parent_id = $request->parent_id ?: null;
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

        ProductCategory::destroy($request->id);

        return response()->json(['status' => true, 'message' => 'Category deleted successfully']);
    }
}

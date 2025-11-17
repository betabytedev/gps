<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Customer;
use App\Models\Vehicle;
use App\Models\ProductCategory;
use App\Models\Sim;
use Illuminate\Support\Facades\Validator;
use Exception;

class ProductController extends Controller
{
    // Show product page
    public function index()
    {
        return view('admin.product'); // Blade file path
    }
    // Fetch dropdown data for products (customers, vehicles, sims, categories)
    public function formdata()
    {
        try {
            $customers = Customer::select('id', 'name')->get();
            $vehicles = Vehicle::select('id', 'vehicle_number')->get();
            $categories = ProductCategory::select('id', 'name')->get();
            $sims = Sim::select('id', 'imei_number')->get();

            return response()->json([
                'status' => true,
                'data' => [
                    'customers' => $customers,
                    'vehicles' => $vehicles,
                    'categories' => $categories,
                    'sims' => $sims
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json(['status' => false, 'message' => 'Failed to fetch dropdown data', 'error' => $e->getMessage()]);
        }
    }


    // Return product list
    public function list()
    {
        try {
            $products = Product::with(['customer', 'vehicle', 'category', 'sim'])->orderBy('updated_at', 'desc')->get();

            
            return response()->json([
                'status' => true,
                'data' => $products
            ]);
        } catch (Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'Failed to fetch product list',
                'error' => $e->getMessage()
            ]);
        }
    }

    // Add product
    public function add(Request $request)
    {
        try {
            $name = $request->input('name');
            $code = $request->input('code');
            $customer_id = $request->input('customer_id');
            $vehicle_id = $request->input('vehicle_id');
            $category_id = $request->input('category_id');
            $sim_id = $request->input('sim_id');
            $price = $request->input('price');
            $tax = $request->input('tax');
            $discount = $request->input('discount');
            $status = $request->input('status');

            $validator = Validator::make([
                'name' => $name,
                'code' => $code,
                'category_id' => $category_id,
                'status' => $status,
                'price' => $price,
                'tax' => $tax,
                'discount' => $discount,
            ], [
                'name' => 'required|string|max:255',
                'code' => 'required|string|max:50|unique:products,code',
                // 'customer_id' => 'required|exists:customer,id',
                // 'vehicle_id' => 'required|exists:vehicles,id',
                'category_id' => 'required|exists:product_category,id',
                // 'sim_id' => 'required|exists:sim,id',
                'status' => 'required',
                'price' => 'required|numeric',
                'tax' => 'required|numeric',
                'discount' => 'required|numeric',
            ]);

            if ($validator->fails()) {
                return response()->json(['status' => false, 'errors' => $validator->errors()]);
            }

            $product = Product::create([
                'name' => $name,
                'code' => $code,
                'category_id' => $category_id,
                'status' => $status,
                'price' => $price,
                'tax' => $tax,
                'discount' => $discount,
            ]);

            return response()->json(['status' => true, 'message' => 'Added successfully']);
        } catch (Exception $e) {
            return response()->json(['status' => false, 'message' => 'Failed to add product', 'error' => $e->getMessage()]);
        }
    }


    // Edit product
    public function edit(Request $request)
    {
        try {
            $id = $request->input('id');
            $name = $request->input('name');
            $code = $request->input('code');
            $category_id = $request->input('category_id');
            $status = $request->input('status');
            $price = $request->input('price');
            $tax = $request->input('tax');
            $discount = $request->input('discount');

            if (!$id) return response()->json(['status' => false, 'message' => 'Product ID is required']);

            $product = Product::find($id);
            if (!$product) return response()->json(['status' => false, 'message' => 'Product not found']);

            $validator = Validator::make([
                'name' => $name,
                'code' => $code,
                'category_id' => $category_id,
                'status' => $status,
                'price' => $price,
                'tax' => $tax,
                'discount' => $discount,
            ], [
                'name' => 'required|string|max:255',
                'code' => 'required|string|max:50|unique:products,code,' . $product->id,
                'customer_id' => 'required|exists:customer,id',
                'vehicle_id' => 'required|exists:vehicles,id',
                'category_id' => 'required|exists:product_category,id',
                'sim_id' => 'required|exists:sim,id',
                'status' => 'required',
                'price' => 'required|numeric',
                'tax' => 'required|numeric',
                'discount' => 'required|numeric',
            ]);

            if ($validator->fails()) return response()->json(['status' => false, 'errors' => $validator->errors()]);

            $product->update([
                'name' => $name,
                'code' => $code,
                'category_id' => $category_id,
                'price' => $price,
                'tax' => $tax,
                'discount' => $discount,
                'status' => $status,
            ]);

            return response()->json(['status' => true, 'message' => "Updated successfully"]);
        } catch (Exception $e) {
            return response()->json(['status' => false, 'message' => 'Failed to update product', 'error' => $e->getMessage()]);
        }
    }

    // Delete product
    public function delete(Request $request)
    {
        try {
            $productId = $request->input('product.id');
            $product = Product::find($productId);
            if (!$product) return response()->json(['status' => false, 'message' => 'Product not found']);

            $product->delete();
            return response()->json(['status' => true, 'message' => 'Product deleted successfully']);
        } catch (Exception $e) {
            return response()->json(['status' => false, 'message' => 'Failed to delete product', 'error' => $e->getMessage()]);
        }
    }
}

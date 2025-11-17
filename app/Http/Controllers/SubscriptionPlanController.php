<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SubscriptionPlan;
use Illuminate\Support\Facades\Validator;
use Exception;

class SubscriptionPlanController extends Controller
{
    public function index()
    {
        return view('admin.subscription');
    }

    public function fetch()
    {
        try {
            $plans = SubscriptionPlan::orderBy('id', 'desc')->get();
            return response()->json(['status' => true, 'data' => $plans]);
        } catch (Exception $e) {
            return response()->json(['status' => false, 'message' => $e->getMessage()]);
        }
    }

    public function store(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'name' => 'required|string|max:255',
                'description' => 'nullable|string',
                'price' => 'required|numeric|min:0',
                'duration' => 'required|integer|min:1',
                'currency' => 'required|string|max:10',
                'status' => 'required|boolean',
            ]);

            if ($validator->fails()) {
                return response()->json(['status' => false, 'errors' => $validator->errors()]);
            }

            SubscriptionPlan::create($validator->validated());
            return response()->json(['status' => true, 'message' => 'Subscription plan added successfully.']);
        } catch (Exception $e) {
            return response()->json(['status' => false, 'message' => 'Failed to add plan: ' . $e->getMessage()]);
        }
    }

    public function update(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'id' => 'required|exists:subscription_plans,id',
                'name' => 'required|string|max:255',
                'description' => 'nullable|string',
                'price' => 'required|numeric|min:0',
                'duration' => 'required|integer|min:1',
                'currency' => 'required|string|max:10',
                'status' => 'required|boolean',
            ]);

            if ($validator->fails()) {
                return response()->json(['status' => false, 'errors' => $validator->errors()]);
            }

            $plan = SubscriptionPlan::find($request->id);
            $plan->update($validator->validated());

            return response()->json(['status' => true, 'message' => 'Subscription plan updated successfully.']);
        } catch (Exception $e) {
            return response()->json(['status' => false, 'message' => 'Failed to update plan: ' . $e->getMessage()]);
        }
    }

    public function destroy(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'id' => 'required|exists:subscription_plans,id',
            ]);

            if ($validator->fails()) {
                return response()->json(['status' => false, 'errors' => $validator->errors()]);
            }

            SubscriptionPlan::find($request->id)->delete();
            return response()->json(['status' => true, 'message' => 'Subscription plan deleted successfully.']);
        } catch (Exception $e) {
            return response()->json(['status' => false, 'message' => 'Failed to delete plan: ' . $e->getMessage()]);
        }
    }
}

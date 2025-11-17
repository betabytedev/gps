<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Vehicle;
use Illuminate\Support\Facades\Validator;
use Exception;

class VehicleController extends Controller
{
    // Show vehicle page
    public function index()
    {
        return view('admin.vehicle'); // Blade file path
    }

    // Return vehicle list for DataTable
    public function list()
    {
        try {
            $vehicles = Vehicle::orderBy('updated_at', 'desc')->get();

            return response()->json([
                'status' => true,
                'data' => $vehicles
            ]);
        } catch (Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'Failed to fetch vehicle list',
                'error' => $e->getMessage()
            ]);
        }
    }

    // Add new vehicle
    public function add(Request $request)
    {
        try {
            $data = $request->input('vehicle');

            $validator = Validator::make($data, [
                'vehicle_number' => 'required|string|max:50',
                'vehicle_type'   => 'required',
                'rc_number'      => 'required|string|max:50|unique:vehicles,rc_number',
                'fuel_type'      => 'required',
                'status'         => 'required',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'status' => false,
                    'errors' => $validator->errors()
                ]);
            }

            $vehicle = Vehicle::create($data);

            return response()->json([
                'status' => true,
                'data' => $vehicle
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'Failed to add vehicle',
                'error' => $e->getMessage()
            ]);
        }
    }


    // Edit vehicle
    public function edit(Request $request)
    {
        try {
            $data = $request->input('vehicle');

            if (!isset($data['id'])) {
                return response()->json([
                    'status' => false,
                    'message' => 'Vehicle ID is required'
                ]);
            }

            $vehicle = Vehicle::find($data['id']);
            if (!$vehicle) {
                return response()->json([
                    'status' => false,
                    'message' => 'Vehicle not found'
                ]);
            }

            $validator = Validator::make($data, [
                'vehicle_number' => 'required|string|max:50',
                'vehicle_type'   => 'required',
                'rc_number'      => 'required|string|max:50|unique:vehicles,rc_number,' . $vehicle->id,
                'fuel_type'      => 'required',
                'status'         => 'required',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'status' => false,
                    'errors' => $validator->errors()
                ]);
            }

            $vehicle->update($data);

            return response()->json([
                'status' => true,
                'data' => $vehicle
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'Failed to update vehicle',
                'error' => $e->getMessage()
            ]);
        }
    }


    // Delete vehicle
    public function delete(Request $request)
    {
        try {
            $vehicleId = $request->input('vehicle.id');

            $vehicle = Vehicle::find($vehicleId);
            if (!$vehicle) {
                return response()->json([
                    'status' => false,
                    'message' => 'Vehicle not found'
                ]);
            }

            $vehicle->delete();

            return response()->json([
                'status' => true,
                'message' => 'Vehicle deleted successfully'
            ]);
        } catch (Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'Failed to delete vehicle',
                'error' => $e->getMessage()
            ]);
        }
    }
}

<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Sim;
use App\Models\Product;
use Illuminate\Support\Facades\Validator;

class SimController extends Controller
{
    public function index()
    {
        return view('admin.sim');
    }

    public function list()
    {
        $data = Sim::orderBy('id', 'desc')->get();
        return response()->json(['status' => true, 'data' => $data]);
    }

    public function add(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'sim_number' => 'required|unique:sim,sim_number',
            'operator_name' => 'required',
            'imei_number' => 'required',
            'activation_date' => 'required|date',
            'expiry_date' => 'required|date',
            'status' => 'required'
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => false, 'message' => $validator->errors()->first()]);
        }

        Sim::create($request->all());
        return response()->json(['status' => true, 'message' => 'SIM Added Successfully']);
    }

    public function edit(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'id' => 'required|exists:sim,id',
            'sim_number' => 'required',
            'operator_name' => 'required',
            'imei_number' => 'required',
            'activation_date' => 'required|date',
            'expiry_date' => 'required|date',
            'status' => 'required'
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => false, 'message' => $validator->errors()->first()]);
        }

        $sim = Sim::find($request->id);
        $sim->update($request->all());

        return response()->json(['status' => true, 'message' => 'SIM Updated Successfully']);
    }

    public function delete(Request $request)
    {
        $sim = Sim::find($request->id);
        if (!$sim) {
            return response()->json(['status' => false, 'message' => 'SIM Not Found']);
        }

        $sim->delete();
        return response()->json(['status' => true, 'message' => 'SIM Deleted Successfully']);
    }
}

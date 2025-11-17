<?php namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Appraisal;
use Illuminate\Http\Request;

class AppraisalController extends Controller
{
    public function index()
    {
        try {
            return view('admin.hr.appraisal');
        } catch (\Exception $e) {
            return response()->json(['status' => 'error', 'message' => 'Failed to load page: ' . $e->getMessage()], 500);
        }
    }

    public function formdata()
    {
        try {
            $appraisals = Appraisal::with('employee')->latest()->get();
            return response()->json(['status' => 'success', 'data' => $appraisals]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'error', 'message' => 'Failed to fetch data: ' . $e->getMessage()], 500);
        }
    }

    public function store(Request $request)
    {
        $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'title' => 'required|string|max:255',
            'notes' => 'nullable|string',
            'rating' => 'nullable|in:Excellent,Good,Average,Poor',
            'appraisal_date' => 'required|date',
        ]);

        try {
            $appraisal = Appraisal::create($request->all());
            return response()->json(['status' => 'success', 'message' => 'Appraisal added successfully', 'data' => $appraisal]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'error', 'message' => 'Something went wrong: '.$e->getMessage()], 500);
        }
    }

    public function edit(Appraisal $appraisal)
    {
        try {
            return response()->json(['status' => 'success', 'data' => $appraisal]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'error', 'message' => 'Failed to fetch appraisal: ' . $e->getMessage()], 500);
        }
    }

    public function update(Request $request, Appraisal $appraisal)
    {
        $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'title' => 'required|string|max:255',
            'notes' => 'nullable|string',
            'rating' => 'nullable|in:Excellent,Good,Average,Poor',
            'appraisal_date' => 'required|date',
        ]);

        try {
            $appraisal->update($request->all());
            return response()->json(['status' => 'success', 'message' => 'Appraisal updated successfully', 'data' => $appraisal]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'error', 'message' => 'Something went wrong: '.$e->getMessage()], 500);
        }
    }

    public function destroy(Appraisal $appraisal)
    {
        try {
            $appraisal->delete();
            return response()->json(['status' => 'success', 'message' => 'Appraisal deleted successfully']);
        } catch (\Exception $e) {
            return response()->json(['status' => 'error', 'message' => 'Something went wrong: '.$e->getMessage()], 500);
        }
    }
}

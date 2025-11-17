<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CRMDeal;
use App\Models\CRMAccount;
use App\Models\CRMContact;
use App\Models\LeadStage;

class DealController extends Controller
{

    // Return JSON for listing
    public function list()
    {
        $deals = CRMDeal::with(['account','contact','stage'])->orderByDesc('id')->get();

        return response()->json(['status' => true, 'data' => $deals]);
    }

    // Return JSON for form dropdowns
    public function formData()
    {
        return response()->json([
            'accounts' => CRMAccount::all(),
            'contacts' => CRMContact::all(),
            'stages' => LeadStage::all(),
        ]);
    }

    // Add new deal
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'account_id' => 'required|exists:accounts,id',
            'contact_id' => 'nullable|exists:contacts,id',
            'stage_id' => 'required|exists:stages,id',
            'amount' => 'nullable|numeric',
            'close_date' => 'nullable|date',
        ]);

        CRMDeal::create($request->all());

        return response()->json(['status' => true]);
    }

    // Update deal
    public function update(Request $request)
    {
        $request->validate([
            'id' => 'required|exists:deals,id',
            'name' => 'required|string|max:255',
            'account_id' => 'required|exists:accounts,id',
            'contact_id' => 'nullable|exists:contacts,id',
            'stage_id' => 'required|exists:stages,id',
            'amount' => 'nullable|numeric',
            'close_date' => 'nullable|date',
        ]);

        $deal = CRMDeal::findOrFail($request->id);
        $deal->update($request->all());

        return response()->json(['status' => true]);
    }

    // Delete deal
    public function destroy(Request $request)
    {
        $request->validate(['id' => 'required|exists:deals,id']);
        CRMDeal::destroy($request->id);

        return response()->json(['status' => true]);
    }
}

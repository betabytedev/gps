<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\GroupMaster;
use Illuminate\Http\Request;


use App\Models\LedgerMaster as Ledger;
use Illuminate\Support\Facades\Validator ;
use Exception;
use Illuminate\Support\Facades\Session;
class LedgerMaster extends Controller
{

    public function Index(){
        $data['groups'] = GroupMaster::whereNotIn('groupCode',['C002','SHAM001','LONM001'])
            ->orderBy('id', 'ASC')
            ->where('status','Active')
            ->get();
        $data['ledgers'] = Ledger::orderBy('serialNo', 'ASC')->where('status','1')->get();
        return view('admin.ledger.index',$data);
    }

        private function generateLedgerCode(){
        $lastEmp = Ledger::orderBy('id', 'desc')->first();
        $lastId = $lastEmp ? $lastEmp->id : 0;

        do {
            $lastId++;
            $code = 'LDR' . str_pad($lastId, 3, '0', STR_PAD_LEFT);
        } while (Ledger::where('ledgerCode', $code)->exists());
        return $code;
    }

    public function Add(Request $post){
        try {
            $rules = array(
                "groups" => "required|exists:group_master,groupCode",
                "ledger_name" => "required|unique:ledger_master,name",
                "opening_amount" => "nullable|numeric",
                "type" => "required",
                "status" => "required",
            );

            $validator = Validator::make($post->all(), $rules);

            if ($validator->fails()) {
                return response()->json(['status' => false,'errors' => $validator->errors()]);
            }

            $groupId = GroupMaster::where('groupCode',$post->groups)->first();
            $userId = Session::get('userId');
            Ledger::create([
                "serialNo" => null,
                "name" => ucwords($post->ledger_name),
                "groupCode" => $post->groups,
                "ledgerCode" => $this->generateLedgerCode(),
                "reference_id" => $groupId->id,
                "openingAmount" => $post->opening_amount,
                "openingType" => $post->type,
                "can_change" => 'Yes',
                "status" => $post->status,
                "updatedBy" => $userId,
                "is_delete" => 'No',
                "created_at" => now(),
                "updated_at" => now(),
            ]);
            return response()->json([
                'status' => true,
                'message' => 'Record Inserted Successfully'
            ]);

        } catch (Exception $e) {
            return response()->json([
                'status' => false,
                'messages' => $e->getMessage(),
                'line' => $e->getLine()
            ]);
        }
    }

    public function Edit(Request $post){
        $actionType = $post->actionType;
        try{
            if($actionType === "ledgerEdit"){
                $rules = array(
                    'id' => 'required|exists:ledger_master,id'
                );

                $validator = Validator::make($post->all(), $rules);
                if ($validator->fails()) {
                    return response()->json([
                        'status' => false,
                        'errors' => $validator->errors()
                    ]);
                }

                $id = $post->id;
                $ledgers = Ledger::find($id);
                if (!empty($ledgers)) {
                    return response()->json([
                        'status' => true,
                        'ledgers' => $ledgers
                    ]);
                } else {
                    return response()->json([
                        'status' => false,
                        'message' => 'Record Not Found'
                    ]);
                }
            }else{
                $rules = array(
                    "ledgerId" => "required|exists:ledger_master,id",
                    "groups" => "required|exists:group_master,groupCode",
                    "ledger_name" => "required|unique:ledger_master,name," . $post->ledgerId,
                    "opening_amount" => "nullable|numeric",
                    "type" => "required",
                    "status" => "required",
                );

                $validator = Validator::make($post->all(), $rules);

                if ($validator->fails()) {
                    return response()->json([
                        'status' => false,
                        'errors' => $validator->errors()
                    ]);
                }


                $id = $post->ledgerId;
                $userId = Session::get('userId');
                $ledgers = Ledger::find($id);
                $groupId = GroupMaster::where('groupCode',$post->groups)->first();

                if ($ledgers) {
                    $ledgers->update([
                        "serialNo" => null,
                        "name" => ucwords($post->ledger_name),
                        "groupCode" => $post->groups,
                        "reference_id" => $groupId->id,
                        "openingAmount" => $post->opening_amount,
                        "openingType" => $post->type,
                        "can_change" => 'Yes',
                        "status" => $post->status,
                        "updatedBy" => $userId,
                        "is_delete" => 'No',
                        "updated_at" => now(),
                    ]);

                    return response()->json([
                        'status' => true,
                        'message' => 'Record Updated Successfully'
                    ]);
                } else {
                    return response()->json([
                        'status' => false,
                        'messages' => 'Ledger not found'
                    ]);
                }
            }
        }catch(Exception $e){
            return response()->json([
                'status' => false,
                'message' => $e->getMessage(),
                'line' => $e->getLine()
            ]);
        }
    }

    public function Delete(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'id' => 'required|exists:ledger_master,id',
            ]);

            if ($validator->fails()) {
                return response()->json(['status' => false, 'message' => $validator->errors()->first()], 422);
            }

            Ledger::find($request->id)->delete();

            return response()->json(['status' => true, 'message' => 'Ledger Deleted Successfully']);
        } catch (Exception $e) {
            return response()->json(['status' => false, 'message' => $e->getMessage()], 500);
        }
    }

    public function List()
    {
        try {
            $ledgers = Ledger::with('group:id,group_name')->get();

            return response()->json(['status' => true, 'data' => $ledgers]);
        } catch (Exception $e) {
            return response()->json(['status' => false, 'message' => $e->getMessage()], 500);
        }
    }
}

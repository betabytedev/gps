<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\GroupMaster as ModelGroup;
use Exception;
use Illuminate\Support\Facades\Validator ;
use Illuminate\Support\Facades\Session;

class GroupMaster extends Controller
{
    public function Index()
    {
        $groups = ModelGroup::all();
        return view('admin.group.index' ,compact('groups'));
    }

       public function Add(Request $post){
        try {
            $rules = array(
                "group_name" => "required|unique:group_master,name",
                "groupType" => "required",
                "status" => "required",
            );

            $validator = Validator::make($post->all(), $rules);
            if ($validator->fails()) {
                return response()->json([
                    'status' => false,
                    'errors' => $validator->errors()
                ]);
            }

            $userId = Session::get('userId');
            ModelGroup::create([
                'name' => $post->group_name,
                'groupCode' => $this->generateGroupCode(),
                'headName' => $post->group_name,
                'type' => $post->groupType,
                'showJournalVoucher' => 'Yes',
                'status' => $post->status,
                'can_change' => 'Yes',
                'updatedBy' => $userId,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            return response()->json([
                'status' => true,
                'message' => 'Record Inserted Successfully'
            ]);
        } catch (Exception $e) {
            return response()->json([
                'status' => false,
                'message' => $e->getMessage(),
                'line' => $e->getLine()
            ]);
        }
    }

    public function Edit(Request $post){
        $actionType = $post->actionType;
        try{
            if($actionType === 'groupEdit'){
                $rules = array(
                    "id" => "required|exists:group_master,id",
                );
                $validator = Validator::make($post->all(), $rules);
                if ($validator->fails()) {
                    return response()->json(['status' => false, 'errors' => $validator->errors()]);
                }

                $id = $post->id;
                $checkGroup = ModelGroup::find($id);
                if (!empty($checkGroup)) {
                    return response()->json([
                        'status' => true,
                        'checkGroup' => $checkGroup
                    ]);
                } else {
                    return response()->json([
                        'status' => false,
                        'message' => 'Record Not Found'
                    ]);
                }
            }else{
                $rules = array(
                    "groupId" => "required|exists:group_masters,id",
                    "group_name" => "required|unique:group_masters,name". $post->groupId,
                    "groupType" => "required",
                    "status" => "required",
                );

                $validator = Validator::make($post->all(), $rules);
                if ($validator->fails()) {
                    return response()->json(['status' => false, 'errors' => $validator->errors()]);
                }

                $id = $post->groupId;
                $userId = Session::get('userId');
                $group = ModelGroup::find($id);

                if ($group) {
                    $group->update([
                        'name' => $post->group_name,
                        'headName' => $post->group_name,
                        'type' => $post->groupType,
                        'showJournalVoucher' => 'Yes',
                        'status' => $post->status,
                        'can_change' => 'Yes',
                        'updatedBy' => $userId,
                        'updated_at' => now(),
                    ]);

                    return response()->json([
                        'status' => true,
                        'message' => 'Record Updated Successfully'
                    ]);
                } else {
                    return response()->json([
                        'status' => false,
                        'message' => 'Group not found'
                    ]);
                }
            }
        }catch(Exception $e){
            return response()->json(['status' => false,'message' => $e->getMessage(),'line' => $e->getLine()]);
        }
    }


    private function generateGroupCode(){
        $lastEmp = ModelGroup::orderBy('id', 'desc')->first();
        $lastId = $lastEmp ? $lastEmp->id : 0;

        do {
            $lastId++;
            $code = 'GRP' . str_pad($lastId, 3, '0', STR_PAD_LEFT);
        } while (ModelGroup::where('groupCode', $code)->exists());
        return $code;
    }


    public function Delete(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'id' => 'required|exists:group_master,id',
            ]);

            if ($validator->fails()) {
                return response()->json(['status' => false, 'message' => $validator->errors()->first()], 422);
            }

            ModelGroup::find($request->id)->delete();

            return response()->json(['status' => true, 'message' => 'Group Deleted Successfully']);
        } catch (Exception $e) {
            return response()->json(['status' => false, 'message' => $e->getMessage()], 500);
        }
    }

    public function List()
    {
        try {
            $groups = ModelGroup::all();

            return response()->json(['status' => true, 'data' => $groups]);
        } catch (Exception $e) {
            return response()->json(['status' => false, 'message' => $e->getMessage()], 500);
        }
    }
}

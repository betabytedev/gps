<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use Exception;
use App\Models\SessionsMaster as ModelSession ;

use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Validator;

class SessionMaster extends Controller
{
    public function Index(){
        $data['sessions'] = ModelSession::orderBy('id', 'DESC')->get();
        return view('admin.session.index', $data);
    }

    public function Add(Request $post){
        try {
            $rules = array(
                'start_date' => 'required|date_format:d-m-Y',
                'end_date' => 'required|date_format:d-m-Y'
            );

            $validator = Validator::make($post->all(), $rules);

            if ($validator->fails()) {
                return response()->json(['status' => false, 'errors' => $validator->errors()]);
            }

            $start_date = date('Y-m-d', strtotime($post->start_date));
            $end_date = date('Y-m-d', strtotime($post->end_date));

            if ($start_date) {
                $financial_year_start_date = date('Y-m-d', strtotime('01-04-' . date('Y', strtotime($post->start_date))));
                $financial_year_end_date = date('Y-m-d', strtotime('31-03-' . (date('Y', strtotime($financial_year_start_date)) + 1)));
            } else {
                $financial_year_start_date = $start_date;
                $financial_year_end_date = $end_date;
            }

            $exists = ModelSession::whereDate('startDate', $financial_year_start_date)
                ->whereDate('endDate', $financial_year_end_date)
                ->exists();

            if (!$exists) {
                $userId = Session::get('userId');
                ModelSession::create([
                    'startDate' => $financial_year_start_date,
                    'endDate' => $financial_year_end_date,
                    'status' => $post->status,
                    'auditPerformed' => $post->audit_perform,
                    'updatedBy' => $userId,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                return response()->json(['status' => true, 'message' => 'Session Added Successfully']);
            } else {
                return response()->json(['status' => false, 'message' => 'Session Already Exists']);
            }
        } catch (Exception $e) {
            return response()->json(['status' => false, 'message' => $e->getMessage(), 'Line' => $e->getLine(),]);
        }
    }

    public function Edit(Request $post){
        $actionType = $post->actionType;
        try{
            if($actionType === 'sessionEdit'){
                $rules = array(
                    'id' => 'required|exists:sessions_master,id',
                );

                $validator = Validator::make($post->all(),$rules);

                if($validator->fails()){
                    return response()->json(['status' => false,'errors' => $validator->errors()]);
                }

                $id = $post->id;
                $session = ModelSession::find($id);

                if(!empty($session)){
                    return response()->json(['status' => true,'sessions' => $session]);
                }else{
                    return response()->json(['status' => false,'message' => 'Record Not Found']);
                }
            }else{
                $rules = array(
                    'start_date' => 'required|date_format:d-m-Y',
                    'end_date' => 'required|date_format:d-m-Y',
                    // 'sessionid' => 'required|exists:session_masters,id',
                );

                $validator = Validator::make($post->all(),$rules);

                if($validator->fails()){
                    return response()->json(['status' => false,'errors' => $validator->errors()]);
                }

                $id = $post->sessionid;
                $start_date = date('Y-m-d', strtotime($post->start_date));
                $end_date = date('Y-m-d', strtotime($post->end_date));

                // Financial Year Dates Calculation
                $financial_year_start_date = date('Y-m-d', strtotime('01-04-' . date('Y', strtotime($post->start_date))));
                $financial_year_end_date = date('Y-m-d', strtotime('31-03-' . (date('Y', strtotime($financial_year_start_date)) + 1)));
                $exists = ModelSession::where('id','!=',$id)
                    ->where('startDate', $financial_year_start_date)
                    ->where('endDate', $financial_year_end_date)
                    ->exists();

                if(!$exists){

                    $update = ModelSession::find($id);
                    $userId = Session::get('userId');
                    if (!$update) {
                        return response()->json(['status' => false, 'message' => 'Session not found']);
                    }else{

                        $update->startDate = $financial_year_start_date;
                        $update->endDate = $financial_year_end_date;
                        $update->audit	 = $post->audit_perform;
                        $update->status = $post->status;
                        $update->updatedBy	 = $userId;
                        $update->save();

                        session(['audit' => $update->audit_performed === "Yes" ? "1" : "0"]);
                        session(['sessionId' => $update->id]);

                        return response()->json(['status' => true, 'message' => 'Session Updated successfully']);
                    }
                }else{
                    return response()->json(['status' => false, 'message' => 'Session Already Exists']);
                }
            }
        }catch(Exception $e){
            return response()->json(['status' => false,'message' => $e->getMessage(),'line' => $e->getLine()]);
        }
    }
}

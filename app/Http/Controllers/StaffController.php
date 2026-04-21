<?php

namespace App\Http\Controllers;
use App\Models\Staff;
use Illuminate\Support\Facades\Validator;

use Illuminate\Http\Request;

class StaffController extends Controller
{
    //
    public function show($id){
        $staff = staff::find($id);
        if($staff){
            return response()->json([
                'message'=>'Successful',
                'status'=> 200,
                'staff'=>$staff
            ]);
        }
    }

    public function index(){
        $staff = staff::all();
        return response()->json([
            'status'=>200,
            'message'=>'Successful',
            'all'=>$staff
        ]);
     
    }
    

    public function store(Request $request){
        $validator = Validator::make($request->all(), [
            'name'=>'required',
            'gender'=>'required',
            'phone'=>'required',
            'email'=>'email',
            
        ]);
        if($validator->fails()){
            return response()->json([
                'status'=>422,
                'validate_err'=> $validator->errors(),
            ], 400);
        }else{
            $validated = $validator->validated();

            $staff = staff::create([
                'name' => $validated['name'],
                'gender' => $validated['gender'],
                'phone' => $validated['phone'],
                'email' => $validated['email'],
            ]);

            return response()->json([
                'message'=>'Successfully Added',
                'staff'=>$staff,
                'status'=>200
            ]);
        }
    }

    public function update(Request $request, $id){
        $validator = Validator::make($request->all(), [
            'name'=>'required',
            'gender'=>'required',
            'phone'=>'required',
            'email'=>'required'
            
        ]);
        if($validator->fails()){
            return response()->json([
                'status'=>422,
                'validate_err'=> $validator->errors(),
            ]);
        }else{
            $validated = $validator->validated();

            $staff = staff::find($id);
            if($staff){
                $staff->name = $validated['name'];
                $staff->gender = $validated['gender'];
                $staff->phone = $validated['phone'];
                $staff->email = $validated['email'];

            $staff->update();
                return response()->json([
                    'message'=>'Successfully Updated',
                    'staff'=>$staff,
                    'status'=>200
                ]);
            }          
            else{
                return response()->json([
                    'message'=>'Error',
                    'status'=>404
                ]);
            }
        }
    }
    
    public function delete($id){
        $staff = staff::delete($id);
        if($staff){
            return response()->json([
                'message'=>'Staff Successfully Deleted',
                'staff'=>$staff,
                'status'=>200
            ], 200);
        }
        // else{
        //     return response()->json([
        //             'message'=>'Staff with Id does not exist',
        //         ]);
        // }

    }


    public function delete_all(){
        $staff = staff::delete();
        if($staff){
            return response()->json([
                'message'=>'All Records Successfully Deleted',
                'staff'=>$staff,
                'status'=>200
            ]);
        }

    }

}

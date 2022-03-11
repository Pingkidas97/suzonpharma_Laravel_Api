<?php

namespace App\Http\Controllers;

use App\Models\Deesignation;
use Illuminate\Http\Request;

class DeesignationApiController extends Controller
{
    public function showDesignation(Deesignation $deesignation=null)
    {
        if($deesignation==null)
        {
            return response()->json(['designations'=>Deesignation::all()],201);
        }
        return response()->json(['designations'=>$deesignation],201);
    }

    public function storeDesignation(Request $request ,Deesignation $deesignation=null)
    {

            $rules=[
                'name' => 'required|string|max:255|unique:deesignations,name'.(isset($deesignation)?",".$deesignation->id:""),
                ];
            $deesignationmsg=[
                'name.required' => 'Name is required'
            ];
            $values = $request->validate($rules, $deesignationmsg);
            if($deesignation==null)
            {
                $deesignation = new Deesignation;

            }

            $deesignation->name = $values["name"];
            $deesignation->save();
            $msg1='Mail Sent Successfully';
            $msg='Great! Deesignation Successfully Stored ';
            return response()->json(['message'=>$msg],201);


    }
    public function destroyDesignation(Deesignation $deesignation)
    {
        if($deesignation->employees->count()>0)
        {
            return back()->with('error', 'Employees are Allocated in this role!');
        }
        $deesignation->delete();
        return response()->json(['Message'=>'Designation delete successfully'],201);
    }

}

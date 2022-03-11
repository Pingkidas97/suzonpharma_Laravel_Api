<?php

namespace App\Http\Controllers;

use App\Models\Medicine;
use Illuminate\Http\Request;

class MedicineController extends Controller
{
    public function showMedicine(Medicine $medicine=null)
    {
        if($medicine==null)
        {
            return response()->json(['medicines'=>Medicine::all()],201);
        }
        return response()->json(['medicines'=>$medicine],201);
    }

    public function storeMedicine(Request $request ,Medicine $medicine=null)
    {

            $rules=[
                'name' => 'required|string|max:255|unique:medicines,name'.(isset($medicine)?",".$medicine->id:""),
                ];
            $medicinemsg=[
                'name.required' => 'Name is required'
            ];
            $values = $request->validate($rules, $medicinemsg);
            if($medicine==null)
            {
                $medicine = new Medicine;

            }

            $medicine->name = $values["name"];
            $medicine->save();
            $msg1='Mail Sent Successfully';
            $msg='Great! Medicine Successfully Stored ';
            return response()->json(['message'=>$msg],201);


    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Employeerole;
use Illuminate\Http\Request;

class EmployeeRoleApiController extends Controller
{
    public function showEmployeerole(Employeerole $employeerole=null)
    {
        if($employeerole==null)
        {
            return response()->json(['employeeroles'=>Employeerole::all()],201);
        }
        return response()->json(['employeeroles'=>$employeerole],201);
    }

    public function storeEmployeerole(Request $request ,Employeerole $employeerole=null)
    {

            $rules=[
                'name' => 'required|string|max:255|unique:employeeroles,name'.(isset($employeerole)?",".$employeerole->id:""),
                ];
            $employeerolemsg=[
                'name.required' => 'Name is required'
            ];
            $values = $request->validate($rules, $employeerolemsg);
            if($employeerole==null)
            {
                $employeerole = new Employeerole;

            }

            $employeerole->name = $values["name"];
            $employeerole->save();
            $msg='Great! Employee Role Successfully Store ';
            return response()->json(['message'=>$msg],201);


    }
}

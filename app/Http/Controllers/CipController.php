<?php

namespace App\Http\Controllers;

use App\Models\Cip;
use App\Models\User;
use App\Models\Employee;
use App\Models\Location;
use App\Models\Visitable;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CipController extends Controller
{
    public function showCip(Cip $cip=null)
    {
        $user = Auth::user();
        // dd($user);
        if($cip==null)
        {
            return response()->json(["cips"=>$this->getCips($user)->all(),"type"=>"cipList","url"=>route("employee.cip.show")],200);

        }
        if(get_class($user) == User::class || $user->getAllCips()->pluck('id')->contains($cip->id))
        {
            return response()->json(["csrf"=>csrf_token(),'cip'=>$cip,"locations"=>$user->getAlllocations(),"type"=>"cip","url"=>route("employee.cip.show")],200);
        }
        throw new AuthorizationException("You are not authorised to view this cip");
    }

    public function storeCip(Request $request ,Cip $cip=null)
    { $rules=[
            'name' => 'required|string|max:255',
            'phone' => 'required|digits_between:10,15|unique:visitables,phone'.(isset($cip)?",".$cip->id:""),
            'email' => 'required|email|max:255|unique:visitables,email'.(isset($cip)?",".$cip->id:""),
            'dob'=> 'required|date',
            'anniversary'=> 'required|date',
            'location_id'=> 'required|exists:locations,id|integer',
            'associated_hospital'=> 'required|string|max:255',
        ];

        $values = $request->validate($rules);
        $user = Auth::user();
        if(get_class($user) == Employee::class)
        {
            if(!$user->getAllLocations()->pluck("id")->contains($values["location_id"])){
                return response()->json([
                    'message'=>"The given data was invalid.",
                    "errors"=>[
                        "location_id"=>"You cannot use this location ",
                    ],],422);
            }
        }
        $parentLocation = Location::find($values["location_id"]);
        if($parentLocation->type ==1)
        {
            return response()->json([
                'message'=>"The given data was invalid.",
                "errors"=>[
                    "location_id"=>"You cannot select Region as a location ",
                ],],422);
        }

        if($cip==null)
        {
            $cip = new Cip;
            $visitable=new Visitable;

        }
        else
        {
            $visitable=Visitable::find($cip->id );
        }


        $visitable->name = $values["name"];
        $visitable->phone = $values["phone"];
        $visitable->dob = $values["dob"];
        $visitable->anniversary = $values["anniversary"];
        $visitable->location_id = $values["location_id"];
        $visitable->email = $values["email"];
        $visitable->save();
        // $cip->id = $visitable->id;
        $cip->associated_hospital = $values["associated_hospital"];
        $cip->visitable()->associate($visitable);
        $cip->save();
        $msg='Great! Cip Successfully Store ';
        return response()->json(['message'=>$msg, "cips"=>$this->getCips($user),"type"=>"cipList","url"=>route("employee.cip.show")],201);

    }


    private function getCips($user){
        if(get_class($user) == User::class)
        {
            return Visitable::all()->whereNotNull('cip');
        }
        return $user->getAllCips();
    }

}

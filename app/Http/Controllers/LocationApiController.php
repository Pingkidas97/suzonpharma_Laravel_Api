<?php

namespace App\Http\Controllers;

use App\Models\Location;
use App\Models\Utility;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LocationApiController extends Controller
{
    public function showlocation(Location $location=null)
    {
        $user = Auth::user();
        if($location==null)
        {
            if(get_class($user) == User::class)
            {
                $locations = Location::all();
            }else{
                $locations=$user->getAlllocations();
            }

            return response()->json(["locations"=>$locations->all(),"type"=>"locationList","url"=>route("employee.location.show")],200);

        }
        if(get_class($user) == User::class || $user->getAlllocations()->pluck('id')->contains($location->id))
        {
            return response()->json(['location'=>$location,"type"=>"location"],200);
        }
        throw new AuthorizationException("You are not authorised to view this location");













        // $user = Auth::user();
        // if(get_class($user) == User::class)
        // {
        //     if($location==null)
        //     {
        //         return response()->json(['locations'=>Location::all()],201);
        //     }

        //     return response()->json(['locations'=>$location],201);
        // }

        // if($location==null)
        // {
        //     return response()->json(['locations'=>$user->getAlllocations()],201);
        // }




    }

    public function storelocation(Request $request ,Location $location=null)
    {
           $rules=[
                'name' => 'required|string|max:255',
                'type' => 'required|integer|max:4|min:1',
                'location_id' => ($request->type != 1?'required':"nullable")."|exists:locations,id",
                ];
            $locationmsg=[
                'name.required' => 'Name is required',
                'type.required' => 'Type is required',
                "location_id.required" => "You must select a parent location",
            ];
            $values = $request->validate($rules, $locationmsg);
            if(isset($values["location_id"])){
                $parentLocation = Location::find($values["location_id"]);
                if($parentLocation->type != $values["type"]-1){
                    // if($parentLocation->type == 2 && $values["type"]==4)
                    if($values["type"]==4)
                    {
                        if($parentLocation->type != 2){
                            return response()->json([
                                'message'=>"The given data was invalid.",
                                "errors"=>[
                                    "location_id"=>"You should select a parent location of ". Utility::getLocationTypeName($values["type"]-1)." type or ". Utility::getLocationTypeName($values["type"]-2)." type",
                                ],
                        ],422);
                        }
                    }
                    else
                    {
                        return response()->json([
                            'message'=>"The given data was invalid.",
                            "errors"=>[
                                "location_id"=>"You should select a parent location of ". Utility::getLocationTypeName($values["type"]-1)." type",
                            ],
                    ],422);
                    }

                }
            }
            if($location==null)
            {
                $location = new location;
            }

            $location->name = $values["name"];
            $location->type = $values["type"];
            if(isset($parentLocation)){
                $location->parent()->associate($parentLocation);
            }
            $location->save();
            $msg='Great! Location Successfully Store ';
            return response()->json(['message'=>$msg,],201);


    }
}

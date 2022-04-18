<?php

namespace App\Http\Controllers;

use App\Models\Cip;
use App\Models\User;
use App\Models\Employee;
use App\Models\Location;
use App\Models\Utility;
use App\Models\Visitable;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CipController extends Controller
{
    public function showCip(Request $request, Cip $cip=null)
    {
        $user = Auth::user();
        if($cip==null)
        {
            $responseArray = $this->getCips($user, $request->page, strtolower($request->search));
            $responseArray["type"] = "cipList";
            if(get_class($user) == User::class)
            {
                $responseArray["searchUrl"] = route("admin.cip.show");
                $responseArray["dashboardUrl"]=route("admin.dashboard");
                $responseArray["storeUrl"]=route("admin.cip.store");
                $responseArray["employees"]=Employee::all();

            }
            else
            {
                $locations=$user->headQuarter->getAlllocations()->filter(function ($value, $key) {
                    return $value['type']> 1;
                });
                $locs = collect();
                foreach($locations as $locaction){
                    $locs = $locs->concat([$locaction->getRequiredDataForVisitable("")]);
                }
                $responseArray["locations"]=$locs;
                $responseArray["dashboardUrl"]=route("employee.dashboard");
                $responseArray["storeUrl"]=route("employee.cip.store");
                $responseArray["employees"]=Auth::user();
                $responseArray["searchUrl"] = route("employee.cip.show");
            }
            $responseArray["search"]=$request->search;
            $responseArray["csrf"]=csrf_token();
            return response()->json($responseArray,200);
        }
        if(get_class($user) == User::class || $user->getAllCips()->pluck('id')->contains($cip->id))
        // {
        //     if(get_class($user) == User::class)
        //     {
        //         $locations=Location::all();
        //     }
        //     else
        //     {
        //         $locations=$user->getAlllocations()->filter(function ($value, $key) {
        //             return $value['type']> 2;
        //         });
        //     }
        //     return response()->json(["csrf"=>csrf_token(),'cip'=>$cip,"locations"=>$locations,"type"=>"cip","dashboardUrl"=>route("employee.dashboard"),"url"=>route("employee.cip.show")],200);
        // }
        {
            if(get_class($user) == User::class)
            {
                // $locations=Location::all();
                $responseArray["dashboardUrl"]=route("admin.dashboard");
                $responseArray["url"]=route("admin.cip.show");
                $responseArray["storeUrl"]=route("employee.cip.store",$cip);
            }
            else
            {
                $responseArray["locations"]=$user->headQuarter->getAlllocations()->filter(function ($value, $key) {
                    return $value['type']> 1;
                });
                $responseArray["dashboardUrl"]=route("employee.dashboard");
                $responseArray["url"]=route("employee.cip.show");
                $responseArray["storeUrl"]=route("employee.cip.store",$cip);
                $responseArray["selectLocation"]=$cip->visitable->location->pluck('id');
            }
            $responseArray["type"] = "cip";
            $responseArray["cip"] = $cip;
            return response()->json($responseArray,200);
        }
        throw new AuthorizationException("You are not authorised to view this cip");
    }

    public function storeCip(Request $request ,Cip $cip=null)
    {
        $user = Auth::user();
        $rules=[
            'name' => 'required|string|max:255',
            'phone' => 'required|digits_between:10,15|unique:visitables,phone'.(isset($cip)?",".$cip->id:""),
            'email' => 'required|email|max:255|unique:visitables,email'.(isset($cip)?",".$cip->id:""),
            'dob'=> 'required|date',
            'anniversary'=> 'required|date',
            'associated_hospital'=> 'required|string|max:255',
            'location_id'=> (get_class($user) == Employee::class)?'required|array|max:2':"nullable",
            "location_id.*"=>(get_class($user) == Employee::class)?"required|integer|exists:locations,id|integer":"",

        ];

        $values = $request->validate($rules);

        // if(get_class($user) == Employee::class)
        // {
        //     if(!$user->getAllLocations()->pluck("id")->contains($values["location_id"])){
        //         return response()->json([
        //             'message'=>"The given data was invalid.",
        //             "errors"=>[
        //                 "location_id"=>"You cannot use this location ",
        //             ],],422);
        //     }
        // }
        // $parentLocation = Location::find($values["location_id"]);
        // if($parentLocation->type ==1 && $parentLocation->type==2)
        // {
        //     return response()->json([
        //         'message'=>"The given data was invalid.",
        //         "errors"=>[
        //             "location_id"=>"You cannot select Region as a location ",
        //         ],],422);
        // }
        // if(get_class($user) == Employee::class)
        // {
        //     foreach ($values["location_id"] as $key => $value) {
        //         $parentLocation = Location::find($value);
        //     }

        //     if(get_class($user) == Employee::class)
        //     {
        //         foreach ($values["location_id"] as $key => $value) {

        //              if(!$user->getAllLocations()->pluck("id")->contains($value)){
        //                 return response()->json([
        //                     'message'=>"The given data was invalid.",
        //                     "errors"=>[
        //                         "location_id.". $key=>"You cannot use this location ",
        //                     ],],422);
        //             }

        //         }

        //     }
        //     if($parentLocation->type ==1)
        //     {
        //         return response()->json([
        //             'message'=>"The given data was invalid.",
        //             "errors"=>[
        //                 "location_id"=>"You cannot select Region as a location ",
        //             ],],422);
        //     }
        // }
        if(get_class($user) == Employee::class)
        {

            foreach ($values["location_id"] as $key => $value) {

                if(!$user->headQuarter->getAllLocations()->pluck("id")->contains($value)){
                   return response()->json([
                       'message'=>"The given data was invalid.",
                       "errors"=>[
                           "location_id.". $key=>"You cannot use this location ",
                       ],],422);
               }

           }
           foreach ($values["location_id"] as $key => $value) {
                $parentLocation = Location::find($value);
                if($parentLocation->type ==1)
                    {
                        return response()->json([
                            'message'=>"The given data was invalid.",
                            "errors"=>[
                                "location_id"=>"You cannot select Region as a location ",
                            ],],422);
                    }
            }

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
        // $visitable->location_id = $values["location_id"];
        $visitable->email = $values["email"];
        $visitable->save();
        if(get_class($user) == Employee::class)
        {
            foreach($user->headQuarter->getAllLocations() as $id)
            {
                $visitable->location()->detach($id);
            }
            foreach($values["location_id"] as $id)
                {

                    $visitable->location()->attach(Location::find($id));
                }
        }


        // $cip->id = $visitable->id;
        $cip->associated_hospital = $values["associated_hospital"];
        $cip->visitable()->associate($visitable);
        $cip->save();
        $responseArray = $this->getCips($user,$request->page,strtolower($request->search));
        if(get_class($user) == Employee::class){
            $responseArray["type"] = "cipList";
        }
        else
        {
            $responseArray["type"] = "locationCipPopup";
            $responseArray["employees"]=Employee::all();
            $responseArray["locations"]=Location::all();
        }
        $responseArray["url"]=route("employee.cip.show");

        $responseArray["message"]='Great! Cip Successfully Store ';
        return response()->json($responseArray,201);

    }


    private function getCips($user, $page, $search){
        if($page == null)$page = 1;
        $count = 6;
        $cips = null;
        if(get_class($user) == User::class)
        {
            $cips = Visitable::all()->whereNotNull('cip');
            // foreach($cips as $cip)
            // {
            //     $cip->url = route("admin.cip.show",$cip);
            // }
        }else
        {
            $cips = $user->getAllCips();
            // foreach($cips as $cip)
            // {
            //     $cip->url = route("employee.cip.show",$cip);
            // }
        }
// dd($cips);
        if($search!=null){
            $cips = $cips->filter(function($cip, $i)use($search){
                return strpos(strtolower($cip->name), $search)!==false||strpos(strtolower($cip->email), $search)!==false||strpos(strtolower($cip->phone), $search)!==false||strpos(strtolower(implode(' ,', $cip->location->pluck("name")->all())), $search)!==false||strpos(strtolower($cip->cip->Associated_hospital), $search)!==false;
            });
        }
        $lastPage = ($cips->count()%$count == 0 && $cips->count() > 0)? intdiv($cips->count(), $count):intdiv($cips->count(), $count)+1;
        $cips=$cips->values()->skip(($page-1)*$count)->take($count)->all();
        $cip1 = collect();
        $lastno=($page-1)*$count;
        foreach($cips as $cip){
            $lastno++;
            if(get_class($user) == User::class){
                $editUrl = "admin.cip.show";
                $statusUrl = "admin.cip.status";
            }else{
                $editUrl = "employee.cip.show";
                $statusUrl = "employee.cip.status";
            }
            $cip1=$cip1->concat([$cip->getRequiredCipData($editUrl,$statusUrl,$lastno)]);
        }
        $parameters = array();
        if(!empty($search)){
            $parameters["search"] = $search;
        }
        if(get_class(Auth::user()) == User::class){
            $routeName = "admin.cip.show";
        }else{
            $routeName = "employee.cip.show";
        }
        return ["cips"=>$cip1,"pagination"=>Utility::getPagination($page,$lastPage,$parameters,$routeName)];
    }

}

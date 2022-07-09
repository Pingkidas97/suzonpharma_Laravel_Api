<?php

namespace App\Http\Controllers;

use App\Models\Location;
use App\Models\User;
use App\Models\Utility;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use stdClass;
use App\Models\Employee;

class LocationApiController extends Controller
{
    public function showlocation(Request $request, Location $location = null)
    {
        $user = Auth::user();
        if ($location == null) {
            $responseArray = $this->getLocations($user, $request->page, strtolower($request->search) );
            if(get_class($user) == User::class){

                $responseArray["dashboardUrl"]=route("admin.dashboard");
                $responseArray["storeurl"]=route("admin.location.store");
                $responseArray["searchUrl"]=route("admin.location.show");
                $responseArray["type"]="adminLocationList";
            } else {
                $responseArray["dashboardUrl"]=route("employee.dashboard");
                $responseArray["type"]="locationList";
                $responseArray["searchUrl"]=route("employee.location.show");
            }
            $responseArray["search"]=$request->search;
            $responseArray["csrf"]=csrf_token();
            $responseArray['Locatuiontype']=Utility::getLocationTypeArray();
            return response()->json($responseArray,200);
        }

        if (get_class($user) == User::class || $user->getAlllocations()->pluck('id')->contains($location->id))
        {
            return response()->json(["csrf"=>csrf_token(),'location'=>$location,"url"=>route("admin.location.store"),'Locatuiontype'=>Utility::getLocationTypeArray(),
            "type"=>"location","search"=>$request->search,
            // 'parents'=>$this->parentLocations($location->type)
        ],200);
        }
        throw new AuthorizationException("You are not authorised to view this location");

    }

    public function storelocation(Request $request, Location $location = null)
    {
        $rules = [
            'name' => 'required|string|max:255|unique:locations,name'.(isset($location)?','.$location->id:"")
        ];
        $locationmsg = [
            'name.required' => 'Name is required'
        ];
        $values = $request->validate($rules, $locationmsg);

        if ($location == null) {
            $location = new location;
        }

        $location->name = $values["name"];
        $location->save();
        $user = Auth::user();
        $responseArray = $this->getLocations($user,$request->page,strtolower($request->search) );
        $responseArray["type"] = "adminlocationList";
        $responseArray["url"]=route("admin.location.show");
        $responseArray["message"]='Great! Location Successfully Stored ';
        return response()->json($responseArray,201);
    }

    public function getParentLocations(int $type)
    {
        return response()->json(["parents"=>$this->parentLocations($type),"type"=>"locationParents"],200);
    }

    private function parentLocations(int $type)
    {
        if($type!='1')
        {
            if($type=='4' || $type=='5'){
                return Location::orwhere('type', '=', '2')->orwhere('type', '=', '3')->get();
            }
            return Location::all()->where('type','=',$type-1);

        }

    return '';

    }

    private function getLocations($user, $page, $search){
        // dd(get_class($user),User::class);
        if($page == null)$page = 1;
        $count = 7;
        $locations = null;
        if(get_class($user) == User::class)
        {
            $locations = Location::all();
            $type="adminLocationList";
            foreach($locations as $location){
                $location->url = route("admin.location.show",$location);
            }
         }else{
            $locations = $user->getAllLocations();
            $type="locationList";

        }
        if($search!=null){
            $locations = $locations->filter(function($loc, $i)use($search){
                return strpos(strtolower($loc->name) , $search)!==false||strpos(strtolower($loc->type) , $search)!==false||(isset($loc->parent) && strpos(strtolower($loc->parent->name) , $search)!==false);
            });
        }
        $lastPage = ($locations->count()%$count == 0)? intdiv($locations->count(), $count):intdiv($locations->count(), $count)+1;
        $locs = collect();
        $lastno=($page-1)*$count;
        $locations = $locations->values()->skip(($page-1)*$count)->take($count)->all();
        foreach($locations as $location){
            $lastno++;
            // $loc = new \stdClass();
            // $loc->name = $location->name;
            // $loc->type = Utility::getLocationTypeName($location->type);
            // $loc->parent = $location->parent?$location->parent->name:"";
            $editUrl='';
            if(get_class($user) == User::class){
                $editUrl = "admin.location.show";
            }
            $loc = $location->getRequiredData($editUrl,$lastno);
            if(get_class($user) == Employee::class){
                $loc->type = Utility::getLocationTypeName($location->pivot->location_type);
            }

            $locs = $locs->concat([$loc]);
        }
        $parmeters = array();
        if(!empty($search)){
            $parmeters["search"]=$search;
        }
        if(get_class(Auth::user()) == User::class){
            $routeName = "admin.location.show";
        }else{
            $routeName = "employee.location.show";
        }

        return ["locations"=>$locs,"pagination"=>Utility::getPagination($page, $lastPage, $parmeters, $routeName)];
    }

    public function getEmployeeLocation(Employee $employee){
        return response()->json(["locations"=>$employee->getAllRequiredLocationData(),"type"=>"eachEmployeeLocationList"],200);
    }

    public function getLocationDoctors(Location $location){
        return response()->json(['Doctors'=>$location->getLocationDoctors(Auth::user()),"type"=>"locationDoctor"],200);
    }

}

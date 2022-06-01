<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Holiday;
use App\Models\Utility;
use Illuminate\Http\Request;

class HolidayController extends Controller
{
    public function showDay(Request $request,Holiday $Holiday=null)
    {

        if($Holiday==null)
        {
            $page=$request->page;
            $search=strtolower ($request->search);
            if($page == null)$page = 1;
            $count = 6;
            $holidays=Holiday::all();
            if($search!=null){
                $holidays = $holidays->filter(function($per, $i)use($search){
                     return strpos(strtolower($per->date), $search)!==false||strpos(strtolower($per->description), $search)!==false;
                });
            }
            $lastPage = ($holidays->count()%$count == 0)? intdiv($holidays->count(), $count):intdiv($holidays->count(), $count)+1;

            $holidays=$holidays->values()->skip(($page-1)*$count)->take($count)->all();
            $pers = collect();
            $lastno=($page-1)*$count;
            foreach($holidays as $holiday){
                $lastno++;
                    $editUrl = "admin.holiday.show";
                $pers=$pers->concat([$holiday->getRequiredData($editUrl,$lastno)]);
            }

            $parameters = array();
            if(!empty($search)){
                $parameters["search"] = $search;
            }
                $editUrl = "admin.holiday.show";
                $searchUrl=route("admin.holiday.show");
                $storeUrl=route("admin.holiday.store");
                $dashboardUrl=route("admin.dashboard");

                $employees=Employee::all();
                $emp = collect();
                foreach ($employees as $employee) {
                   $emp=$emp->concat([$employee->getEmpPermissionDetails()]);
                }
            return response()->json(["holiday"=>$pers,"pagination"=>Utility::getPagination($page,$lastPage,$parameters,$editUrl),"type"=>"permissionList","dashboardUrl"=>$dashboardUrl, "searchUrl"=>$searchUrl,
            "storeUrl"=>$storeUrl,"employee"=>$emp,"search"=>$request->search,"csrf"=>csrf_token()],200);


        }
    //     $storeUrl=route("admin.holiday.store",$Holiday);
    //     $employees=Employee::all();
    //     $emp = collect();
    //     foreach ($employees as $employee) {
    //         $emp=$emp->concat([$employee->getEmpPermissionDetails()]);
    //     }

    //     return response()->json(['holiday'=>$Holiday,"type"=>"Permission","employee"=>$emp,"dashboardUrl"=>route("admin.dashboard"),"permissiontype"=>Utility::getPermissionType(),"storeUrl"=>$storeUrl,"csrf"=>csrf_token()
    //     // ,"locations"=>$locs
    // ],201);
    }

    public function storeDay(Request $request ,Holiday $Holiday=null)
    {
            $rules=[
                'description'=>'required|string|max:255',
                'date'=>'required|date',
                ];
            $values = $request->validate($rules);
            if($Holiday==null)
            {
                $Holiday = new Holiday;
            }
            $Holiday->description = $values["description"];
            $Holiday->date = $values["date"];
            $Holiday->save();
            $msg='Great! Holiday Successfully Stored ';
            return response()->json(['message'=>$msg],201);


    }
}

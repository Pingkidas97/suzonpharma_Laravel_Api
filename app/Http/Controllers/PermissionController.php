<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePermissionRequest;
use App\Http\Requests\UpdatePermissionRequest;
use App\Models\Employee;
use App\Models\Permission;
use App\Models\User;
use App\Models\Utility;
use GuzzleHttp\Psr7\Request;
use Illuminate\Support\Facades\Auth;

class PermissionController extends Controller
{
    public function showPermission(Request $request,Permission $Permission=null)
    {$user = Auth::user();
        if($Permission==null)
        {
            $page=$request->page;
            $search=strtolower ($request->search);
            if($page == null)$page = 1;
            $count = 6;
            $permissions=Permission::all();
            if($search!=null){
                $permissions = $permissions->filter(function($per, $i)use($search){
                    // dump($per, $per->headQuarter, $per->designation, $per->creator);
                    return strpos(strtolower($per->sectionName), $search)!==false||strpos(strtolower($per->startDate), $search)!==false||strpos(strtolower($per->valid), $search)!==false||strpos(strtolower($per->endDate), $search)!==false
                    // ||strpos($per->employee->pluck("name")->all(), $search)!==false||strpos($per->user->pluck("name")->all(), $search)!==false
                    ;
                });
            }
            $lastPage = ($permissions->count()%$count == 0)? intdiv($permissions->count(), $count):intdiv($permissions->count(), $count)+1;

            $permissions=$permissions->values()->skip(($page-1)*$count)->take($count)->all();
            $pers = collect();
            $lastno=($page-1)*$count;
            foreach($permissions as $Permission){
                $lastno++;
                if(get_class($user) == User::class)
                {
                    $editUrl = "admin.Permission.show";
                    $statusUrl = "admin.Permission.status";
                }
                // else{
                //     $editUrl = "employee.Permission.show";
                //     $statusUrl = "employee.Permission.status";
                // }
                $pers=$pers->concat([$Permission->getRequiredData($editUrl,$statusUrl,$lastno)]);
            }

            $parameters = array();
            if(!empty($search)){
                $parameters["search"] = $search;
            }
            if(get_class($user) == User::class)
            {
                $editUrl = "admin.Permission.show";
                $searchUrl=route("admin.Permission.show");
                $storeUrl=route("admin.Permission.store");
                $dashboardUrl=route("admin.dashboard");
                // // $locations=Location::where('type','>','1')->get();
                // $locs = collect();
                // foreach($locations as $locaction){
                //     $locs = $locs->concat([$locaction->getRequiredDataForVisitable("")]);
                // }
            }
            else{
                $editUrl = "employee.Permission.show";
                $searchUrl=route("employee.Permission.show");
                $storeUrl=route("employee.Permission.store");
                $dashboardUrl=route("employee.dashboard");
                // $locations=$user->headQuarter->getAlllocations()->filter(function ($value, $key) {
                //     return $value['type']> 1;
                // });
                // $locs = collect();
                // foreach($locations as $locaction){
                //     $locs = $locs->concat([$locaction->getRequiredDataForVisitable("")]);
                // }
            }

            return response()->json(["permissions"=>$pers,"pagination"=>Utility::getPagination($page,$lastPage,$parameters,$editUrl),"type"=>"permissionList","dashboardUrl"=>$dashboardUrl,
            // "locations"=>$locs,
            "searchUrl"=>$searchUrl,
            "storeUrl"=>$storeUrl,"amountoption"=>Utility::getAmountArray(),"search"=>$request->search,"csrf"=>csrf_token()],200);

            // return response()->json(["permissions"=>($permissions->values()->skip(($page-1)*$count)->take($count)->all()),"lastPage"=>$lastPage, "currentPage"=>($permissions->count() == 0)?0:intval($page),"type"=>"employeeList","dashboardUrl"=>route("admin.dashboard"),"url"=>route("admin.Permission.show"),"csrf"=>csrf_token(),"locations"=>Location::all(),"designations"=>Deesignation::all(),"managers"=>Permission::all(),"search"=> $request->search],201);

            //return response()->json(['permissions'=>Permission::all()],201);
        }
        if(get_class($user) == User::class)
        {
            $storeUrl=route("admin.Permission.store",$Permission);
            // $locations=Location::where('type','>','1')->get();
            // $locs = collect();
            // foreach($locations as $locaction){
            //     $locs = $locs->concat([$locaction->getRequiredDataForVisitable("")]);
            // }
        }
        else{
            $storeUrl=route("employee.Permission.store",$Permission);
            // $locations=$user->headQuarter->getAlllocations()->filter(function ($value, $key) {
            //     return $value['type']> 1;
            // });
            // $locs = collect();
            // foreach($locations as $locaction){
            //     $locs = $locs->concat([$locaction->getRequiredDataForVisitable("")]);
            // }
        }
        return response()->json(['Permission'=>$Permission,"type"=>"Permission","dashboardUrl"=>route("admin.dashboard"),"amountoption"=>Utility::getAmountArray(),"storeUrl"=>$storeUrl,"csrf"=>csrf_token()
        // ,"locations"=>$locs
    ],201);
    }

    public function storePermission(Request $request ,Permission $Permission=null)
    {
            $rules=[
                'sectionName'=>'required|string|max:255',
                'employee_id'=> 'required|exists:employees,id|integer',
                'user_id'=> 'required|exists:users,id|integer',
                'startDate'=>'required|date',
                'endDate'=>'required|date',
                'valid'=>'required|date',
                'status'=>'nullable',
                ];
            $values = $request->validate($rules);
            if($Permission==null)
            {
                $Permission = new Permission;
            }
            $Permission->sectionName = $values["sectionName"];
            $Permission->startDate = $values["startDate"];
            $Permission->endDate = $values["endDate"];
            $Permission->valid = $values["valid"]??1;
            $Permission->employee()->associate(Employee::find($values["employee_id"]));
            $Permission->user()->associate(User::find($values["user_id"]));
            $Permission->save();
            $msg='Great! Permission Successfully Stored ';
            return response()->json(['message'=>$msg],201);


    }
    public function statusPermission(Permission $Permission)
    {
        $Permission->status=($Permission->status=='1')? '0':'1';
        $Permission->save();
       return response()->json(['message'=>'Status Update Succesfully'],201);

    }
}

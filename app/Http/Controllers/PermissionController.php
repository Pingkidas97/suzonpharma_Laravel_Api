<?php

namespace App\Http\Controllers;


use App\Models\Employee;
use App\Models\Permission;
use App\Models\User;
use App\Models\Utility;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PermissionController extends Controller
{
    public function showPermission(Request $request,Permission $Permission=null)
    {

        if($Permission==null)
        {
            $page=$request->page;
            $search=strtolower ($request->search);
            if($page == null)$page = 1;
            $count = 10;
            $permissions=Permission::all();
            if($search!=null){
                $permissions = $permissions->filter(function($per, $i)use($search){
                     return strpos(strtolower($per->sectionName), $search)!==false||strpos(strtolower($per->startDate), $search)!==false||strpos(strtolower($per->valid), $search)!==false||strpos(strtolower($per->endDate), $search)!==false||strpos(strtolower($per->employee->name), $search)!==false||strpos(strtolower($per->user->name), $search)!==false
                    ;
                });
            }
            $lastPage = ($permissions->count()%$count == 0)? intdiv($permissions->count(), $count):intdiv($permissions->count(), $count)+1;

            $permissions=$permissions->values()->skip(($page-1)*$count)->take($count)->all();
            $pers = collect();
            $lastno=($page-1)*$count;
            foreach($permissions as $Permission){
                $lastno++;
                    $editUrl = "admin.permission.show";
                    $statusUrl = "admin.permission.status";
                $pers=$pers->concat([$Permission->getRequiredData($editUrl,$statusUrl,$lastno)]);
            }

            $parameters = array();
            if(!empty($search)){
                $parameters["search"] = $search;
            }
                $editUrl = "admin.permission.show";
                $searchUrl=route("admin.permission.show");
                $storeUrl=route("admin.permission.store");
                $dashboardUrl=route("admin.dashboard");

                $employees=Employee::all();
                $emp = collect();
                foreach ($employees as $employee) {
                   $emp=$emp->concat([$employee->getEmpPermissionDetails()]);
                }
            return response()->json(["permissions"=>$pers,"pagination"=>Utility::getPagination($page,$lastPage,$parameters,$editUrl),"type"=>"permissionList","dashboardUrl"=>$dashboardUrl, "searchUrl"=>$searchUrl,
            "storeUrl"=>$storeUrl,"employee"=>$emp,"search"=>$request->search,"csrf"=>csrf_token(),"permissiontype"=>Utility::getPermissionType()],200);


        }
        $storeUrl=route("admin.permission.store",$Permission);
        $employees=Employee::all();
        $emp = collect();
        foreach ($employees as $employee) {
            $emp=$emp->concat([$employee->getEmpPermissionDetails()]);
        }

        return response()->json(['Permission'=>$Permission,"type"=>"Permission","employee"=>$emp,"dashboardUrl"=>route("admin.dashboard"),"permissiontype"=>Utility::getPermissionType(),"storeUrl"=>$storeUrl,"csrf"=>csrf_token()
        // ,"locations"=>$locs
    ],201);
    }

    public function storePermission(Request $request ,Permission $Permission=null)
    {
            $rules=[
                'sectionName'=>'required|string|max:255',
                'employee_id'=> 'required|exists:employees,id|integer',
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
            $Permission->user()->associate(Auth::user());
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

<?php

namespace App\Http\Controllers;

use App\Models\Role;
use App\Models\Utility;
use Illuminate\Http\Request;

class RoleApiController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function showrole(Request $request,Role $role=null)
    {
        if($role==null)
        {
            $page=$request->page;
            $search=strtolower($request->search) ;
            if($page == null)$page = 1;
            $count = 6;
            $roles=role::all();
            if($search!=null){
                $roles = $roles->filter(function($emp, $i)use($search){
                    return strpos(strtolower($emp->name), $search)!==false;
                });
            }
            $lastPage = ($roles->count()%$count == 0)? intdiv($roles->count(), $count):intdiv($roles->count(), $count)+1;

            $roles=$roles->values()->skip(($page-1)*$count)->take($count)->all();
            $emps = collect();
            $lastno=($page-1)*$count;
            foreach($roles as $role){
                $lastno++;
                $editUrl = "admin.role.show";
                $emps=$emps->concat([$role->getRequiredData($editUrl,$lastno)]);
            }

            $parameters = array();
            if(!empty($search)){
                $parameters["search"] = $search;
            }
            $editUrl = "admin.role.show";

            return response()->json(["roles"=>$emps,"pagination"=>Utility::getPagination($page,$lastPage,$parameters,$editUrl),"type"=>"adminroleList","dashboardUrl"=>route("admin.dashboard"),"searchUrl"=>route("admin.role.show"),"storeUrl"=>route("admin.role.store"),"search"=>$request->search,"csrf"=>csrf_token()],201);
            // return response()->json(["roles"=>($roles->values()->skip(($page-1)*$count)->take($count)->all()),"lastPage"=>$lastPage, "currentPage"=>($roles->count() == 0)?0:intval($page),"type"=>"employeeroleList","dashboardUrl"=>route("admin.dashboard"),"url"=>route("admin.role.show"),"csrf"=>csrf_token(),"search"=> $request->search],201);
        }
        return response()->json(['role'=>$role,"type"=>"adminrole","dashboardUrl"=>route("admin.dashboard"),"url"=>route("admin.role.show"),"csrf"=>csrf_token()],201);
    }

    public function storerole(Request $request ,role $role=null)
    {

            $rules=[
                'name' => 'required|string|max:255|unique:roles,name'.(isset($role)?",".$role->id:""),
                ];
            $employeerolemsg=[
                'name.required' => 'Name is required'
            ];
            $values = $request->validate($rules, $employeerolemsg);
            if($role==null)
            {
                $role = new role;

            }

            $role->name = $values["name"];
            $role->save();
            $msg='Great! Admin Role Successfully Stored ';
            return response()->json(['message'=>$msg],201);


    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Employeerole;
use App\Models\Utility;
use Illuminate\Http\Request;

class EmployeeRoleApiController extends Controller
{
    public function showEmployeerole(Request $request,Employeerole $employeerole=null)
    {
        if($employeerole==null)
        {
            $page=$request->page;
            $search=strtolower($request->search) ;
            if($page == null)$page = 1;
            $count = 10;
            $employeeroles=Employeerole::all();
            if($search!=null){
                $employeeroles = $employeeroles->filter(function($emp, $i)use($search){
                    return strpos(strtolower($emp->name), $search)!==false;
                });
            }
            $lastPage = ($employeeroles->count()%$count == 0)? intdiv($employeeroles->count(), $count):intdiv($employeeroles->count(), $count)+1;

            $employeeroles=$employeeroles->values()->skip(($page-1)*$count)->take($count)->all();
            $emps = collect();
            $lastno=($page-1)*$count;
            foreach($employeeroles as $employeerole){
                $lastno++;
                $editUrl = "admin.employeerole.show";
                $emps=$emps->concat([$employeerole->getRequiredData($editUrl,$lastno)]);
            }

            $parameters = array();
            if(!empty($search)){
                $parameters["search"] = $search;
            }
            $editUrl = "admin.employeerole.show";

            return response()->json(["employeeroles"=>$emps,"pagination"=>Utility::getPagination($page,$lastPage,$parameters,$editUrl),"type"=>"employeeroleList","dashboardUrl"=>route("admin.dashboard"),"searchUrl"=>route("admin.employeerole.show"),"storeUrl"=>route("admin.employeerole.store"),"search"=>$request->search,"csrf"=>csrf_token()],201);
            // return response()->json(["employeeroles"=>($employeeroles->values()->skip(($page-1)*$count)->take($count)->all()),"lastPage"=>$lastPage, "currentPage"=>($employeeroles->count() == 0)?0:intval($page),"type"=>"employeeroleList","dashboardUrl"=>route("admin.dashboard"),"url"=>route("admin.employeerole.show"),"csrf"=>csrf_token(),"search"=> $request->search],201);
        }
        return response()->json(['employeerole'=>$employeerole,"type"=>"employeerole","dashboardUrl"=>route("admin.dashboard"),"url"=>route("admin.employeerole.show"),"csrf"=>csrf_token()],201);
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
            $msg='Great! Employee Role Successfully Stored ';
            return response()->json(['message'=>$msg],201);


    }
}

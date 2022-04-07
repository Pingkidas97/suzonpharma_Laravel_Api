<?php

namespace App\Http\Controllers;

use App\Models\Employeerole;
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
            $count = 6;
            $employeeroles=Employeerole::all();
            if($search!=null){
                $employeeroles = $employeeroles->filter(function($emp, $i)use($search){
                    // dump($emp, $emp->headQuarter, $emp->designation, $emp->creator);
                    return strpos(strtolower($emp->name), $search)!==false;
                });
            }
            $lastPage = ($employeeroles->count()%$count == 0)? intdiv($employeeroles->count(), $count):intdiv($employeeroles->count(), $count)+1;
            return response()->json(["employeeroles"=>($employeeroles->values()->skip(($page-1)*$count)->take($count)->all()),"lastPage"=>$lastPage, "currentPage"=>($employeeroles->count() == 0)?0:intval($page),"type"=>"employeeroleList","dashboardUrl"=>route("admin.dashboard"),"url"=>route("admin.employeerole.show"),"csrf"=>csrf_token(),"search"=> $request->search],201);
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
            $msg='Great! Employee Role Successfully Store ';
            return response()->json(['message'=>$msg],201);


    }
}

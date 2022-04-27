<?php

namespace App\Http\Controllers;

use App\Models\Deesignation;
use App\Models\Utility;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DeesignationApiController extends Controller
{
    public function showDesignation(Request $request ,Deesignation $deesignation=null)
    {

        if($deesignation==null)
        {
            $page=$request->page;
            $search= strtolower($request->search);
            if($page == null)$page = 1;
            $count = 6;
            $deesignations=Deesignation::all();
            if($search!=null){
                $deesignations = $deesignations->filter(function($emp, $i)use($search){
                    // dump($emp, $emp->headQuarter, $emp->designation, $emp->creator);
                    return strpos(strtolower($emp->name), $search)!==false;
                });
            }
            $lastPage = ($deesignations->count()%$count == 0)? intdiv($deesignations->count(), $count):intdiv($deesignations->count(), $count)+1;
            $deesignations=$deesignations->values()->skip(($page-1)*$count)->take($count)->all();
            $dees = collect();
            $lastno=($page-1)*$count;
            foreach($deesignations as $deesignation){
                $lastno++;
                $editUrl = "admin.deesignation.show";
                $dees=$dees->concat([$deesignation->getRequiredData($editUrl,$lastno)]);
            }

            $parameters = array();
            if(!empty($search)){
                $parameters["search"] = $search;
            }
            $editUrl = "admin.deesignation.show";

            return response()->json(["deesignations"=>$dees,"pagination"=>Utility::getPagination($page,$lastPage,$parameters,$editUrl),"type"=>"deesignationList","dashboardUrl"=>route("admin.dashboard"),"searchUrl"=>route("admin.deesignation.show"),"search"=>$request->search,"csrf"=>csrf_token()],201);

        }
        return response()->json(['deesignation'=>$deesignation,"type"=>"deesignation","dashboardUrl"=>route("admin.dashboard"),"url"=>route("admin.deesignation.show"),"csrf"=>csrf_token()],201);


        // if($deesignation==null)
        // {
        //     return response()->json(['designations'=>Deesignation::all()],201);
        // }
        // return response()->json(['designations'=>$deesignation],201);
    }

    public function storeDesignation(Request $request ,Deesignation $deesignation=null)
    {

            $rules=[
                'name' => 'required|string|max:255|unique:deesignations,name'.(isset($deesignation)?",".$deesignation->id:""),
                ];
            $deesignationmsg=[
                'name.required' => 'Name is required'
            ];
            $values = $request->validate($rules, $deesignationmsg);
            if($deesignation==null)
            {
                $deesignation = new Deesignation;

            }

            $deesignation->name = $values["name"];
            $deesignation->save();
            $msg1='Mail Sent Successfully';
            $msg='Great! Deesignation Successfully Stored ';
            return response()->json(['message'=>$msg],201);


    }
    public function destroyDesignation(Deesignation $deesignation)
    {
        if($deesignation->employees->count()>0)
        {
            return back()->with('error', 'Employees are Allocated in this role!');
        }
        $deesignation->delete();
        return response()->json(['Message'=>'Designation delete successfully'],201);
    }

}

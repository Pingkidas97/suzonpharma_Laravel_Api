<?php

namespace App\Http\Controllers;

use App\Models\Allowence;
use App\Models\Deesignation;
use App\Models\Utility;
use Illuminate\Http\Request;

class AllowenceController extends Controller
{
    public function showAllowence(Request $request ,Allowence $allowence=null)
    {

        if($allowence==null)
        {
            $page=$request->page;
            $search= strtolower($request->search);
            if($page == null)$page = 1;
            $count = 10;
            $allowences=allowence::all();
            if($search!=null){
                $allowences = $allowences->filter(function($emp, $i)use($search){
                    return strpos(strtolower($emp->name), $search)!==false;
                });
            }
            $lastPage = ($allowences->count()%$count == 0)? intdiv($allowences->count(), $count):intdiv($allowences->count(), $count)+1;
            $allowences=$allowences->values()->skip(($page-1)*$count)->take($count)->all();
            $dees = collect();
            $lastno=($page-1)*$count;
            foreach($allowences as $allowence){
                $lastno++;
                $editUrl = "admin.allowence.show";
                $dees=$dees->concat([$allowence->getRequiredData($editUrl,$lastno)]);
            }

            $parameters = array();
            if(!empty($search)){
                $parameters["search"] = $search;
            }
            $editUrl = "admin.allowence.show";
            $Deesignations = Deesignation::all();
            $dee = collect();
            foreach ($Deesignations as $Deesignation) {
                $dee = $dee->concat([
                    $Deesignation->getForEmployeeRequireData("admin.employee.deesignationValuation")
                ]);
            }
            return response()->json([
                "allowences"=>$dees,
                "pagination"=>Utility::getPagination($page,$lastPage,$parameters,$editUrl),
                "type"=>"allowenceList",
                'Locatuiontype'=>Utility::getLocationTypeArray(),
                "designations" => $dee,
                "dashboardUrl"=>route("admin.dashboard"),
                "searchUrl"=>route("admin.allowence.show"),
                "storeUrl"=>route("admin.allowence.store"),
                "search"=>$request->search,"csrf"=>csrf_token()],201);

        }
        return response()->json(['allowence'=>$allowence,"type"=>"allowence","dashboardUrl"=>route("admin.dashboard"),'Locatuiontype'=>Utility::getLocationTypeArray(),"url"=>route("admin.allowence.show"),"csrf"=>csrf_token()],201);


    }

    public function storeAllowence(Request $request ,Allowence $allowence=null)
    {

            $rules=[
                "hq_allowence" => "required|numeric",
                "ex_st_allowence" => "required|numeric",
                "out_st_allowence" => "required|numeric",
                "tr_allowence" => "required|numeric",
                'designation_id' => 'required|exists:deesignations,id|integer|unique:allowences,designation_id' . (isset($allowence) ? "," . $allowence->id : ""),
                ];

            $values = $request->validate($rules);
            if($allowence==null)
            {
                $allowence = new Allowence;

            }

            $allowence->hq_allowence = $values["hq_allowence"];
            $allowence->ex_st_allowence = $values["ex_st_allowence"];
            $allowence->out_st_allowence = $values["out_st_allowence"];
            $allowence->tr_allowence = $values["tr_allowence"];
            $allowence->designation()->associate(Deesignation::find($values["designation_id"]));
            $allowence->save();
            $msg='Great! Allowence Successfully Stored ';
            return response()->json(['message'=>$msg],201);


    }

}

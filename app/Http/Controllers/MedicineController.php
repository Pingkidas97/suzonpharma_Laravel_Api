<?php

namespace App\Http\Controllers;

use App\Models\Medicine;
use App\Models\Utility;
use Illuminate\Http\Request;

class MedicineController extends Controller
{
    public function showMedicine(Request $request,Medicine $medicine=null)
    {
        if($medicine==null)
        {
            $page=$request->page;
            $search=strtolower ($request->search);
            if($page == null)$page = 1;
            $count = 10;
            $medicines=Medicine::all();
            if($search!=null){
                $medicines = $medicines->filter(function($per, $i)use($search){
                     return strpos(strtolower($per->name), $search)!==false;
                });
            }
            $lastPage = ($medicines->count()%$count == 0)? intdiv($medicines->count(), $count):intdiv($medicines->count(), $count)+1;

            $medicines=$medicines->values()->skip(($page-1)*$count)->take($count)->all();
            $pers = collect();
            $lastno=($page-1)*$count;
            foreach($medicines as $medicine){
                $lastno++;
                    $editUrl = "admin.medicine.show";
                $pers=$pers->concat([$medicine->getRequiredData($editUrl,$lastno)]);
            }

            $parameters = array();
            if(!empty($search)){
                $parameters["search"] = $search;
            }
                $editUrl = "admin.medicine.show";
                $searchUrl=route("admin.medicine.show");
                $storeUrl=route("admin.medicine.store");
                $dashboardUrl=route("admin.dashboard");


            return response()->json(["medicines"=>$pers,"pagination"=>Utility::getPagination($page,$lastPage,$parameters,$editUrl),"type"=>"medicineList","dashboardUrl"=>$dashboardUrl, "searchUrl"=>$searchUrl,
            "storeUrl"=>$storeUrl,"search"=>$request->search,"csrf"=>csrf_token()],200);
        }
        $storeUrl=route("admin.medicine.store");
        return response()->json(['medicines'=>$medicine,"type"=>"medicine","dashboardUrl"=>route("admin.dashboard"),"permissiontype"=>Utility::getPermissionType(),"storeUrl"=>$storeUrl,"csrf"=>csrf_token()],201);
    }

    public function storeMedicine(Request $request ,Medicine $medicine=null)
    {

            $rules=[
                'name' => 'required|string|max:255|unique:medicines,name'.(isset($medicine)?",".$medicine->id:""),
                ];
            $medicinemsg=[
                'name.required' => 'Name is required'
            ];
            $values = $request->validate($rules, $medicinemsg);
            if($medicine==null)
            {
                $medicine = new Medicine;

            }

            $medicine->name = $values["name"];
            $medicine->save();
            $msg1='Mail Sent Successfully';
            $msg='Great! Medicine Successfully Stored ';
            return response()->json(['message'=>$msg],201);


    }
}

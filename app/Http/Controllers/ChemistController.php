<?php

namespace App\Http\Controllers;

use App\Models\Chemist;
use App\Models\Location;
use App\Models\User;
use App\Models\Utility;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ChemistController extends Controller
{
    public function showChemist(Request $request,Chemist $chemist=null)
    {
        $user = Auth::user();

        if($chemist==null)
        {
            $page=$request->page;
            $search=strtolower ($request->search);
            if($page == null)$page = 1;
            $count = 6;
            if(get_class($user) == User::class)
            {
                $chemists=Chemist::all();
            }
            else{
                $chemists=$user->getAllChemists();
            }
            if($search!=null){
                $chemists = $chemists->filter(function($emp, $i)use($search){
                    // dump($emp, $emp->headQuarter, $emp->designation, $emp->creator);
                    return strpos(strtolower($emp->name), $search)!==false||strpos(strtolower($emp->email), $search)!==false||strpos($emp->phone, $search)!==false;
                });
            }
            $lastPage = ($chemists->count()%$count == 0)? intdiv($chemists->count(), $count):intdiv($chemists->count(), $count)+1;

            $chemists=$chemists->values()->skip(($page-1)*$count)->take($count)->all();
            $emps = collect();
            $lastno=($page-1)*$count;
            foreach($chemists as $chemist){
                $lastno++;
                if(get_class($user) == User::class)
                {
                    $editUrl = "admin.chemist.show";
                    $statusUrl = "admin.chemist.status";
                }
                else{
                    $editUrl = "employee.chemist.show";
                    $statusUrl = "employee.chemist.status";
                }
                $emps=$emps->concat([$chemist->getRequiredData($editUrl,$statusUrl,$lastno)]);
            }

            $parameters = array();
            if(!empty($search)){
                $parameters["search"] = $search;
            }
            if(get_class($user) == User::class)
            {
                $editUrl = "admin.chemist.show";
                $searchUrl=route("admin.chemist.show");
                $storeUrl=route("admin.chemist.store");
                $dashboardUrl=route("admin.dashboard");
                $locations=Location::where('type','>','1')->get();
                $locs = collect();
                foreach($locations as $locaction){
                    $locs = $locs->concat([$locaction->getRequiredDataForVisitable("")]);
                }
            }
            else{
                $editUrl = "employee.chemist.show";
                $searchUrl=route("employee.chemist.show");
                $storeUrl=route("employee.chemist.store");
                $dashboardUrl=route("employee.dashboard");
                $locations=$user->headQuarter->getAlllocations()->filter(function ($value, $key) {
                    return $value['type']> 1;
                });
                $locs = collect();
                foreach($locations as $locaction){
                    $locs = $locs->concat([$locaction->getRequiredDataForVisitable("")]);
                }
            }

            return response()->json(["chemists"=>$emps,"pagination"=>Utility::getPagination($page,$lastPage,$parameters,$editUrl),"type"=>"chemistList","dashboardUrl"=>$dashboardUrl,"locations"=>$locs,"searchUrl"=>$searchUrl,"storeUrl"=>$storeUrl,"amountoption"=>Utility::getAmountArray(),"search"=>$request->search,"csrf"=>csrf_token()],200);

            // return response()->json(["chemists"=>($chemists->values()->skip(($page-1)*$count)->take($count)->all()),"lastPage"=>$lastPage, "currentPage"=>($chemists->count() == 0)?0:intval($page),"type"=>"employeeList","dashboardUrl"=>route("admin.dashboard"),"url"=>route("admin.chemist.show"),"csrf"=>csrf_token(),"locations"=>Location::all(),"designations"=>Deesignation::all(),"managers"=>chemist::all(),"search"=> $request->search],201);

            //return response()->json(['chemists'=>chemist::all()],201);
        }
        if(get_class($user) == User::class)
        {
            $storeUrl=route("admin.chemist.store",$chemist);
            $locations=Location::where('type','>','1')->get();
            $locs = collect();
            foreach($locations as $locaction){
                $locs = $locs->concat([$locaction->getRequiredDataForVisitable("")]);
            }
        }
        else{
            $storeUrl=route("employee.chemist.store",$chemist);
            $locations=$user->headQuarter->getAlllocations()->filter(function ($value, $key) {
                return $value['type']> 1;
            });
            $locs = collect();
            foreach($locations as $locaction){
                $locs = $locs->concat([$locaction->getRequiredDataForVisitable("")]);
            }
        }
        return response()->json(['chemist'=>$chemist,"type"=>"chemist","dashboardUrl"=>route("admin.dashboard"),"amountoption"=>Utility::getAmountArray(),"storeUrl"=>$storeUrl,"csrf"=>csrf_token(),"locations"=>$locs],201);
    }

    public function storeChemist(Request $request ,chemist $chemist=null)
    {
            $rules=[
                'name'=>'required|string|max:255',
                'contact_person'=>'required|string|max:255',
                'phone'=>'required|digits_between:10,15'/*|unique:chemists,phone'.(isset($chemist)?",".$chemist->id:"")*/,
                'email'=>'required|email|max:255|unique:chemists,email'.(isset($chemist)?",".$chemist->id:""),
                'amount'=>'required|integer|max:6|min:1',
                'location_id'=> 'required|exists:locations,id|integer',
                'status'=>'nullable',
                ];
            $values = $request->validate($rules);
            if($chemist==null)
            {
                $chemist = new chemist;
            }
            $chemist->name = $values["name"];
            $chemist->phone = $values["phone"];
            $chemist->contact_person = $values["contact_person"];
            $chemist->email = $values["email"];
            $chemist->amount = $values["amount"];
            $chemist->status = $values["status"]??1;
            $chemist->headQuarter()->associate(Location::find($values["location_id"]));
            $chemist->save();
            $msg='Great! Chemist Successfully Stored ';
            return response()->json(['message'=>$msg],201);


    }
    public function statusChemist(Chemist $chemist)
    {
        $chemist->status=($chemist->status=='1')? '0':'1';
        $chemist->save();
       return response()->json(['message'=>'Status Update Succesfully'],201);

    }

}

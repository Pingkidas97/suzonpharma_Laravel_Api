<?php

namespace App\Http\Controllers;

use App\Models\Chemist;
use App\Models\Employee;
use App\Models\Fieldwork;
use App\Models\Location;
use App\Models\LocationPlan;
use App\Models\LocationPlanTransit;
use App\Models\LocationPlanVisitable;
use App\Models\Plan;
use App\Models\User;
use App\Models\Utility;
use App\Models\Visitable;
use App\Models\Work;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use phpDocumentor\Reflection\Types\Null_;

class PlanController extends Controller
{
    public function showPlan(Plan $plan=null)
    {
        $user = Auth::user();
        if(get_class($user) == User::class)
        {

            // if($employee==null)
            // {
            //     return response()->json(['employees'=>Employee::all()],201);
            // }
            return response()->json(['plans'=>$user->plans],201);
        }
        // if($plan==null)
        // {
        //     return response()->json(['employees'=>$user->plans],201);

        // }
        // if(!$user->getAllEmployees()->pluck('id')->contains($employee->id)){
        //     return response()->json([
        //         'message'=>"The given data was invalid.",
        //         "errors"=>[
        //             "Employee"=>"You cannot show this employee plan",
        //         ],],422);'storeUrl'=>route("employee.plan.store")
        // }
        $fieldworks=Fieldwork::where('work_id','=',$plan->type_id)->get();
        return response()->json(['plans'=>$plan->getRequiredData("employee.plan.store"),'type'=>'planDateForm',"works"=>Work::getPlanWorks(),"durations"=>Utility::getDuration(),"content"=> Utility::getFieldWorkDetails($fieldworks,$user)],201);

    }
    public function StoreFieldWorkdata(Request $request,Plan $plan)
    {
            $rules=[
            // 'location_id'=>"required|array",
            // "location_id.*"=>"required|integer|exists:locations,id|integer",
            'visitable_id'=>"nullable|array",
            'chemist_id'=>"nullable|array",
            // "visitable_id.*"=>"required|array|size:".$size,
            // "visitable_id.*.*"=>"required|integer|exists:visitables,id|integer",
         ];
         $valuesvisitable_id = $request->validate($rules);
         $countchemist_id=isset($valuesvisitable_id["chemist_id"])?count($valuesvisitable_id["chemist_id"]):0;
         $countvisitable_id=isset($valuesvisitable_id["visitable_id"])?count($valuesvisitable_id["visitable_id"]):0;
         if($countchemist_id==0 && $countvisitable_id==0)
         {
            return response()->json([
                'message'=>"The given data was invalid.",
                "errors"=>[
                    "location_id[0]"=>"At least One Location is Required",
                ],],422);
         }
         if( $countvisitable_id!=0)
         {
            foreach($valuesvisitable_id["visitable_id"] as $id)
                {
                    $idArray=explode("_",$id);
                    $location_id=$idArray[0];
                    $visitable_id=$idArray[1];
                    if(Location::find($location_id)==Null)
                    {
                        return response()->json([
                                        'message'=>"The given data was invalid.",
                                        "errors"=>[
                                            "location_id"=>"Supplied Location Id is invalid",
                                        ],],422);
                    }
                    if(Visitable::find($visitable_id)==Null)
                    {
                        return response()->json([
                                        'message'=>"The given data was invalid.",
                                        "errors"=>[
                                            "location_id"=>"Supplied Doctor/Cip is invalid",
                                        ],],422);
                    }
                }


         }
         if($countchemist_id!=0)
         {
            foreach($valuesvisitable_id["chemist_id"] as $id)
                {
                    $idArray=explode("_",$id);
                    $location_id=$idArray[0];
                    $chemist_id=$idArray[1];
                    if(Location::find($location_id)==Null)
                    {
                        return response()->json([
                                        'message'=>"The given data was invalid.",
                                        "errors"=>[
                                            "location_id"=>"Supplied Location Id is invalid",
                                        ],],422);
                    }
                    if(Chemist::find($chemist_id)==Null)
                    {
                        return response()->json([
                                        'message'=>"The given data was invalid.",
                                        "errors"=>[
                                            "location_id"=>"Supplied Chemist is invalid",
                                        ],],422);
                    }
                }
         }

         $rules = $this->getPlanValidationRule($rules);
         $values = $request->validate($rules);
         $plan = $this->storePlanModel($values,$plan);
         foreach($valuesvisitable_id["visitable_id"] as $id)
         {
            $idArray=explode("_",$id);
            $location_id=$idArray[0];
            $visitable_id=$idArray[1];
            $locationplan = LocationPlan::where("plan_id", $plan->id)->where("location_id", $location_id)->get()->first();
            if($locationplan == null)
            {
                $locationplan = new LocationPlan;
                $locationplan->plans()->associate($plan);
                $locationplan->Location()->associate($location_id);
                $locationplan->save();
            }
            $LocationPlanVisitable=new LocationPlanVisitable;
            $LocationPlanVisitable->LocationPlans()->associate($locationplan);
            $LocationPlanVisitable->Visitable()->associate(Visitable::find($visitable_id));
            $LocationPlanVisitable->save();
         }
         foreach($valuesvisitable_id["chemist_id"] as $id)
         {
            $idArray=explode("_",$id);
            $location_id=$idArray[0];
            $visitable_id=$idArray[1];
            $locationplan = LocationPlan::where("plan_id", $plan->id)->where("location_id", $location_id)->get()->first();
            if($locationplan == null)
            {
                $locationplan = new LocationPlan;
                $locationplan->plans()->associate($plan);
                $locationplan->Location()->associate($location_id);
                $locationplan->save();
            }
            $LocationPlanVisitable=new LocationPlanVisitable;
            $LocationPlanVisitable->LocationPlans()->associate($locationplan);
            $LocationPlanVisitable->Visitable()->associate(Chemist::find($visitable_id));
            $LocationPlanVisitable->save();
         }
         $msg='Great! Plan Successfully Stored ';
        return response()->json(['message'=>$msg,],201);

    }
    public function StoreTransitLocation(Request $request,Plan $plan)
    {
        $rules=[
            "location_idTo"=>"required|integer|exists:locations,id|integer",
            "location_idFrom"=>"required|integer|exists:locations,id|integer",
        ];
        $valueslocation_id = $request->validate($rules);
        if($valueslocation_id['location_idTo']==$valueslocation_id['location_idFrom'])
        {
            return response()->json([
                'message'=>"The given data was invalid.",
                "errors"=>[
                    "location_idTo"=>"You cannot select same location as a Destination",
                ],],422);
        }

        $rules = $this->getPlanValidationRule($rules);
        $values = $request->validate($rules);
        $plan = $this->storePlanModel($values,$plan);

        $locationplan = new LocationPlan;
        $locationplan->plans()->associate($plan);
        $locationplan->Location()->associate($valueslocation_id['location_idTo']);
        $locationplan->save();
        $LocationPlanTransit = new LocationPlanTransit;
        $LocationPlanTransit->LocationPlan()->associate($locationplan);
        $LocationPlanTransit->transitType='to';
        $LocationPlanTransit->save();

        $locationplan = new LocationPlan;
        $locationplan->plans()->associate($plan);
        $locationplan->Location()->associate($valueslocation_id['location_idFrom']);
        $locationplan->save();
        $LocationPlanTransit = new LocationPlanTransit;
        $LocationPlanTransit->LocationPlan()->associate($locationplan);
        $LocationPlanTransit->transitType='from';
        $LocationPlanTransit->save();

         $msg='Great! Plan Successfully Stored ';
        return response()->json(['message'=>$msg,],201);

    }
    public function StoreOnlyOneLocation(Request $request,Plan $plan)
    {
        $rules=["location_id"=>"required|integer|exists:locations,id|integer"];
        $valueslocation_id = $request->validate($rules);

        $rules = $this->getPlanValidationRule($rules);
        $values = $request->validate($rules);
        $plan = $this->storePlanModel($values,$plan);
        $locationplan = new LocationPlan;
        $locationplan->plans()->associate($plan);
        $locationplan->Location()->associate($valueslocation_id['location_id']);
        $locationplan->save();
         $msg='Great! Plan Successfully Stored ';
        return response()->json(['message'=>$msg,],201);

    }

    private function getPlanValidationRule(array $rules):array{
        $rules['type_id']= 'required';
        $rules['duration']='required';
        $rules['plan_date']='required';
        return $rules;
    }

    private function storePlanModel(array $values,Plan $plan):Plan{
        if($plan==null)
           {  $plan = new Plan;}
        $plan->work()->associate($values["type_id"]);
        $plan->duration = Utility::getDurationName($values["duration"]);
        $plan->plan_date =$values["plan_date"];
        $plan->employee_id=Auth::user()->id;
        $plan->save();
        return $plan;
    }

    public function storePlan(Request $request ,Plan $plan=null )
    {
        switch ($request->type_id) {
            case 1:
                return $this->StoreOnlyOneLocation($request,$plan);
            case 2:
                return $this->StoreOnlyOneLocation($request,$plan);
            case 3:
                return $this->StoreTransitLocation($request,$plan);
            case 5:
                return $this->StoreOnlyOneLocation($request,$plan);
            case 6:
                return $this->StoreOnlyOneLocation($request,$plan);
            case 8:
                return $this->StoreOnlyOneLocation($request,$plan);
            case 10:
                return $this->StoreFieldWorkdata($request,$plan);
            case 11:
                return $this->StoreOnlyOneLocation($request,$plan);
            default:
                # code...
                break;
        }

        // $user = Auth::user();
        // if(get_class($user) == User::class)
        // {
        //     return response()->json([
        //         'message'=>"The given data was invalid.",
        //         "errors"=>[
        //             "Employee"=>"You cannot craete a plan",
        //         ],],422);
        // }
        // $table=($user->subordinates->count()=='0')?"locations":"employees";
        // $rules=[
        //     'checked'=> 'required|array',
        //     'plan_date'=>'date',
        //      ];
        // $values = $request->validate($rules);
        // if($table=="locations")
        // {
        //     if(!$user->getAllLocations()->pluck("id")->contains($values["planable_id"])){
        //         return response()->json([
        //             'message'=>"The given data was invalid.",
        //             "errors"=>[
        //                 "location_id"=>"You cannot use this location ",
        //             ],],422);
        //     }
        //     $planable=Location::find($values["planable_id"]);
        // }
        // else{
        //     if(!$user->getAllEmployees()->pluck("id")->contains($values["planable_id"])){
        //         return response()->json([
        //             'message'=>"The given data was invalid.",
        //             "errors"=>[
        //                 "location_id"=>"You cannot use this employee ",
        //             ],],422);
        //     }
        //     $planable=Employee::find($values["planable_id"]);
        // }

        // $planCollection=Plan::where('plan_date','=',$values["plan_date"])
        //                 ->where('planable_id','=',$values["planable_id"])
        //                 ->where('employee_id','=',$user->id)
        //                 ->get()->count();
        // if($planCollection>0){
        //     return response()->json([
        //         'message'=>"The given data was invalid.",
        //         "errors"=>[
        //             "Plan"=>"Your Plan exists ",
        //         ],],422);
        // }

        // $plan= new Plan;
        // $plan->planable()->associate($planable);
        // $plan->employee()->associate(Auth::user());
        // $plan->plan_date = $values["plan_date"];
        // $plan->save();


        // $msg='Great! Plan Successfully Store ';
        // return response()->json(['message'=>$msg,],201);





    }


    public function nextMonthPlan(){
        $user = Auth::user();

        $today=Carbon::today();
        $carbon=$today->addMonth();
        $year=$carbon->year;
        $month=$carbon->englishMonth;
        $day=$carbon->firstOfMonth()->day;
        $firstday=$carbon->dayOfWeekIso;
        $totalDay=$carbon->daysInMonth;
        $plan=$user->getNextMonthPlan("employee.plan.show");
        return response()->json(["type"=>"plan","csrf"=>csrf_token(),"plans"=>$plan,"carbon"=>$carbon,"year"=>$year,"monthNo"=>$carbon->month,"month"=>$month,"day"=>$day,"firstday"=>$firstday,"totalDay"=>$totalDay,"dashboardUrl"=>route("employee.dashboard"),'storeUrl'=>route("employee.plan.store"),"works"=>Work::getPlanWorks(),"durations"=>Utility::getDuration(),"adminHQ"=>$user->getHq()]);
     }
}

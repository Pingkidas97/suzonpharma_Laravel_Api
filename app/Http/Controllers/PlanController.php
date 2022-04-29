<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Location;
use App\Models\Plan;
use App\Models\User;
use App\Models\Utility;
use App\Models\Work;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PlanController extends Controller
{
    public function showPlan(Employee $employee=null)
    {
        $user = Auth::user();
        if(get_class($user) == User::class)
        {

            if($employee==null)
            {
                return response()->json(['employees'=>Employee::all()],201);
            }
            return response()->json(['plans'=>$employee->plans->pluck('plan_date')],201);
        }
        if($employee==null)
        {
            return response()->json(['employees'=>$user->getAllEmployees()],201);

        }
        if(!$user->getAllEmployees()->pluck('id')->contains($employee->id)){
            return response()->json([
                'message'=>"The given data was invalid.",
                "errors"=>[
                    "Employee"=>"You cannot show this employee plan",
                ],],422);
        }

        return response()->json(['plans'=>$employee->plans->pluck('plan_date')],201);

    }

    public function storePlan(Request $request )
    {
        $rules=[
            'type_id'=> 'required',
            // 'plan_date'=>'date',
             ];
        $values = $request->validate($rules);
        return response()->json([ $values],422);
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
        $plan=$user->plans;
        return response()->json(["type"=>"plan","csrf"=>csrf_token(),"plans"=>$plan,"carbon"=>$carbon,"year"=>$year,"monthNo"=>$carbon->month,"month"=>$month,"day"=>$day,"firstday"=>$firstday,"totalDay"=>$totalDay,"dashboardUrl"=>route("employee.dashboard"),'storeUrl'=>route("employee.plan.store"),"works"=>Work::getAllWorks(),"durations"=>Utility::getDuration()]);
        // return response()->json(['Reports'=>$user->getAllEmployees()],201);'locations'=>$user->getAllLocations()->filter(function ($value, $key) {
        //     return $value['type']> 2;
        // })
        // return json_encode(Auth::user());'employees'=>$user->getAllEmployees(),
    //    return response()->json(["dashboard"=>view('employee.dashboard')->render(),"type"=>"dashboard"]);
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Report;
use App\Models\Reportcallnotes;
use App\Models\Reportlocations;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use phpDocumentor\Reflection\Types\Nullable;

class ReportController extends Controller
{
    public function showReport(Employee $employee=null)
    {
        $user = Auth::user();
        if(get_class($user) == (User::class))
        {
            if($employee==null)
            {
                return response()->json(['employees'=>Employee::all()],201);
            }
            return response()->json(['Reports'=>$employee->reports->pluck('report_date')],201);
        }
        if($employee==null)
        {
            return response()->json(['Reports'=>$user->getAllEmployees()],201);

        }
        if(!$user->getAllEmployees()->pluck('id')->contains($employee->id)){
            return response()->json([
                'message'=>"The given data was invalid.",
                "errors"=>[
                    "Employee"=>"You cannot show this employee report",
                ],],422);
        }

        return response()->json(['Reports'=>$employee->reports->pluck('report_date')],201);

    }
    public function showDateReport(Employee $employee,$date)
    {
        $user = Auth::user();
        if(get_class($user) == User::class)
        {
            return response()->json(['Reports'=>$employee->reports->Where('report_date','=', $date)],201);
        }

        if(!$user->getAllEmployees()->pluck('id')->contains($employee->id)){
            return response()->json([
                'message'=>"The given data was invalid.",
                "errors"=>[
                    "Employee"=>"You cannot show this employee report",
                ],],422);
        }
        return response()->json(['Reports'=>$employee->reports->where('report_date','=', $date)],201);


    }
    public function storeReport(Request $request )
    {
           $rules=[
                'visitable_id'=> 'required|exists:visitables,id|integer',
                'report_date'=>'date',
                'callnotes'=>'nullable',
                'lat'=>'nullable',
                'long'=>'nullable',
                "medicine"=>"nullable|array",
                "medicine.*"=>"nullable|exists:medicines,id",
                 ];

            $values = $request->validate($rules);
            $user = Auth::user();

            if(get_class($user) == Employee::class)
            {
                // if(isset($values["visitable_id"])){
                //     $visitables = $user->getAllVisitables();
                //     dd($visitables);
                //     if(!$user->getAllVisitables()->pluck('id')->contains($values["visitable_id"])){
                //         return response()->json([
                //             'message'=>"The given data was invalid.",
                //             "errors"=>[
                //                 "Employee"=>"You cannot allocate this doctor/cip report",
                //             ],],422);
                //     }
                // }

                $reportCollection=Report::where('report_date','=',$values["report_date"])
                ->where('visitable_id','=',$values["visitable_id"])
                ->where('employee_id','=',$user->id)
                ->get()->count();
                if($reportCollection>0){
                    return response()->json([
                        'message'=>"The given data was invalid.",
                        "errors"=>[
                            "Report"=>"Your Report exists ",
                        ],],422);
                }

                $report=new Report;

                $report->employee()->associate(Auth::user());
                $report->visitable_id = $values["visitable_id"];
                $report->report_date = $values["report_date"];

                $report->save();
                if(isset($values["callnotes"])){
                    $reportcallnotes = new Reportcallnotes;
                    $reportcallnotes->id=$report->id;
                    $reportcallnotes->callnotes=$values["callnotes"];
                    $reportcallnotes->save();
                }

                if(isset($values["lat"]) && isset($values["long"])){
                    $reportlocations = new Reportlocations;
                    $reportlocations->id=$report->id;
                    $reportlocations->lat=$values["lat"];
                    $reportlocations->long=$values["long"];
                    $reportlocations->save();
                }

                if(isset($values["medicine"]) && count($values["medicine"]) > 0){
                    foreach($values["medicine"] as $medicine){
                        $report->medicines()->attach($medicine);
                    }
                }

                $msg='Great! Report Successfully Store ';
                return response()->json(['message'=>$msg,],201);

            }






    }
}

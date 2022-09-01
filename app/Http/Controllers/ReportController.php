<?php
namespace App\Http\Controllers;

use App\Models\Allowence;
use App\Models\Chemist;
use App\Models\Employee;
use App\Models\Location;
use App\Models\LocationReport;
use App\Models\LocationReportTransit;
use App\Models\LocationReportVisitable;
use App\Models\Permission;
use App\Models\Report;
use App\Models\ReportAdminDetails;
use App\Models\ReportCmeDetails;
use App\Models\ReportFieldwork;
use App\Models\ReportTransitDetails;
use App\Models\User;
use App\Models\Utility;
use App\Models\Visitable;
use App\Models\Work;
use Carbon\Carbon;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Medicine;
use App\Models\ReportAllowence;
use App\Models\Sfc;
use Illuminate\Support\Collection;

class ReportController extends Controller
{

    public function showReport(Request $request)
    {
        $user = Auth::user();
        $selectedEmployee = null;
        if (isset($request->employee)) {
            $selectedEmployee = Employee::find($request->employee);
        } elseif (get_class(Auth::user()) == Employee::class) {
            $selectedEmployee = Auth::user();
        }

        $responseArray['employees'] = $this->getEmployees(/*$selectedEmployee??*/Auth::user(), $selectedEmployee);
        if (isset($selectedEmployee)) {
            $responseArray["reportMonthYears"] = $this->getReportMonthYears($selectedEmployee, empty($request->month_year) ? null : $request->month_year);
        }
        // if (isset($selectedEmployee)) {
        //     $responseArray["reportDates"] = $this->getReportDates($selectedEmployee, $responseArray["reportMonthYears"]["selected"], $request->selected_date);
        // }
        if (isset($selectedEmployee)) {
            $responseArray["reports"] = $this->getReports($selectedEmployee, $responseArray["reportMonthYears"]["selected"], /* $responseArray["reportDates"]["selected"], */ $request->page);
        }

        $responseArray["type"] = "reportList";
        if (get_class($user) == User::class) {
            $responseArray["previousurl"] = route("admin.report.show",["employee"=>$request->employee,"month_year" =>$request->month_year, "selected_date"=> $request->selected_date]);
            $responseArray["dashboardUrl"] = route("admin.dashboard");
            $responseArray["url"] = route("admin.report.show");

        } else {
            $responseArray["previousurl"] = route("employee.report.show",["employee"=>$request->employee,"month_year" =>$request->month_year, "selected_date"=> $request->selected_date]);
            $responseArray["dashboardUrl"] = route("employee.dashboard");
            $responseArray["url"] = route("employee.report.show");

        }
        // $responseArray["url"] =route("employee.report.show",["employee"=>$selectedEmployee, "month_year"=>$responseArray["reportMonthYears"]["selected"], "selected_date"=> $responseArray["reportDates"]["selected"]]);

        return response()->json($responseArray, 200);

        if (get_class($user) == User::class || $user->getAllEmployees()
            ->pluck('id')
            ->contains($employee->id)) {

            return response()->json([
                "csrf" => csrf_token(),
                'report' => $employee->reports->pluck('report_date'),
                "locations" => $user->getAllLocations(),
                "type" => "report",
                "dashboardUrl" => route("employee.dashboard"),
                "url" => route("employee.report.show")
            ], 200);
        }
        throw new AuthorizationException("You are not authorised to view this report");

        // if(get_class($user) == (User::class))
        // {
        // if($employee==null)
        // {
        // return response()->json(['employees'=>Employee::all()],201);
        // }
        // return response()->json(['Reports'=>$employee->reports->pluck('report_date')],201);
        // }
        // if($employee==null)
        // {
        // return response()->json(['Reports'=>$user->getAllEmployees()],201);

        // }
        // if(!$user->getAllEmployees()->pluck('id')->contains($employee->id)){
        // return response()->json([
        // 'message'=>"The given data was invalid.",
        // "errors"=>[
        // "Employee"=>"You cannot show this employee report",
        // ],],422);
        // }

        // return response()->json(['Reports'=>$employee->reports->pluck('report_date')],201);
    }

    private function getEmployees($user, $selectedEmployee)
    {
        $employeesArray = [];
        if (get_class($user) == User::class) {
            $employees = Employee::all();
            $employeesArray["selected"] = $selectedEmployee->id ?? 0;
            $url = "admin.report.show";
        } else {
            $employees = $user->getAllEmployees();
            $employeesArray["selected"] = $selectedEmployee->id ?? $user->id;
            $url = "employee.report.show";
        }
        // $emps = collect();
        foreach ($employees as $employee) {
            $employeeArr[$employee->id] = $employee->getRequiredDataForViewReport($url);
            // $emps = $emps->concat([
            // $emp->getRequiredData($editUrl, $statusUrl, $lastno)
            // ]);
        }
        // $employeeArray[$employee->id]
        $employeesArray["employees"] = $employeeArr;
        // return response()->json(["employees"=>$employeeArray]);
        return $employeesArray;
    }

    private function getReportMonthYears(Employee $user, $selectedDate = null)
    {
        $dates = $user->reports->pluck('report_date');
        if ($dates->count() == 0) {
            $dates = collect([
                Carbon::now()->format('Y-m-d')
            ]);
        }
        $date = $dates->max();
        $dates = $dates->sort()
            ->transform(function ($val, $i) {
            return date("M-Y", strtotime($val));
        })
            ->unique();
        $report_dates["dates"] = $dates->values()->all();
        if ($selectedDate == null || ! $dates->contains($selectedDate)) {
            $selectedDate = date("M-Y", strtotime($date));
        }
        $report_dates["selected"] = $selectedDate;

        return $report_dates;
    }

    private function getReportDates(Employee $employee, $selectedMonth, $selectedDate)
    {
        if ($selectedMonth == null) {
            $selectedMonth = Carbon::now()->format("M-Y");
        }
        $dates = $employee->reports->pluck("report_date")->filter(function ($val, $i) use ($selectedMonth) {
            return date("M-Y", strtotime($val)) == $selectedMonth;
        });
        if ($dates->count() == 0) {
            $dates = collect([
                Carbon::now()->format("Y-m-d")
            ]);
        }
        $date = $dates->max();
        $dates = $dates->sort()
            ->transform(function ($val, $i) {
            return date("d", strtotime($val));
        })
            ->unique();
        if ($selectedDate == null || ! $dates->contains($selectedDate)) {
            $selectedDate = date("d", strtotime($date));
        }
        $report_dates["selected"] = $selectedDate ?? date("d", strtotime($dates->max()));
        $report_dates["dates"] = $dates->values()->all();
        return $report_dates;
    }

    private function getReports(Employee $employee, $selectedMonth, /* $selectedDate, */ $page)
    {
        if ($selectedMonth == null) {
            $selectedMonth = Carbon::now()->format("M-Y");
        }


        $month = Carbon::createFromFormat("M-Y", $selectedMonth);
        $startDate = $month->clone()->firstOfMonth();
        $endDate = $month->clone()->addMonth()->firstOfMonth();
        // dd($month, $startDate, $endDate);






        if ($page == null)
            $page = 1;
        $count = 10;
        // $date = date('Y-m-d', strtotime($selectedDate . '-' . $selectedMonth));
//         dd($startDate, $endDate);
        $reports = $employee->reports/*->load(["visitable"])*/->whereBetween(Carbon::createFromFormat("Y-m-d", "report_date"), [$startDate, $endDate])->sortBy('report_date');

        $lastPage = ($reports->count() % $count == 0 && $reports->count() > 0) ? intdiv($reports->count(), $count) : intdiv($reports->count(), $count) + 1;

        $reports = $reports->values()
            ->skip(($page - 1) * $count)
            ->take($count)
            ->all();
        $rep = collect();
        $lastno = ($page - 1) * $count;
        foreach ($reports as $report) {
            $lastno ++;
            if (get_class(Auth::user()) == User::class) {
                $status = "admin.report.status";
                $show = "admin.report.showMonthReport";
            } else {
                $status = "employee.report.status";
                $show = "employee.report.showMonthReport";
            }

            $rep = $rep->concat([
                $report->getRequiredData($lastno, $status, $show)
            ]);
        }
        // dd($rep, $reports);

        $parameters = array();
        // if (! empty($search)) {
            $parameters["employee"] = $employee;

            $parameters["month_year"] = $selectedMonth;
        // }
        if (get_class(Auth::user()) == User::class) {
            $routeName = "admin.report.show";
        } else {
            $routeName = "employee.report.show";
        }

        return [
            "reports" => $rep,
            "pagination" => Utility::getPagination($page, $lastPage, $parameters, $routeName)
        ];
        // return ["reports"=>($reports->values()->skip(($page-1)*$count)->take($count)->all()),"lastPage"=>$lastPage, "currentPage"=>($reports->count() == 0)?0:intval($page)];
    }

    public function statusReport(Report $report, $value)
    {
        $report->status = $value;
        $report->save();
        return response()->json([
            'message' => 'Status Update Succesfully'
        ], 201);
    }

    public function showDateReport(Employee $employee, $date)
    {
        $user = Auth::user();
        if (get_class($user) == User::class) {
            return response()->json([
                'Reports' => $employee->reports->Where('report_date', '=', $date)
            ], 201);
        }

        if (! $user->getAllEmployees()
            ->pluck('id')
            ->contains($employee->id)) {
            return response()->json([
                'message' => "The given data was invalid.",
                "errors" => [
                    "Employee" => "You cannot show this employee report"
                ]
            ], 422);
        }
        return response()->json([
            'Reports' => $employee->reports->where('report_date', '=', $date)
        ], 201);
    }

    private function StoreCommonReportData(Request $request, Report $report, Array $rules): \stdClass
    {
        $rules = $this->getReportValidationRule($rules);
        $values = $request->validate($rules);
        $this->checkForSubmitPermissionReport($values);
        $this->checkForDoubleReport($values, $report);
        $report = $this->storeReportModel($values, $report);
        $returnValue = new \stdClass();
        $returnValue->report = $report;
        $returnValue->values = $values;
        return $returnValue;
    }

    private function storeLocationReportWithVisitable(LocationReport $locationReport, Report $report, int $locationId, array $visitables, $geoLocation)
    {
        $this->storeLocationReport($locationReport, $report, $locationId);
        foreach ($locationReport->locationReportVisitables as $locationReportVisitable) {
            $reportVisitable = $locationReportVisitable->visitable;
            if (get_class($reportVisitable) == Chemist::class && ! collect($visitables)->contains("chemist", $reportVisitable->id)) {
                $locationReportVisitable->delete();
            }
            if (get_class($reportVisitable) == Visitable::class && ! collect($visitables)->contains("visitable", $reportVisitable->id)) {
                $locationReportVisitable->delete();
            }
        }
        foreach ($visitables as $visitable) {
            $visitableModel = null;
            if (isset($visitable["visitable"]) && ! isset($visitable["chemist"])) {
                $visitableModel = Visitable::find($visitable["visitable"]);
            } elseif (isset($visitable["chemist"]) && ! isset($visitable["visitable"])) {
                $visitableModel = Chemist::find($visitable["chemist"]);
            } else {
                continue;
            }
            $locationReportVisitable = $locationReport->locationReportVisitables->filter(function ($item, $key) use ($visitableModel) {
                return $item->visitable == $visitableModel;
            })->first();
            if ($locationReportVisitable == null) {
                $locationReportVisitable = new LocationReportVisitable();
            }
            $this->storeLocationReportVisitable($locationReport, $locationReportVisitable, $visitableModel, $visitable, $geoLocation);
        }
    }

    private function storeLocationReportVisitable(LocationReport $locationReport, LocationReportVisitable $locationReportVisitable, Model $visitable, array $visitableDetails, array $geoLocation = null)
    {
        $locationReportVisitable->LocationReports()->associate($locationReport);
        $locationReportVisitable->visitable()->associate($visitable);
        if ($geoLocation != null || $locationReportVisitable->lat == null) {
            $locationReportVisitable->lat = ($geoLocation == null) ? 0.0 : $geoLocation["lat"];
            $locationReportVisitable->long = ($geoLocation == null) ? 0.0 : $geoLocation["long"];
        }
        $locationReportVisitable->remarks = $visitableDetails["remarks"];
        $locationReportVisitable->save();
        if (isset($visitableDetails["medicines"])) {
            $locationReportVisitable->medicines()->sync($visitableDetails["medicines"]);
        }
        if (isset($visitableDetails["employees"])) {
            $locationReportVisitable->visitWith()->sync($visitableDetails["employees"]);
        }
    }

    public function StoreReportAdminData(Request $request, Report $report)
    {
        $report->deleteReportCme();
        $report->deleteReportTransit();
        $rules = [
            "location_id" => "required|integer|exists:locations,id|integer",
            "purpose" => "required|string"
        ];

        $retVal = $this->StoreCommonReportData($request, $report, $rules);
        $report = $retVal->report;
        $values = $retVal->values;
        $this->storeSingleLocation($report, $values["location_id"]);
        $purpose = $report->adminPurpose;
        if ($purpose == null) {
            $reports_admin = new ReportAdminDetails();
            $this->storeReportAdmin($reports_admin, $report, $values["purpose"]);
        } else {
            $this->storeReportAdmin($report->adminPurpose, $report, $values["purpose"]);
        }
        $this->saveReportAllowance($report, $values);
        $msg = 'Great! Report Successfully Stored ';
        return response()->json([
            'message' => $msg
        ], 201);
    }

    public function StoreReportCmeData(Request $request, Report $report)
    {
        $report->deleteAdminPurpose();
        $report->deleteReportTransit();
        $rules = [
            "location_id" => "required|integer|exists:locations,id|integer",
            "cost" => "required|numeric",
            "noOf" => "required|integer"
        ];
        $retVal = $this->StoreCommonReportData($request, $report, $rules);
        $report = $retVal->report;
        $values = $retVal->values;
        $this->storeSingleLocation($report, $values["location_id"]);
        $reportCme = $report->reportCme;
        if ($reportCme == null) {
            $reportCme = new ReportCmeDetails();
            $this->storeReportCme($reportCme, $report, $values["cost"], $values["noOf"]);
        } else {
            $this->storeReportCme($report->reportCme, $report, $values["cost"], $values["noOf"]);
        }
        $this->saveReportAllowance($report, $values);
        $msg = 'Great! Report Successfully Stored ';
        return response()->json([
            'message' => $msg
        ], 201);
    }

    public function StoreReportTransitData(Request $request, Report $report)
    {
        $report->deleteAdminPurpose();
        $report->deleteReportCme();
        $rules = [
            "location_idTo" => "required|integer|exists:locations,id|integer",
            "location_idFrom" => "required|integer|exists:locations,id|integer|different:location_idTo",
            "km" => "required|numeric",
            "mode" => "required|string"
        ];
        $retVal = $this->StoreCommonReportData($request, $report, $rules);
        $report = $retVal->report;
        $values = $retVal->values;
        $locationReports = $report->locationReports;
        $count = $locationReports->count() < 2 ? 1 : $locationReports->count() - 1;
        for (; $count > - 1; $count --) {
            if ($count > 1) {
                $locationReports[$count]->delete();
            } else {
                $locationTypeName = ($count == 0) ? "location_idTo" : "location_idFrom";
                $locationType = ($count == 0) ? "to" : "from";
                $locationReport = $locationReports[$count] ?? new LocationReport();
                $locationReport->deleteVisitables();
                $this->storeLocationReport($locationReport, $report, $values[$locationTypeName]);
                $locationReportTransit = $locationReport->locationPlanTransits ?? new LocationReportTransit();
                $this->storeLocationReportTransit($locationReportTransit, $locationReport, $locationType);
            }
        }
        $reportTransit = $report->reportTransit;
        if ($reportTransit == null) {
            $reportTransit = new ReportTransitDetails();
            $this->storeReportTransit($reportTransit, $report, $values["km"], $values["mode"]);
        } else {
            $this->storeReportTransit($report->reportTransit, $report, $values["km"], $values["mode"]);
        }
        $this->saveReportAllowance($report, $values);
        $msg = 'Great! Report Successfully Stored ';
        return response()->json([
            'message' => $msg
        ], 201);
    }

    public function StoreReportClosingWorkCnfCycleMeetingData(Request $request, Report $report)
    {
        $report->deleteReportTransit();
        $report->deleteReportCme();
        $report->deleteAdminPurpose();
        $rules = [
            "location_id" => "required|integer|exists:locations,id|integer"
        ];
        $returnValue = $this->StoreCommonReportData($request, $report, $rules);
        $this->storeSingleLocation($returnValue->report, $returnValue->values["location_id"]);
        $this->saveReportAllowance($report, $returnValue->values);
        $msg = 'Great! Report Successfully Stored ';
        return response()->json([
            'message' => $msg
        ], 201);
    }

    public function StoreReportCampData(Request $request, Report $report)
    {
        $report->deleteReportTransit();
        $report->deleteReportCme();
        $report->deleteAdminPurpose();
        $rules = [
            'location_id' => "required|integer|exists:locations,id|integer",
            'visitable_id' => "required|integer|exists:visitables,id|integer"
        ];
        $user = Auth::user();
        if (isset($request->location_id) && ! $user->getAllPlanDoctorLocation()
            ->pluck('id')
            ->contains($request->location_id)) {
            return response()->json([
                'message' => "The given data was invalid.",
                "errors" => [
                    "location_id" => "You Cannot Camp / Campaign In This Location"
                ]
            ], 422);
        }
        if (isset($request->location_id) && isset($request->visitable_id) && ! Location::find($request->location_id)->getLocationDoctors(Auth::user())
            ->pluck('id')
            ->contains($request->visitable_id)) {
            return response()->json([
                'message' => "The given data was invalid.",
                "errors" => [
                    "visitable_id" => "You Cannot Camp / Campaign For This Doctor In This Location"
                ]
            ], 422);
        }
        $retVal = $this->StoreCommonReportData($request, $report, $rules);
        $report = $retVal->report;
        $values = $retVal->values;
        $locationReports = $report->locationReports;
        if ($locationReports->count() == 0) {
            $locationReport = new LocationReport();
            $this->storeLocationReport($locationReport, $report, $values["location_id"]);
            $this->storeLocationReportVisitable($locationReport, new LocationReportVisitable(), Visitable::find($values['visitable_id']), [
                "remarks" => $values['remarks']
            ]);
        } else {
            foreach ($locationReports as $i => $locationReport) {
                if ($i != 0) {
                    $locationReport->delete();
                } else {
                    $this->storeLocationReport($locationReport, $report, $values["location_id"]);
                    $locationReport->deleteTransits();
                    $locationReport->deleteVisitables();
                    $this->storeLocationReportVisitable($locationReport, new LocationReportVisitable(), Visitable::find($values['visitable_id']), [
                        "remarks" => $values['remarks']
                    ]);
                }
            }
        }
        $this->saveReportAllowance($report, $values);
        $msg = 'Great! Report Successfully Stored ';
        return response()->json([
            'message' => $msg
        ], 201);
    }

    public function StoreReportLeaveData(Request $request, Report $report)
    {
        $report->deleteReportTransit();
        $report->deleteReportCme();
        $report->deleteAdminPurpose();
        $rules = [];
        $this->StoreCommonReportData($request, $report, $rules);

        $msg = 'Great! Report Successfully Stored ';
        return response()->json([
            'message' => $msg
        ], 201);
    }

    public function StoreFieldWorkData(Request $request, Report $report)
    {
        $report->deleteReportTransit();
        $report->deleteReportCme();
        $report->deleteAdminPurpose();
        $rules = [
            'visitable_id' => "nullable|array",
            'chemist_id' => "nullable|array",
            "visit_id" => "array",
            "visit_id.*" => 'integer|in:1,2',
            "medicine_id" => "nullable|array",
            "medicine_id.*" => "nullable|array",
            "medicine_id.*.*" => "nullable|integer|exists:" . Medicine::class . ",id",
            "employee_id" => "nullable|array",
            "employee_id.*" => "nullable|array",
            "employee_id.*.*" => "nullable|integer|exists:" . Employee::class . ",id",
            "remark_visitables" => "array",
            "remark_visitables.*" => "nullable|string"
        ];
        $visits = collect($request->visit_id)->filter(function ($val, $key) {
            return intval($val) > 1;
        });
        if ($visits->count() < 1) {
            return response()->json([
                'message' => "The given data was invalid.",
                "errors" => [
                    "location_id0" => "At least One Doctor, Cip or Chemist should have visited"
                ]
            ], 422);
        }

        foreach($request->visit_id as $i => $val){
            if($val == 2 && !(isset($request->medicine_id) || !isset( $request->medicine_id[$i]) || collect($request->medicine_id[$i])->filter()->count() == 0)){
                return response()->json([
                    'message' => "The given data was invalid.",
                    "errors" => [
                        "location_id0" => "At least One Medicine should be selected for each person visited"
                    ]
                ], 422);
            }
            if($val == 2 && (!isset($request->remark_visitables) || !isset($request->remark_visitables[$i]))){
                return response()->json([
                    'message' => "The given data was invalid.",
                    "errors" => [
                        "location_id0" => "At least Some remarks should be given for each person visited"
                    ]
                ], 422);
            }
            // if($val == 2 &&( (!isset($values["visitable_id"]) || !isset($values["visitable_id"][$i])) && (!isset($values["chemist_id"]) || !isset($values["chemist_id"][$i])) )){
            //     return response()->json([
            //         'message' => "The given data was invalid.",
            //         "errors" => [
            //             "visitable_id.".$i => "Doctor / Cip / Chemist not present"
            //         ]
            //     ], 422);
            // }
        }

        $retVal = $this->StoreCommonReportData($request, $report, $rules);
        $report = $retVal->report;
        $values = $retVal->values;
        $visitables = array();
        foreach ($values["visit_id"] as $i => $visit) {
            $locationId = - 1;
            if ($visit == 2) {
                if (isset($values["visitable_id"]) && isset($values["visitable_id"][$i])) {
                    $ids = explode("_", $values["visitable_id"][$i]);
                    $locationId = $ids[0];
                    $count = isset($visitables[$locationId]) ? count($visitables[$locationId]) : 0;
                    $visitables[$locationId][$count]["visitable"] = $ids[1];
                }
                if (isset($values["chemist_id"]) && isset($values["chemist_id"][$i])) {
                    $ids = explode("_", $values["chemist_id"][$i]);
                    $locationId = $ids[0];
                    $count = isset($visitables[$locationId]) ? count($visitables[$locationId]) : 0;
                    $visitables[$locationId][$count]["chemist"] = $ids[1];
                }
                if ($locationId > 0) {
                    $visitables[$locationId][$count]["remarks"] = $values["remark_visitables"][$i];
                    $visitables[$locationId][$count]["medicines"] = collect($values["medicine_id"][$i])->filter(function ($value, $key) {
                        return $value != null;
                    })->all();
                    if (isset($values["employee_id"][$i])) {
                        $visitables[$locationId][$count]["employees"] = collect($values["employee_id"][$i])->filter(function ($value, $key) {
                            return $value != null;
                        })->all();
                    } else {
                        $visitables[$locationId][$count]["employees"] = array();
                    }
                }
            }
        }

        if (isset($request->lat)) {
            $values["geo_location"]["lat"] = $request->lat;
            $values["geo_location"]["long"] = $request->long;
        }

        $locationIds = collect($visitables)->keys()->all();

        if (isset($values["geo_location"])) {
            $this->storeLocationReports($report, $locationIds, $visitables, $values["geo_location"]);
        } else {
            foreach ($report->locationReports as $locationReport) {
                if (! in_array($locationReport->Location->id, $locationIds)) {
                    $locationReport->delete();
                }
            }
            $this->storeLocationReports($report, $locationIds, $visitables);
        }
        $values['fieldLocation']= $locationIds;
        $this->saveReportAllowance($report, $values);
        $msg = 'Great! Report Successfully Stored ';
        return response()->json([
            'message' => $msg
        ], 201);
    }

    public function saveReportAllowance(Report $report, array $values){
        $user=Auth::user();
        $allowances=Allowence::where("designation_id", $user->designation->id)->first();
        // dd($allowances);
        if($values['type_id']!=3 && $values['type_id']!=9 && $values['type_id']!=10)
        {
            $location_type=$user->locations->where("id", $values["location_id"])->first()->pivot->location_type;
            $reportAllowence=$report->reportAllowance??new ReportAllowence();
            if($location_type==3){
                $reportAllowence->report()->associate($report);
                $reportAllowence->daily_allowence=$allowances->hq_allowence;
                $reportAllowence->tr_allowence=0;
                $reportAllowence->save();
            }else{
                if($location_type==4){
                    // $reportAllowence=new ReportAllowence;
                    $reportAllowence->report()->associate($report);
                    $reportAllowence->daily_allowence=$allowances->ex_st_allowence;
                    $reportAllowence->tr_allowence=$this->getDistance($user->headQuarter->first()->id,$values['location_id'])*2*$allowances->tr_allowence;
                    $reportAllowence->save();
                }
                if($location_type==5){
                    // $reportAllowence=new ReportAllowence;
                    $reportAllowence->report()->associate($report);
                    $reportAllowence->daily_allowence=$allowances->out_st_allowence;
                    $reportAllowence->tr_allowence=$this->getDistance($user->headQuarter->first()->id,$values['location_id'])*2*$allowances->tr_allowence;
                    $reportAllowence->save();
                }

            }

        }
        if($values['type_id']==3 ){
            $reportAllowence=$report->reportAllowance??new ReportAllowence();
            $location_typeTo=$user->locations->where("id", $values["location_idTo"])->first()->pivot->location_type;
            $location_typeFrom=$user->locations->where("id", $values["location_idFrom"])->first()->pivot->location_type;
            if($location_typeFrom==5){
                $reportAllowence->report()->associate($report);
                if($location_typeTo==3){
                    $reportAllowence->daily_allowence=$allowances->hq_allowence;
                }
                if($location_typeTo==4){
                    $reportAllowence->daily_allowence=$allowances->ex_st_allowence;
                }
                $reportAllowence->tr_allowence=$this->getDistance($user->headQuarter->first(),$values['location_idFrom'])*$allowances->tr_allowence;
                $reportAllowence->save();
            }
            if($location_typeTo==5){
                $reportAllowence->report()->associate($report);
                $reportAllowence->daily_allowence=$allowances->out_st_allowence;
                $reportAllowence->tr_allowence=$this->getDistance($user->headQuarter->first(),$values['location_idTo'])*$allowances->tr_allowence;
                $reportAllowence->save();
            }
        }
        if($values['type_id']==10 ){
            $reportAllowence=$report->reportAllowance??new ReportAllowence();
            $distance=0;
           foreach ($values['fieldLocation'] as $locationId) {
            if($distance<$this->getDistance($user->headQuarter->first()->id,$locationId))
            {
                $distance=$this->getDistance($user->headQuarter->first()->id,$locationId);
            }
           }
            $reportAllowence->report()->associate($report);
            $reportAllowence->daily_allowence=max(array($allowances->out_st_allowence,$allowances->ex_st_allowence,$allowances->hq_allowence));
            $reportAllowence->tr_allowence=$distance*2*$allowances->tr_allowence;
            $reportAllowence->save();
        }

    }
    private function getDistance($location_id1,$location_id2){

            $sfc = Sfc::whereIn(
                "location_id1",[
                    $location_id1,
                    $location_id2
                ])->whereIn(
                "location_id2",[
                $location_id1,
                $location_id2,
            ])->get()->first();
            if($sfc==null){
                return 0;
            }else{
               return $sfc->distance;
            }
    }

    private function storeLocationReports(Report $report, array $locationIds, array $visitables, array $geoLocation = null)
    {
        foreach ($locationIds as $locationId) {
            $locationReport = $report->locationReports->filter(function ($item, $key) use ($locationId) {
                return $item->Location->id == $locationId;
            })->first();
            // dd($locationReport);
            if ($locationReport == null) {
                $locationReport = new LocationReport();
            }
            $this->storeLocationReportWithVisitable($locationReport, $report, $locationId, $visitables[$locationId], $geoLocation);
        }
    }

    private function storeLocationReportTransit(LocationReportTransit $LocationPlanTransit, LocationReport $locationPlan, string $transitType)
    {
        $LocationPlanTransit->LocationPlan()->associate($locationPlan);
        $LocationPlanTransit->transitType = $transitType;
        $LocationPlanTransit->save();
    }

    private function storeReportTransit(ReportTransitDetails $reportTransit, Report $report, float $distance, string $transport_mode)
    {
        $reportTransit->reports()->associate($report);
        $reportTransit->distance = $distance;
        $reportTransit->transport_mode = $transport_mode;
        $reportTransit->save();
    }

    private function storeReportCme(ReportCmeDetails $reportCme, Report $report, float $cost, int $visit_count)
    {
        $reportCme->reports()->associate($report);
        $reportCme->cost = $cost;
        $reportCme->visit_count = $visit_count;
        $reportCme->save();
    }

    private function storeReportAdmin(ReportAdminDetails $reports_admin, Report $report, string $purpose)
    {
        $reports_admin->reports()->associate($report);
        $reports_admin->purpouse = $purpose;
        $reports_admin->save();
    }

    private function storeLocationReport(LocationReport $locationReport, Report $report, int $locationId)
    {
        $locationReport->reports()->associate($report);
        $locationReport->Location()->associate($locationId);
        $locationReport->save();
    }

    private function storeReportModel(array $values, Report $report): Report
    {
        $report->work()->associate($values["type_id"]);
        $report->duration = Utility::getDurationName($values["duration"]);
        $report->report_date = $values["report_date"];
        $report->remarks = $values["remarks"];
        $report->employee_id = Auth::user()->id;
        $report->save();
        return $report;
    }

    private function checkForDoubleReport(array $values, Report $report)
    {
        if ($values["duration"] == 1) {
            $reports = Report::where("report_date", $values["report_date"])->where("id", "<>", $report->id)
                ->where("employee_id", "=", Auth::user()->id)
                ->get();
            foreach ($reports as $report) {
                $report->delete();
            }
        }
    }

    private function checkForSubmitPermissionReport(array $values)
    {
        $today = Carbon::today();
    }

    private function getReportValidationRule(array $rules): array
    {
        $rules['type_id'] = 'required';
        $rules['duration'] = 'required|in:1,2';
        $rules['report_date'] = 'required';
        $rules["remarks"] = "required";
        return $rules;
    }

    public function storeReport(Request $request, Report $report = null)
    {
        if ($report == null) {
            $report = new Report();
        }
        switch ($request->type_id) {
            case 1:
                return $this->StoreReportAdminData($request, $report);
            case 2:
                return $this->StoreReportCmeData($request, $report);
            case 3:
                return $this->StoreReportTransitData($request, $report);
            case 5:
            case 6:
            case 11:
                return $this->StoreReportClosingWorkCnfCycleMeetingData($request, $report);
            case 8:
                return $this->StoreReportCampData($request, $report);
            case 9:
                return $this->StoreReportLeaveData($request, $report);
            case 10:
                return $this->StoreFieldWorkData($request, $report);
            default:
                # code...
                break;
        }
    }

    private function getcalenderDetails($carbon)
    {
        $user = Auth::user();
        $date = $carbon->clone();
        $year = $carbon->year;
        $month = $carbon->englishMonth;
        $day = $carbon->firstOfMonth()->day;
        $firstday = $carbon->dayOfWeekIso;
        $totalDay = $carbon->daysInMonth;
        $plan = $user->getMonthPlan("employee.plan.showPlanReport", $carbon);
        $report = $user->getMonthReport("employee.report.showMonthReport", $carbon);
        $holiday = $user->getHolidayPlan("employee.plan.show", $carbon);
        return response()->json([
            "type" => "reportCalender",
            "csrf" => csrf_token(),
            "plans" => $plan,
            "report" => $report,
            "carbon" => $date,
            "year" => $year,
            "monthNo" => $date->month,
            "month" => $month,
            "day" => $day,
            "firstday" => $firstday,
            "totalDay" => $totalDay,
            "dashboardUrl" => route("employee.dashboard"),
            'storeUrl' => route("employee.report.store"),
            "works" => Work::getAllWorks(),
            "durations" => Utility::getDuration(),
            "holidays" => $holiday,
            "preMnUrl" => route("employee.report.showPreviousCalender", $date),
            "nextMnUrl" => route("employee.report.showNextCalender", $date),
            // "adminHQ"=>$user->getHq(),
            "disabled" => $this->getPermissions($date->firstOfMonth())
        ]);
    }

    public function showMonthReport(Request $request, Report $report)
    {
        $permissions = Permission::where("valid", ">=", Carbon::now())->where("endDate", ">=", $report->report_date)
            ->where("sectionName", "=", '2')
            ->where("employee_id", "=", $report->employee->id)
            ->where("startDate", "<=", $report->report_date)
            ->get();
        $disabled = false;
        if (Utility::checkDisallowedDateReport(Carbon::createFromFormat("Y-m-d", $report->report_date))) {
            if (Utility::isDisabled(Carbon::createFromFormat("Y-m-d", $report->report_date), $permissions)) {
                $disabled = true;
            }
        }
        $status = '';
        $user = $report->employee;

        if ($user->is(Auth::user())) {
            $view = 'emp';
        } elseif ($user->getAllManagers()
            ->pluck("id")
            ->contains(Auth::user()->id)) {
            $view = 'admin';
            if (get_class(Auth::user()) == User::class) {
                $status = route("admin.report.status", $report);
            } else {
                $status = route("employee.report.status", $report);
            }
        } else {
            return response()->json([
                'msg' => "You are not allowed to see this report"
            ], 403);
        }

        if (isset($request->lat)) {
            $geoLocation["lat"] = $request->lat;
            $geoLocation["long"] = $request->long;
        }

        $fieldworks = ReportFieldwork::where('work_id', '=', $report->type_id)->get();
        return response()->json([
            'reports' => $report->getRequiredDataCAlenderReport("employee.report.store"),
            'type' => 'reportDateForm',
            'view' => $view,
            'statusUrl' => $status,
            "csrf" => csrf_token(),
            "works" => Work::getAllWorks(),
            "durations" => Utility::getDuration(),
            "content" => Utility::getFieldWorkDetails($fieldworks, $user, $report->type_id, $geoLocation ?? null, $report),
            "disabled" => $disabled
        ], 201);
    }

    private function getPermissions(Carbon $firstDate): array
    {
        $endDate = $firstDate->clone();
        $endDate->addMonth()->subDay();
        $currentDate = Carbon::now();
        $permissions = Permission::where("valid", ">=", $currentDate)->where("endDate", ">=", $firstDate)
            ->where("sectionName", "=", '2')
            ->where("employee_id", "=", Auth::user()->id)
            ->where("startDate", "<=", $endDate)
            ->get();
        $returnValue = [];
        while ($firstDate->lessThanOrEqualTo($endDate)) {
            if (Utility::checkDisallowedDateReport($firstDate)) {
                if (Utility::isDisabled($firstDate, $permissions)) {
                    $returnValue[] = $firstDate->day;
                }
            }
            $firstDate->addDay();
        }
        return $returnValue;
    }

    public function showPreviousCalender($monthYear)
    {
        return $this->getcalenderDetails(Carbon::createFromFormat('Y-m-d H:i:s', $monthYear)->subMonth());
    }

    public function showNextCalender($monthYear)
    {
        return $this->getcalenderDetails(Carbon::createFromFormat('Y-m-d H:i:s', $monthYear)->addMonth());
    }

    public function nextMonthReport()
    {
        $today = Carbon::today();
        return $this->getcalenderDetails($today);
    }

    private function storeSingleLocation(Report $report, int $locationId)
    {
        $locationReports = $report->locationReports;
        if ($locationReports->count() == 0) {
            $locationReport = new LocationReport();
            $this->storeLocationReport($locationReport, $report, $locationId);
        } else {
            foreach ($locationReports as $i => $locationReport) {
                if ($i != 0) {
                    $locationReport->delete();
                } else {
                    $locationReport->deleteTransits();
                    $locationReport->deleteVisitables();
                    $this->storeLocationReport($locationReport, $report, $locationId);
                }
            }
        }
    }
}

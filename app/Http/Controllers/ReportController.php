<?php
namespace App\Http\Controllers;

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
        if (isset($selectedEmployee)) {
            $responseArray["reportDates"] = $this->getReportDates($selectedEmployee, $responseArray["reportMonthYears"]["selected"], $request->selected_date);
        }
        if (isset($selectedEmployee)) {
            $responseArray["reports"] = $this->getReports($selectedEmployee, $responseArray["reportMonthYears"]["selected"], $responseArray["reportDates"]["selected"], $request->page);
        }

        $responseArray["type"] = "reportList";
        if (get_class($user) == User::class) {
            $responseArray["url"] = route("admin.report.show");
            $responseArray["dashboardUrl"] = route("admin.dashboard");
        } else {
            $responseArray["url"] = route("employee.report.show");
            $responseArray["dashboardUrl"] = route("employee.dashboard");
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
            $employeeArray["selected"] = $selectedEmployee;
            $url = "admin.report.show";
        } else {
            $employees = $user->getAllEmployees();
            $employeeArray["selected"] = $selectedEmployee ?? $user->id;
            $url = "employee.report.show";
        }
        // $emps = collect();
        foreach ($employees as $employee) {
            $employeeArray[$employee->id] = $employee->getRequiredDataForViewReport($url);
            // $emps = $emps->concat([
            //     $emp->getRequiredData($editUrl, $statusUrl, $lastno)
            // ]);
        }
        // $employeeArray[$employee->id]
        $employeesArray["employees"] = $employeeArray;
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

    private function getReports(Employee $employee, $selectedMonth, $selectedDate, $page)
    {
        if ($page == null)
            $page = 1;
        $count = 7;
        $date = date('Y-m-d', strtotime($selectedDate . '-' . $selectedMonth));
        $reports = $employee->reports/*->load(["visitable"])*/->where("report_date", $date);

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
                $show="admin.report.showMonthReport";
            } else {
                $status = "employee.report.status";
                $show="employee.report.showMonthReport";
            }

            $rep = $rep->concat([
                $report->getRequiredData($lastno,$status,$show)
            ]);
        }
        // dd($rep, $reports);
        $parameters = array();
        if (! empty($search)) {
            $parameters["search"] = $search;
        }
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
    public function statusReport(Report $report,$value)
    {
        $report->status=$value;
        $report->save();
       return response()->json(['message'=>'Status Update Succesfully'],201);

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

    private function StoreCommonReportData(Request $request, Report $report, Array $rules)
    {
        $valueslocation_id = $request->validate($rules);

        $rules = $this->getReportValidationRule($rules);
        $values = $request->validate($rules);
        $this->checkForSubmitPermissionReport($values);
        $this->checkForDoubleReport($values, $report);
        $report = $this->storeReportModel($values, $report);
        if (($values['type_id'] != 3) && ($values['type_id'] != 10) && ($values['type_id'] != 8) && ($values['type_id'] != 9)) {
            $locationReports = $report->locationReports;
            if ($locationReports->count() == 0) {
                $locationReport = new LocationReport();
                $this->storeLocationReport($locationReport, $report, $valueslocation_id["location_id"]);
            } else {
                foreach ($locationReports as $i => $locationReport) {
                    if ($i != 0) {
                        $locationReport->delete();
                    } else {
                        $locationReport->deleteTransits();
                        $locationReport->deleteVisitables();
                        $this->storeLocationReport($locationReport, $report, $valueslocation_id["location_id"]);
                    }
                }
            }
        } else if ($values['type_id'] == 3) {
            $locationReports = $report->locationReports;
            $count = $locationReports->count() < 2 ? 1 : $locationReports->count() - 1;
            for (; $count > - 1; $count --) {
                if ($count > 1) {
                    $locationReports[$count]->delete();
                } else {
                    $locationTypeName = ($count == 0) ? "location_idTo" : "location_idFrom";
                    $locationType = ($count == 0) ? "to" : "from";
                    $locationReport = $LocationReports[$count] ?? new LocationReport();
                    $locationReport->deleteVisitables();
                    $this->storeLocationReport($locationReport, $report, $values[$locationTypeName]);
                    $locationReportTransit = $locationReport->locationPlanTransits ?? new LocationReportTransit();
                    $this->storeLocationReportTransit($locationReportTransit, $locationReport, $locationType);
                }
            }
        } else if ($values['type_id'] == 8) {
            $locationReports = $report->locationReports;
            if ($locationReports->count() == 0) {
                $locationReport = new LocationReport();
                $this->storeLocationReport($locationReport, $report, $values["location_id"]);
                $this->storeLocationReportVisitable($locationReport, Visitable::find($values['visitable_id']), $values['remarks']);
            } else {
                foreach ($locationReports as $i => $locationReport) {
                    if ($i != 0) {
                        $locationReport->delete();
                    } else {
                        $this->storeLocationReport($locationReport, $report, $values["location_id"]);
                        $locationReport->deleteTransits();
                        $locationReport->deleteVisitables();
                        $this->storeLocationReportVisitable($locationReport, Visitable::find($values['visitable_id']), $values['remarks']);
                    }
                }
            }
        }else if ($values['type_id'] == 10){
            $visits = collect($values["visit_id"])->filter(function ($val, $key) {
                return intval($val) > 1;
            });
            $keys = $visits->keys()->toArray();
            $visitableIds = collect($values["visitable_id"])->only($keys)->filter(function ($val,$key){
                return $val!=null;
            });
            $chemistIds = collect($values["chemist_id"])->only($keys)->filter(function ($val,$key){
                return $val!=null;
            });
            $visitableRemarks = collect($values["remark_visitables"])->only($keys);
            $medicines = collect($values["medicine_id"])->only($keys);
            $locations = array();
            $visitables = array();
            $chemists = array();

            foreach ($visitableIds as $key => $visitableId){
                $arr = explode("_", $visitableId);
                // $locations[$key] = Location::find($arr[0]);
                // $visitables[$key] = Visitable::find($arr[1]);

                // $visitables[$arr[0]][] = $arr[1];
                $locations[$key] = $arr[0];
                $visitables[$key] =$arr[1];
            }
            foreach ($chemistIds as $key => $chemistId){
                $arr = explode("_", $chemistId);
                // $locations[$key] = Location::find($arr[0]);
                // $chemists[$key] = Chemist::find($arr[1]);
                // $chemists[$arr[0]][] = $arr[1];

                $locations[$key] =$arr[0];
                $chemists[$key] = $arr[1];
            }

            $uniqueLocations = collect($locations)/*->keys()->concat(collect($chemists)->keys())*/->unique();
            // dd($keys, $locations, $visitables, $chemists, $visitableRemarks, $medicines);
            // $locationReports = $report->locationReports;
            $count = ($uniqueLocations->count() > $report->locationReports->count())?($uniqueLocations->count()):($report->locationReports->count());
            for (; $count >=0 ; $count--) {
                if(empty($uniqueLocations[$count]) && isset($report->locationReports[$count])){
                    $report->locationReports[$count]->delete();
                }else if(empty($report->locationReports[$count])&& isset($uniqueLocations[$count])){
                    $keys = collect($locations)->filter(function($val, $k){return $val == $uniqueLocations[$count];})->keys();
                    $this->storeLocationReportVisitable();
                }
            }
            // if ($count== 0) {
            //     $locationReport = new LocationReport();
            //     $this->storeLocationReport($locationReport, $report, $arr[0]);
            // } else {

            //     foreach ($locationReports as $i => $locationReport) {
            //         if ($i != 0) {
            //             $locationReport->delete();
            //         } else {
            //             $locationReport->deleteTransits();
            //             $locationReport->deleteVisitables();
            //             $this->storeLocationReport($locationReport, $report, $valueslocation_id["location_id"]);
            //         }
            //     }
            // }



            // $count = ($locationIds->count() > $plan->locationPlans->count())?($locationIds->count()-1):($plan->locationPlans->count()-1);
            // // dd($locationIds, $chemistIds, $visiableIds, $count,$plan->locationPlans->count());
            // for(;$count>=0;$count--){
            //     if(empty($locationIds[$count]) && isset($plan->locationPlans[$count])){
            //         $plan->locationPlans[$count]->delete();
            //     }else if(empty($plan->locationPlans[$count]) && isset($locationIds[$count])){
            //         $this->storeLocationPlanWithVisitables(new LocationPlan(), $plan, $locationIds[$count], isset($visiableIds[$locationIds[$count]])?$visiableIds[$locationIds[$count]]:[], isset($chemistIds[$locationIds[$count]])?$chemistIds[$locationIds[$count]]:[]);
            //     }else{
            //         $locationPlan = $plan->locationPlans[$count];
            //         $locationPlan->deleteTransits();
            //         $locationPlan->deleteVisitables();
            //         $this->storeLocationPlanWithVisitables($locationPlan, $plan, $locationIds[$count], isset($visiableIds[$locationIds[$count]])?$visiableIds[$locationIds[$count]]:[], isset($chemistIds[$locationIds[$count]])?$chemistIds[$locationIds[$count]]:[]);
            //     }
            // }

        }
        return $report;
    }

    public function StoreReportAdminData(Request $request, Report $report)
    {
        $report->deleteReportCme();
        $report->deleteReportTransit();
        $rules = [
            "location_id" => "required|integer|exists:locations,id|integer",
            "purpose" => "required|string"
        ];
        $valueslocation_id = $request->validate($rules);

        $report = $this->StoreCommonReportData($request, $report, $rules);
        $purpose = $report->adminPurpose;
        if ($purpose == null) {
            $reports_admin = new ReportAdminDetails();
            $this->storeReportAdmin($reports_admin, $report, $valueslocation_id["purpose"]);
        } else {
            $this->storeReportAdmin($report->adminPurpose, $report, $valueslocation_id["purpose"]);
        }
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
        $valueslocation_id = $request->validate($rules);
        $report = $this->StoreCommonReportData($request, $report, $rules);
        $reportCme = $report->reportCme;
        if ($reportCme == null) {
            $reportCme = new ReportCmeDetails();
            $this->storeReportCme($reportCme, $report, $valueslocation_id["cost"], $valueslocation_id["noOf"]);
        } else {
            $this->storeReportCme($report->reportCme, $report, $valueslocation_id["cost"], $valueslocation_id["noOf"]);
        }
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
        $valueslocation_id = $request->validate($rules);
        $report = $this->StoreCommonReportData($request, $report, $rules);

        $reportTransit = $report->reportTransit;
        if ($reportTransit == null) {
            $reportTransit = new ReportTransitDetails();
            $this->storeReportTransit($reportTransit, $report, $valueslocation_id["km"], $valueslocation_id["mode"]);
        } else {
            $this->storeReportTransit($report->reportTransit, $report, $valueslocation_id["km"], $valueslocation_id["mode"]);
        }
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
        $report = $this->StoreCommonReportData($request, $report, $rules);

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
        $valuesvisitable_id = $request->validate($rules);
        if (! $user->getAllPlanDoctorLocation()
            ->pluck('id')
            ->contains($valuesvisitable_id['location_id'])) {
            return response()->json([
                'message' => "The given data was invalid.",
                "errors" => [
                    "location_id" => "You Cannot Camp / Campaign In This Location"
                ]
            ], 422);
        }
        if (! Location::find($valuesvisitable_id['location_id'])->getLocationDoctors(Auth::user())
            ->pluck('id')
            ->contains($valuesvisitable_id['visitable_id'])) {
            return response()->json([
                'message' => "The given data was invalid.",
                "errors" => [
                    "visitable_id" => "You Cannot Camp / Campaign For This Doctor In This Location"
                ]
            ], 422);
        }
        $report = $this->StoreCommonReportData($request, $report, $rules);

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
        $report = $this->StoreCommonReportData($request, $report, $rules);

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
//             "duration" => "required|integer|in:1,2",
            "medicine_id" => "nullable|array",
            "medicine_id.*" => "nullable|array",
            "medicine_id.*.*" => "nullable|integer|exists:" . Medicine::class . ",id",
//             "remarks" => "nullable|string",
//             "report_date" => "required|date",
//             "type_id" => "required|integer|in:10",
            "remark_visitables" => "array",
            "remark_visitables.*" => "nullable|string"
        ];
        $values = $request->validate($rules);
        $visits = collect($values["visit_id"])->filter(function ($val, $key) {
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
        // $keys = $visits->keys()->toArray();
        // $visitableIds = collect($values["visitable_id"])->only($keys);
        // $chemistIds = collect($values["chemist_id"])->only($keys);
        // $visitableRemarks = collect($values["remark_visitables"])->only($keys);
        // $medicines = collect($values["medicine_id"])->only($keys);
        // $locations = array();
        // $visitables = array();
        // $chemists = array();
        // dd($visitableIds);
        // foreach ($visitableIds as $key => $visitableId){
        //     $arr = explode("_", $visitableId);
        //     $locations[$key] = Location::find($arr[0]);
        //     $visitables[$key] = Visitable::find($arr[1]);
        // }
        // foreach ($chemistIds as $key => $chemistId){
        //     $arr = explode("_", $chemistId);
        //     $locations[$key] = Location::find($arr[0]);
        //     $chemists[$key] = Chemist::find($arr[1]);
        // }
        $report = $this->StoreCommonReportData($request, $report, $rules);

        $msg = 'Great! Report Successfully Stored ';
        return response()->json([
        'message' => $msg
        ], 201);

        // dd($keys, $locations, $visitables, $chemists, $visitableRemarks, $medicines);

//         $noChange = true;
//         if ($report == null) {
//             $report = new Report();
//         }
//         $report->report_date = $values["report_date"];
//         $report->duration = Utility::getDurationName($values["duration"]);
//         $report->remarks = $values["remarks"];
//         $report->work()->associate(Work::find($values["type_id"]));
//         $report->employee()->associate(Auth::user());
//         if ($report->isDirty()) {
//             $noChange = false;
//             $report->save();
//         }

        foreach ($visits as $i => $val) {}
        // $countchemist_id = isset($valuesvisitable_id["chemist_id"]) ? collect($valuesvisitable_id["chemist_id"])->filter(function ($value, $key) {
        // return $value !== null;
        // })->count() : 0;
        // $countvisitable_id = isset($valuesvisitable_id["visitable_id"]) ? collect($valuesvisitable_id["visitable_id"])->filter(function ($value, $key) {
        // return $value !== null;
        // })->count() : 0;
        // dd($countchemist_id, $countvisitable_id);
        // if ($countchemist_id == 0 && $countvisitable_id == 0) {
        // }
        // if ($countvisitable_id != 0) {
        // foreach ($valuesvisitable_id["visitable_id"] as $id) {
        // $idArray = explode("_", $id);
        // $location_id = $idArray[0];
        // $visitable_id = $idArray[1];
        // if (Location::find($location_id) == Null) {
        // return response()->json([
        // 'message' => "The given data was invalid.",
        // "errors" => [
        // "location_id" => "Supplied Location Id is invalid"
        // ]
        // ], 422);
        // }
        // if (Visitable::find($visitable_id) == Null) {
        // return response()->json([
        // 'message' => "The given data was invalid.",
        // "errors" => [
        // "location_id" => "Supplied Doctor/Cip is invalid"
        // ]
        // ], 422);
        // }
        // }
        // }
        // if ($countchemist_id != 0) {
        // foreach ($valuesvisitable_id["chemist_id"] as $id) {
        // $idArray = explode("_", $id);
        // $location_id = $idArray[0];
        // $chemist_id = $idArray[1];
        // if (Location::find($location_id) == Null) {
        // return response()->json([
        // 'message' => "The given data was invalid.",
        // "errors" => [
        // "location_id" => "Supplied Location Id is invalid"
        // ]
        // ], 422);
        // }
        // if (Chemist::find($chemist_id) == Null) {
        // return response()->json([
        // 'message' => "The given data was invalid.",
        // "errors" => [
        // "location_id" => "Supplied Chemist is invalid"
        // ]
        // ], 422);
        // }
        // }
        // }
        // $user = Auth::user();

        // if (! $user->getAllPlanDoctorLocation()
        // ->pluck('id')
        // ->contains($valuesvisitable_id['location_id'])) {
        // return response()->json([
        // 'message' => "The given data was invalid.",
        // "errors" => [
        // "location_id" => "You Cannot Camp / Campaign In This Location"
        // ]
        // ], 422);
        // }
        // if (! Location::find($valuesvisitable_id['location_id'])->getLocationDoctors()
        // ->pluck('id')
        // ->contains($valuesvisitable_id['visitable_id'])) {
        // return response()->json([
        // 'message' => "The given data was invalid.",
        // "errors" => [
        // "visitable_id" => "You Cannot Camp / Campaign For This Doctor In This Location"
        // ]
        // ], 422);
        // }
        // $report = $this->StoreCommonReportData($request, $report, $rules);

        // $msg = 'Great! Report Successfully Stored ';
        // return response()->json([
        // 'message' => $msg
        // ], 201);
    }

    private function storeLocationReportVisitable(LocationReport $locationPlan, Model $visitable, string $remarks)
    {
        $locationReportVisitable = new LocationReportVisitable();
        $locationReportVisitable->LocationReports()->associate($locationPlan);
        $locationReportVisitable->Visitable()->associate($visitable);
        $locationReportVisitable->remarks = $remarks;
        $locationReportVisitable->save();
    }

    // private function storeLocationReportVisitable(LocationReport $locRep, Model $visitable, string $remark, Collection $medicines){

    // }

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
            $reports = Report::where("report_date", $values["report_date"])->where("id", "<>", $report->id)->get();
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
        $rules['duration'] = 'required';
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
            //
            case 10:
                return $this->StoreFieldWorkData($request, $report);
            default:
                # code...
                break;
        }
        // $rules=[
        // 'visitable_id'=> 'required|exists:visitables,id|integer',
        // 'report_date'=>'date',
        // 'callnotes'=>'nullable',
        // 'lat'=>'nullable',
        // 'long'=>'nullable',
        // "medicine"=>"nullable|array",
        // "medicine.*"=>"nullable|exists:medicines,id",
        // ];

        // $values = $request->validate($rules);
        // $user = Auth::user();

        // if(get_class($user) == Employee::class)
        // {
        // // if(isset($values["visitable_id"])){
        // // $visitables = $user->getAllVisitables();
        // // dd($visitables);
        // // if(!$user->getAllVisitables()->pluck('id')->contains($values["visitable_id"])){
        // // return response()->json([
        // // 'message'=>"The given data was invalid.",
        // // "errors"=>[
        // // "Employee"=>"You cannot allocate this doctor/cip report",
        // // ],],422);
        // // }
        // // }

        // $reportCollection=Report::where('report_date','=',$values["report_date"])
        // ->where('visitable_id','=',$values["visitable_id"])
        // ->where('employee_id','=',$user->id)
        // ->get()->count();
        // if($reportCollection>0){
        // return response()->json([
        // 'message'=>"The given data was invalid.",
        // "errors"=>[
        // "Report"=>"Your Report exists ",
        // ],],422);
        // }

        // $report=new Report;

        // $report->employee()->associate(Auth::user());
        // $report->visitable_id = $values["visitable_id"];
        // $report->report_date = $values["report_date"];

        // $report->save();
        // if(isset($values["callnotes"])){
        // $reportcallnotes = new Reportcallnotes;
        // $reportcallnotes->id=$report->id;
        // $reportcallnotes->callnotes=$values["callnotes"];
        // $reportcallnotes->save();
        // }

        // if(isset($values["lat"]) && isset($values["long"])){
        // $locationReports = new locationReports;
        // $locationReports->id=$report->id;
        // $locationReports->lat=$values["lat"];
        // $locationReports->long=$values["long"];
        // $locationReports->save();
        // }

        // if(isset($values["medicine"]) && count($values["medicine"]) > 0){
        // foreach($values["medicine"] as $medicine){
        // $report->medicines()->attach($medicine);
        // }
        // }

        // $msg='Great! Report Successfully Store ';
        // return response()->json(['message'=>$msg,],201);

        // }
    }

    private function getcalenderDetails($carbon)
    {
        $user = Auth::user();
        $date=$carbon->clone();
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
            "disabled" => $this->getPermissions($carbon->firstOfMonth())
        ]);
    }

    public function showMonthReport(Report $report = null)
    {
        // $user = Auth::user();
        // return $report->report_date;
        $permissions = Permission::where("valid", ">=", Carbon::now())->where("endDate", ">=", $report->report_date)
            ->where("sectionName", "=", '2')
            ->where("startDate", "<=", $report->report_date)
            ->get();
        $disabled = false;
        if (Utility::checkDisallowedDateReport(Carbon::createFromFormat("Y-m-d", $report->report_date))) {
            if (Utility::isDisabled(Carbon::createFromFormat("Y-m-d", $report->report_date), $permissions)) {
                $disabled = true;
            }
        }
        $status='';
            $user=$report->employee;
            dd($user,Auth::user(),$user->is(Auth::user()));
        // if ($user == Auth::user())
       if($user->is(Auth::user()))
 {
            $view='emp';
        }elseif ( $user->getAllManagers()->contains(Auth::user())) {
            $view='admin';
            if (get_class(Auth::user()) == User::class) {
                $status =route("admin.report.status",$report) ;
            } else {
                $status =route("employee.report.status", $report) ;
            }
        }
        else{
            return response()->json(['msg'=>"You are not allowed to see this report"],403);
        }

        $fieldworks = ReportFieldwork::where('work_id', '=', $report->type_id)->get();
        return response()->json([
            'reports' => $report->getRequiredDataCAlenderReport("employee.report.store"),
            'type' => 'reportDateForm', 'view'=>$view,'statusUrl'=>$status,
            "csrf" => csrf_token(),
            "works" => Work::getAllWorks(),
            "durations" => Utility::getDuration(),
            "content" => Utility::getFieldWorkDetails($fieldworks, $user),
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
            ->where("startDate", "<=", $endDate)
            ->get();
        if (Utility::checkDisallowedDate($firstDate)) {
            $returnValue = [];
            while ($firstDate->lessThanOrEqualTo($endDate)) {
                if (Utility::isDisabled($firstDate, $permissions)) {
                    $returnValue[] = $firstDate->day;
                }
                $firstDate->addDay();
            }
            // dd($returnValue);
            return $returnValue;
        } else {
            // dd($firstDate,$endDate,$currentDate);
            return [];
        }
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
}

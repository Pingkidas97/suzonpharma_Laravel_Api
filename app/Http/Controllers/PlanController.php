<?php
namespace App\Http\Controllers;

use App\Models\Chemist;
use App\Models\Employee;
use App\Models\Fieldwork;
use App\Models\Location;
use App\Models\LocationPlan;
use App\Models\LocationPlanTransit;
use App\Models\LocationPlanVisitable;
use App\Models\Permission;
use App\Models\Plan;
use App\Models\ReportFieldwork;
use App\Models\User;
use App\Models\Utility;
use App\Models\Visitable;
use App\Models\Work;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use function PHPUnit\Framework\lessThanOrEqual;
use Illuminate\Auth\Access\AuthorizationException;

class PlanController extends Controller
{

    public function showAllPlan(Request $request)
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
            $responseArray["planMonthYears"] = $this->getReportMonthYears($selectedEmployee, empty($request->month_year) ? null : $request->month_year);
        }
        // if (isset($selectedEmployee)) {
        //     $responseArray["planDates"] = $this->getPlanDates($selectedEmployee, $responseArray["planMonthYears"]["selected"], $request->selected_date);
        // }
        if (isset($selectedEmployee)) {
            $responseArray["plans"] = $this->getPlans($selectedEmployee, $responseArray["planMonthYears"]["selected"], /* $responseArray["planDates"]["selected"],  */$request->page);
        }

        $responseArray["type"] = "planList";
        if (get_class($user) == User::class) {
            $responseArray["previousurl"] = route("admin.plan.show",["employee"=>$request->employee,"month_year" =>$request->month_year, "selected_date"=> $request->selected_date]);
            $responseArray["url"] = route("admin.plan.show");
            $responseArray["dashboardUrl"] = route("admin.dashboard");
        } else {
            $responseArray["previousurl"] = route("employee.plan.showAllPlan",["employee"=>$request->employee,"month_year" =>$request->month_year, "selected_date"=> $request->selected_date]);
            $responseArray["url"] = route("employee.plan.showAllPlan");
            $responseArray["dashboardUrl"] = route("employee.dashboard");
        }
        // $responseArray["url"] =route("employee.plan.show",["employee"=>$selectedEmployee, "month_year"=>$responseArray["planMonthYears"]["selected"], "selected_date"=> $responseArray["planDates"]["selected"]]);

        return response()->json($responseArray, 200);

        if (get_class($user) == User::class || $user->getAllEmployees()
            ->pluck('id')
            ->contains($employee->id)) {

            return response()->json([
                "csrf" => csrf_token(),
                'plan' => $employee->plans->pluck('plan_date'),
                "locations" => $user->getAllLocations(),
                "type" => "plan",
                "dashboardUrl" => route("employee.dashboard"),
                "url" => route("employee.plan.showAllPlan")
            ], 200);
        }
        throw new AuthorizationException("You are not authorised to view this plan");
    }

    private function getEmployees($user, $selectedEmployee)
    {
        $employeesArray = [];
        if (get_class($user) == User::class) {
            $employees = Employee::all();
            $employeeArray["selected"] = $selectedEmployee->id ?? 0;
            $url = "admin.plan.show";
        } else {
            $employees = $user->getAllEmployees();
            $employeeArray["selected"] = $selectedEmployee ?? $user->id;
            $url = "employee.plan.showAllPlan";
        }
        // $emps = collect();
        foreach ($employees as $employee) {
            $employeeArray[$employee->id] = $employee->getRequiredDataForViewPlan($url);
            // $emps = $emps->concat([
            // $emp->getRequiredData($editUrl, $statusUrl, $lastno)
            // ]);
        }
        // $employeeArray[$employee->id]
        $employeesArray["employees"] = $employeeArray;
        // return response()->json(["employees"=>$employeeArray]);
        return $employeesArray;
    }

    private function getReportMonthYears(Employee $user, $selectedDate = null)
    {
        $dates = $user->plans->pluck('plan_date');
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
        $plan_dates["dates"] = $dates->values()->all();
        if ($selectedDate == null || ! $dates->contains($selectedDate)) {
            $selectedDate = date("M-Y", strtotime($date));
        }
        $plan_dates["selected"] = $selectedDate;

        return $plan_dates;
    }

    private function getPlanDates(Employee $employee, $selectedMonth, $selectedDate)
    {
        if ($selectedMonth == null) {
            $selectedMonth = Carbon::now()->format("M-Y");
        }
        $dates = $employee->plans->pluck("plan_date")->filter(function ($val, $i) use ($selectedMonth) {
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
        $plan_dates["selected"] = $selectedDate ?? date("d", strtotime($dates->max()));
        $plan_dates["dates"] = $dates->values()->all();
        return $plan_dates;
    }

    private function getPlans(Employee $employee, $selectedMonth, /* $selectedDate, */ $page)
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
        $plans = $employee->plans/*->load(["visitable"])*/->whereBetween("plan_date",[$startDate, $endDate])
        ->sortBy('plan_date');
        $lastPage = ($plans->count() % $count == 0 && $plans->count() > 0) ? intdiv($plans->count(), $count) : intdiv($plans->count(), $count) + 1;

        $plans = $plans->values()
            ->skip(($page - 1) * $count)
            ->take($count)
            ->all();
        $rep = collect();
        $lastno = ($page - 1) * $count;
        foreach ($plans as $plan) {
            $lastno ++;
            if (get_class(Auth::user()) == User::class) {
                // $status = "admin.plan.status";
                $show = "admin.plan.showMonthPlan";
            } else {
                // $status = "employee.plan.status";
                $show = "employee.plan.show";
            }

            $rep = $rep->concat([
                $plan->getRequiredDataForAllPlan($lastno,/*$status,*/$show)
            ]);
        }
        // dd($rep, $plans);
        $parameters = array();
        // if (! empty($search)) {
        //     $parameters["search"] = $search;
        // }
        $parameters["employee"] = $employee;
        $parameters["month_year"] = $selectedMonth;
        if (get_class(Auth::user()) == User::class) {
            $routeName = "admin.plan.show";
        } else {
            $routeName = "employee.plan.showAllPlan";
        }

        return [
            "plans" => $rep,
            "pagination" => Utility::getPagination($page, $lastPage, $parameters, $routeName)
        ];
        // return ["plans"=>($plans->values()->skip(($page-1)*$count)->take($count)->all()),"lastPage"=>$lastPage, "currentPage"=>($plans->count() == 0)?0:intval($page)];
    }

    public function showPlan(Plan $plan)
    {
        // $user = Auth::user();
        // if (get_class($user) == User::class) {

        // // if($employee==null)
        // // {
        // // return response()->json(['employees'=>Employee::all()],201);
        // // }
        // return response()->json([
        // 'plans' => $user->plans
        // ], 201);
        // }
        $permissions = Permission::where("valid", ">=", Carbon::now())->where("endDate", ">=", $plan->plan_date)
            ->where("sectionName", "=", '1')
            ->where("startDate", "<=", $plan->plan_date)
            ->where("employee_id", "=", $plan->employee_id)
            ->get();
        $planDate = Carbon::createFromFormat("Y-m-d", $plan->plan_date);
        $disabled = false;
        $disabled = (Utility::checkDisallowedDate($planDate) && Utility::isDisabled($planDate, $permissions));

        $status = '';
        $user = $plan->employee;

        if ($user->is(Auth::user())) {
            $view = 'emp';
        } elseif ($user->getAllManagers()
            ->pluck('id')
            ->contains(Auth::user()->id)) {
            $view = 'admin';
            if (get_class(Auth::user()) == User::class) {
                $status = route("admin.plan.status", $plan);
            } else {
                $status = route("employee.plan.status", $plan);
            }
        } else {
            return response()->json([
                'msg' => "You are not allowed to see this plan"
            ], 403);
        }

        $fieldworks = Fieldwork::where('work_id', '=', $plan->type_id)->get();
        return response()->json([
            'plans' => $plan->getRequiredData("employee.plan.store"),
            'type' => 'planDateForm',
            "works" => Work::getPlanWorks(),
            "durations" => Utility::getDuration(),
            "content" => Utility::getFieldWorkDetails($fieldworks, $user, $plan->type_id, null, $plan),
            "disabled" => $disabled,
            'view' => $view,
            'statusUrl' => $status,
            "csrf" => csrf_token(),
            "permissions" => $permissions
        ], 201);
    }

    public function statusPlan(Plan $plan, $value)
    {
        $plan->status = $value;
        $plan->save();
        return response()->json([
            'message' => 'Status Update Succesfully'
        ], 201);
    }

    public function showPlanReport(Request $request, Plan $plan = null)
    {
        $user = Auth::user();

        // $permissions = Permission::where("valid",">=",Carbon::now())->where("endDate",">=", $plan->plan_date)->where("startDate","<=",$plan->plan_date)->get();
        // $disabled = false;
        // if(Utility::checkDisallowedDate(Carbon::createFromFormat("Y-m-d",$plan->plan_date))){
        // if(Utility::isDisabled(Carbon::createFromFormat("Y-m-d",$plan->plan_date), $permissions)){
        // $disabled = true;
        // }
        // }
        $geoLocation = null;
        if (isset($request->lat)) {
            $geoLocation["lat"] = $request->lat;
            $geoLocation["long"] = $request->long;
        }
//         dd($geoLocation, $request);
        $fieldworks = ReportFieldwork::where('work_id', '=', $plan->type_id)->get();
        return response()->json([
            'plans' => $plan->getRequiredDataForReport("employee.report.store"),
            'type' => 'reportDateForm',
            "works" => Work::getAllWorks(),
            "durations" => Utility::getDuration(),
            "content" => Utility::getFieldWorkDetails($fieldworks, $user, $plan->type_id, $geoLocation ?? null)
            // , "disabled"=>$disabled
        ], 201);
    }

    public function StoreFieldWorkdata(Request $request, Plan $plan)
    {
        $rules = [
            // 'location_id'=>"required|array",
            // "location_id.*"=>"required|integer|exists:locations,id|integer",
            'visitable_id' => "nullable|array",
            'chemist_id' => "nullable|array"
            // "visitable_id.*"=>"required|array|size:".$size,
            // "visitable_id.*.*"=>"required|integer|exists:visitables,id|integer",
        ];
        $valuesvisitable_id = $request->validate($rules);
        $countchemist_id = isset($valuesvisitable_id["chemist_id"]) ? count($valuesvisitable_id["chemist_id"]) : 0;
        $countvisitable_id = isset($valuesvisitable_id["visitable_id"]) ? count($valuesvisitable_id["visitable_id"]) : 0;
        if ($countchemist_id == 0 && $countvisitable_id == 0) {
            return response()->json([
                'message' => "The given data was invalid.",
                "errors" => [
                    "location_id[0]" => "At least One Location is Required"
                ]
            ], 422);
        }
        // dd($valuesvisitable_id["visitable_id"]);
        if ($countvisitable_id != 0) {
            foreach ($valuesvisitable_id["visitable_id"] as $arr) {
                if ($arr == null) {
                    continue;
                }
                // foreach ($arr as $id) {
                $idArray = explode("_", $arr);
                $location_id = $idArray[0];
                $visitable_id = $idArray[1];
                if (Location::find($location_id) == Null) {
                    return response()->json([
                        'message' => "The given data was invalid.",
                        "errors" => [
                            "location_id" => "Supplied Location Id is invalid"
                        ]
                    ], 422);
                }
                if (Visitable::find($visitable_id) == Null) {
                    return response()->json([
                        'message' => "The given data was invalid.",
                        "errors" => [
                            "location_id" => "Supplied Doctor/Cip is invalid"
                        ]
                    ], 422);
                }
                // }
            }
        }
        if ($countchemist_id != 0) {
            foreach ($valuesvisitable_id["chemist_id"] as $arr) {
                if ($arr == null) {
                    continue;
                }
                // foreach ($arr as $id) {
                $idArray = explode("_", $arr);
                $location_id = $idArray[0];
                $chemist_id = $idArray[1];
                if (Location::find($location_id) == Null) {
                    return response()->json([
                        'message' => "The given data was invalid.",
                        "errors" => [
                            "location_id" => "Supplied Location Id is invalid"
                        ]
                    ], 422);
                }
                if (Chemist::find($chemist_id) == Null) {
                    return response()->json([
                        'message' => "The given data was invalid.",
                        "errors" => [
                            "location_id" => "Supplied Chemist is invalid"
                        ]
                    ], 422);
                }
                // }
            }
        }

        $rules = $this->getPlanValidationRule($rules);
        $values = $request->validate($rules);
        $this->checkForDoublePlan($values, $plan);
        $plan = $this->storePlanModel($values, $plan);

        $visiableIds = array();
        if ($countvisitable_id != 0) {
            foreach ($values["visitable_id"] as $visitable_id) {
                if ($visitable_id == null) {
                    continue;
                }
                // foreach ($visitable_id as $vId) {
                $ids = explode("_", $visitable_id);
                $visiableIds[$ids[0]][] = $ids[1];
                // }
            }
        }
        $chemistIds = array();
        if ($countchemist_id != 0) {
            foreach ($values["chemist_id"] as $chemist_id) {
                if ($chemist_id == null) {
                    continue;
                }
                // foreach ($chemist_id as $cId) {
                $ids = explode("_", $chemist_id);
                $chemistIds[$ids[0]][] = $ids[1];
                // }
            }
        }
        $locationIds = collect($visiableIds)->keys()
            ->concat(collect($chemistIds)->keys())
            ->unique()->values();

        $count = ($locationIds->count() > $plan->locationPlans->count()) ? ($locationIds->count() - 1) : ($plan->locationPlans->count() - 1);
//         dd($locationIds, $chemistIds, $visiableIds, $count,$plan->locationPlans->count());
        for (; $count >= 0; $count --) {
            if (empty($locationIds[$count]) && isset($plan->locationPlans[$count])) {
                $plan->locationPlans[$count]->delete();
            } else if (empty($plan->locationPlans[$count]) && isset($locationIds[$count])) {
                $this->storeLocationPlanWithVisitables(new LocationPlan(), $plan, $locationIds[$count], isset($visiableIds[$locationIds[$count]]) ? $visiableIds[$locationIds[$count]] : [], isset($chemistIds[$locationIds[$count]]) ? $chemistIds[$locationIds[$count]] : []);
            } else {
                $locationPlan = $plan->locationPlans[$count];
                $locationPlan->deleteTransits();
                $locationPlan->deleteVisitables();
                $this->storeLocationPlanWithVisitables($locationPlan, $plan, $locationIds[$count], isset($visiableIds[$locationIds[$count]]) ? $visiableIds[$locationIds[$count]] : [], isset($chemistIds[$locationIds[$count]]) ? $chemistIds[$locationIds[$count]] : []);
            }
        }

        $msg = 'Great! Plan Successfully Stored ';
        return response()->json([
            'message' => $msg
        ], 201);
    }

    public function StoreTransitLocation(Request $request, Plan $plan)
    {
        $rules = [
            "location_idTo" => "required|integer|exists:locations,id|integer",
            "location_idFrom" => "required|integer|exists:locations,id|integer|different:location_idTo"
        ];

        $rules = $this->getPlanValidationRule($rules);
        $values = $request->validate($rules);
        $this->checkForDoublePlan($values, $plan);
        $plan = $this->storePlanModel($values, $plan);

        $locationplans = $plan->locationPlans;
        $count = $locationplans->count() < 2 ? 1 : $locationplans->count() - 1;
        for (; $count > - 1; $count --) {
            if ($count > 1) {
                $locationplans[$count]->delete();
            } else {
                $locationTypeName = ($count == 0) ? "location_idTo" : "location_idFrom";
                $locationType = ($count == 0) ? "to" : "from";
                $locationPlan = $locationplans[$count] ?? new LocationPlan();
                $locationPlan->deleteVisitables();
                $this->storeLocationPlan($locationPlan, $plan, $values[$locationTypeName]);
                $locationPlanTransit = $locationPlan->locationPlanTransits ?? new LocationPlanTransit();
                $this->storeLocationPlanTransit($locationPlanTransit, $locationPlan, $locationType);
            }
        }

        $msg = 'Great! Plan Successfully Stored ';
        return response()->json([
            'message' => $msg
        ], 201);
    }

    public function StoreOnlyCampLocation(Request $request, Plan $plan)
    {
        $user = Auth::user();
        $rules = [
            'location_id' => "required|integer|exists:locations,id|integer",
            'visitable_id' => "required|integer|exists:visitables,id|integer"
        ];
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

        $rules = $this->getPlanValidationRule($rules);
        $values = $request->validate($rules);
        $this->checkForDoublePlan($values, $plan);
        $plan = $this->storePlanModel($values, $plan);
        $locationplans = $plan->locationPlans;
        if ($locationplans->count() == 0) {
            $locationPlan = new LocationPlan();
            $this->storeLocationPlan($locationPlan, $plan, $valuesvisitable_id["location_id"]);
            $this->storeLocationPlanVisitable($locationPlan, Visitable::find($valuesvisitable_id['visitable_id']));
        } else {
            foreach ($locationplans as $i => $locationPlan) {
                if ($i != 0) {
                    $locationPlan->delete();
                } else {
                    $this->storeLocationPlan($locationPlan, $plan, $valuesvisitable_id["location_id"]);
                    $locationPlan->deleteTransits();
                    $locationPlan->deleteVisitables();
                    $this->storeLocationPlanVisitable($locationPlan, Visitable::find($valuesvisitable_id['visitable_id']));
                }
            }
        }

        $msg = 'Great! Plan Successfully Stored ';
        return response()->json([
            'message' => $msg
        ], 201);
    }

    public function StoreLeave(Request $request, Plan $plan)
    {
        $rules = [];
        $valueslocation_id = $request->validate($rules);

        $rules = $this->getPlanValidationRule($rules);
        $values = $request->validate($rules);
        $this->checkForSubmitPermissionPlan($values);
        $this->checkForDoublePlan($values, $plan);
        $plan = $this->storePlanModel($values, $plan);

        $msg = 'Great! Plan Successfully Stored ';
        return response()->json([
            'message' => $msg
        ], 201);
    }

    public function StoreOnlyOneLocation(Request $request, Plan $plan)
    {
        $rules = [
            "location_id" => "required|integer|exists:locations,id|integer"
        ];
        $valueslocation_id = $request->validate($rules);

        $rules = $this->getPlanValidationRule($rules);
        $values = $request->validate($rules);
        $this->checkForSubmitPermissionPlan($values);
        $this->checkForDoublePlan($values, $plan);
        $plan = $this->storePlanModel($values, $plan);
        $locationplans = $plan->locationPlans;
        if ($locationplans->count() == 0) {
            $locationPlan = new LocationPlan();
            $this->storeLocationPlan($locationPlan, $plan, $valueslocation_id["location_id"]);
        } else {
            foreach ($locationplans as $i => $locationPlan) {
                if ($i != 0) {
                    $locationPlan->delete();
                } else {
                    $this->storeLocationPlan($locationPlan, $plan, $valueslocation_id["location_id"]);
                }
            }
        }
        $msg = 'Great! Plan Successfully Stored ';
        return response()->json([
            'message' => $msg
        ], 201);
    }

    private function checkForDoublePlan(array $values, Plan $plan)
    {
        if ($values["duration"] == 1) {
            $plans = Plan::where("plan_date", $values["plan_date"])->where("id", "<>", $plan->id)
                ->where("employee_id", "=", Auth::user()->id)
                ->get();
            foreach ($plans as $plan) {
                $plan->delete();
            }
        }
    }

    private function checkForSubmitPermissionPlan(array $values)
    {
        $today = Carbon::today();
        // TODO
    }

    private function storeLocationPlanTransit(LocationPlanTransit $LocationPlanTransit, LocationPlan $locationPlan, string $transitType)
    {
        $LocationPlanTransit->LocationPlan()->associate($locationPlan);
        $LocationPlanTransit->transitType = $transitType;
        $LocationPlanTransit->save();
    }

    private function storeLocationPlan(LocationPlan $locationPlan, Plan $plan, int $locationId)
    {
        $locationPlan->plans()->associate($plan);
        $locationPlan->Location()->associate($locationId);
        $locationPlan->save();
    }

    private function storeLocationPlanWithVisitables(LocationPlan $locationPlan, Plan $plan, int $locationId, array $visiableIds, array $chemistIds)
    {
        $this->storeLocationPlan($locationPlan, $plan, $locationId);
        foreach ($visiableIds as $visitableId) {
            $this->storeLocationPlanVisitable($locationPlan, Visitable::find($visitableId));
        }
        foreach ($chemistIds as $chemistId) {
            $this->storeLocationPlanVisitable($locationPlan, Chemist::find($chemistId));
        }
    }

    private function storeLocationPlanVisitable(LocationPlan $locationPlan, Model $visitable)
    {
        $locationPlanVisitable = new LocationPlanVisitable();
        $locationPlanVisitable->LocationPlans()->associate($locationPlan);
        $locationPlanVisitable->Visitable()->associate($visitable);
        $locationPlanVisitable->save();
    }

    private function getPlanValidationRule(array $rules): array
    {
        $rules['type_id'] = 'required';
        $rules['duration'] = 'required';
        $rules['plan_date'] = 'required';
        return $rules;
    }

    private function storePlanModel(array $values, Plan $plan): Plan
    {
        // if($plan==null)
        // { $plan = new Plan;}
        $plan->work()->associate($values["type_id"]);
        $plan->duration = Utility::getDurationName($values["duration"]);
        $plan->plan_date = $values["plan_date"];
        $plan->employee_id = Auth::user()->id;
        $plan->save();
        return $plan;
    }

    public function storePlan(Request $request, Plan $plan = null)
    {
        if ($plan == null) {
            $plan = new Plan();
        }
        switch ($request->type_id) {
            case 1:
            case 2:
            case 5:
            case 6:
            case 11:
                return $this->StoreOnlyOneLocation($request, $plan);
            case 8:
                return $this->StoreOnlyCampLocation($request, $plan);
            case 3:
                return $this->StoreTransitLocation($request, $plan);
            case 10:
                return $this->StoreFieldWorkdata($request, $plan);
            case 9:
                return $this->StoreLeave($request, $plan);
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
        $plan = $user->getNextMonthPlan("employee.plan.show", $carbon);
        $holiday = $user->getHolidayPlan("employee.plan.show", $carbon);
        return response()->json([
            "type" => "plan",
            "csrf" => csrf_token(),
            "plans" => $plan,
            "carbon" => $date,
            "year" => $year,
            "monthNo" => $date->month,
            "month" => $month,
            "day" => $day,
            "firstday" => $firstday,
            "totalDay" => $totalDay,
            "dashboardUrl" => route("employee.dashboard"),
            'storeUrl' => route("employee.plan.store"),
            "holidays" => $holiday,
            "works" => Work::getPlanWorks(),
            "durations" => Utility::getDuration(),
            "preMnUrl" => route("employee.plan.showPreviousCalender", $date),
            "nextMnUrl" => route("employee.plan.showNextCalender", $date),
            "adminHQ" => $user->getHq(),
            "disabled" => $this->getPermissions($date->firstOfMonth())
        ]);
    }

    private function getPermissions(Carbon $firstDate): array
    {
        $endDate = $firstDate->clone();
        $endDate->addMonth()->subDay();
        $currentDate = Carbon::now();
        $permissions = Permission::where("valid", ">=", $currentDate->format("Y-m-d"))->where("endDate", ">=", $firstDate->format("Y-m-d"))
            ->where("sectionName", "=", '1')
            ->where("startDate", "<=", $endDate->format("Y-m-d"))
            ->where("employee_id", "=", Auth::user()->id)
            ->get();
        // dd($permissions,$firstDate,$endDate,$currentDate);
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

    public function nextMonthPlan()
    {
        $today = Carbon::today();
        $carbon = $today->addMonth();
        if ($today->day > 25) {
            $carbon = $today->addMonth();
        }
        return $this->getcalenderDetails($carbon);
    }
}

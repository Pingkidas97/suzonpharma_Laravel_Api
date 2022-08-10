<?php
namespace App\Http\Controllers;

use App\Mail\employeeMail;
use App\Models\Deesignation;
use App\Models\Doctor;
use App\Models\Employee;
use App\Models\Employeerole;
use App\Models\Location;
use App\Models\Plan;
use App\Models\User;
use App\Models\Utility;
use App\Models\Visitable;
use App\Models\Work;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\ValidationException;

class EmployeeApiController extends Controller
{

    public function showEmployee(Request $request, Employee $employee = null)
    {
        if ($employee == null) {
            $page = $request->page;
            $search = strtolower($request->search);
            if ($page == null)
                $page = 1;
            $count = 10;
            $employees = Employee::all();
            if ($search != null) {
                $employees = $employees->filter(function ($emp, $i) use ($search) {
                    return strpos(strtolower($emp->name), $search) !== false || strpos(strtolower($emp->email), $search) !== false || strpos($emp->phone, $search) !== false || strpos(strtolower($emp->headQuarter->first()->name), $search) !== false || strpos(strtolower($emp->designation->name), $search) !== false /* || strpos(strtolower($emp->creator->name), $search) !== false  */|| strpos(strtolower($emp->role->name), $search) !== false;
                });
            }
            $lastPage = ($employees->count() % $count == 0) ? intdiv($employees->count(), $count) : intdiv($employees->count(), $count) + 1;

            $employees = $employees->values()
                ->skip(($page - 1) * $count)
                ->take($count)
                ->all();
            $emps = collect();
            $lastno = ($page - 1) * $count;
            foreach ($employees as $emp) {
                $lastno ++;
                $editUrl = "admin.employee.show";
                $statusUrl = "admin.employee.status";
                $emps = $emps->concat([
                    $emp->getRequiredData($editUrl, $statusUrl, $lastno)
                ]);
            }

            $parameters = array();
            if (! empty($search)) {
                $parameters["search"] = $search;
            }
            $editUrl = "admin.employee.show";
            // $employee_type= Deesignation::all()->pluck('id')->first();

            // $managers=Employee::where('designation_id','=',$employee_type)->get();
            // $man = collect();
            // foreach($managers as $manager){
            // $man=$man->concat([$manager->getManagerDetails()]);
            // }
            $valuation = Deesignation::all()->pluck('valuation')->first();
            $availablevaluations = Deesignation::where('valuation', '>', $valuation)->get();
            $dees = collect();
            $emp = collect();
            foreach ($availablevaluations as $availablevaluation) {
                $dees = $dees->concat($availablevaluation->employees);
            }
            foreach ($dees as $de) {
                $emp = $emp->concat([
                    $de->getManagerDetails()
                ]);
            }

            $Deesignations = Deesignation::all();
            $dee = collect();
            foreach ($Deesignations as $Deesignation) {
                $dee = $dee->concat([
                    $Deesignation->getForEmployeeRequireData("admin.employee.deesignationValuation")
                ]);
            }

            // $location_type = Deesignation::all()->pluck('location_type')->first();

            return response()->json([
                "employees" => $emps,
                "pagination" => Utility::getPagination($page, $lastPage, $parameters, $editUrl),
                "type" => "employeeList",
                "dashboardUrl" => route("admin.dashboard"),
                "searchUrl" => route("admin.employee.show"),
                "storeUrl" => route("admin.employee.store"),
                'locations' => Location::all(),
                "roles" => Employeerole::all(),
                "employeeLocation" => Utility::getEmployeeLocationTypeArray(),
                "designations" => $dee,
                "managers" => $emp,
                "search" => $request->search,
                "csrf" => csrf_token()
            ], 201);
        }
        $valuation = $employee->designation->valuation;
        $availablevaluations = Deesignation::where('valuation', '>', $valuation)->get();
        // dd($availablevaluations);
        $dee = collect();
        $emp = collect();
        foreach ($availablevaluations as $availablevaluation) {
            $dee = $dee->concat($availablevaluation->employees);
        }
        foreach ($dee as $de) {
            $emp = $emp->concat([
                $de->getManagerDetails()
            ]);
        }

        $Deesignations = Deesignation::all();
        $dee = collect();
        foreach ($Deesignations as $Deesignation) {
            $dee = $dee->concat([
                $Deesignation->getForEmployeeRequireData("admin.employee.deesignationValuation")
            ]);
        }
        // $location_type = Deesignation::where('id', '=', $employee->designation_id)->get('location_type');

        return response()->json([
            'employee' => $employee,
            "type" => "employee",
            "roles" => Employeerole::all(),
            "dashboardUrl" => route("admin.dashboard"),
            'locations' => Location::all(),
            "designations" => $dee,
            "managers" => $emp,
            "employeeLocation" => Utility::getEmployeeLocationTypeArray(),
            "employeeHQ" => $employee->getHeadQuarter(),
            "employeeStoreLocation" => $employee->getLocationRequiredData(),
            "url" => route("admin.employee.show"),
            "csrf" => csrf_token()
        ], 201);
    }

    public function myProfile(Request $request, Employee $employee)
    {
        return response()->json([
            'employee' => $employee->getEmpDetails(),
            "roles" => Employeerole::all(),
            "type" => "myProfile",
            "employeeHQ" => $employee->getHeadQuarter(),
            "employeeStoreLocation" => $employee->getLocationRequiredData(),
            "updateUrl" => route("employee.employee.store", Auth::user())
        ], 201);
    }

    public function storeEmployee(Request $request, Employee $employee = null)
    {
        $values = [];
        $user = Auth::user();
        if (get_class($user) == Employee::class) {
            $rules = [
                'phone' => 'required|digits_between:10,15|unique:employees,phone' . (isset($employee) ? "," . $employee->id : "") . "|prohibits:name,email,doj,location_id,designation_id,manager_id,status"
            ];
            $values = $request->validate($rules);
        }
        if (get_class($user) == User::class) {
            $date = Carbon::now()->format("Y-m-d");
            $rules = [
                'name' => 'required|string|max:255',
                'phone' => 'required|digits_between:10,15|unique:employees,phone' . (isset($employee) ? "," . $employee->id : ""),
                'email' => 'required|email|max:255|unique:employees,email' . (isset($employee) ? "," . $employee->id : ""),
                'doj' => 'required|date|before:' . $date,
                'headQuarter' => 'required|exists:locations,id|integer',
                'designation_id' => 'required|exists:deesignations,id|integer',
                'role_id' => 'required|exists:employeeroles,id|integer',
                'manager_id' => 'nullable|exists:employees,id|integer',
                'status' => 'nullable',
                'location_id' => "nullable|array",
                'location_type' => "nullable|array",
                "location_type.*" => "nullable|integer|in:4,5",
                "location_id.*" => "nullable|integer|exists:locations,id|integer"
            ];
            $values = $request->validate($rules);
        }
        // $employeemsg=[
        // 'name.required' => 'Name is required',
        // 'role.required' => 'Role is required'
        // ];
        // $values = $request->validate($rules, $employeemsg);

        // $user = Auth::user();
        if (get_class($user) == User::class) {

            if ($employee == null || $employee->email != $request->email) {
                if ($employee == null) {
                    $employee = new employee();
                }
                $details['pwd'] = Utility::generatePassword();
                $details['email'] = $request->email;
                Mail::to($request->email)->send(new employeeMail($details));
                $employee->password = Hash::make($details['pwd']);
                // $employee->password=Hash::make('1234');
                if (Mail::failures()) {
                    dd(Mail::failures());
                    return response()->Fail('Sorry! Please try again latter');
                }
            }

            $employee->name = $values["name"];
            $employee->doj = $values["doj"];
            $employee->email = $values["email"];
            $employee->status = $values["status"] ?? 1;
            $employee->phone = $values["phone"];
            $employee->designation()->associate(Deesignation::find($values["designation_id"]));
            $employee->role()->associate(Employeerole::find($values["role_id"]));
            $employee->manager()->associate(Employee::find($values["manager_id"]));
            // $employee->headQuarter()->associate(Location::find($values["location_id"]));
            $employee->creator()->associate(Auth::user());
        }
        if (get_class($user) == Employee::class) {
            $employee->phone = $values["phone"];
        }

        $employee->save();
        if (get_class($user) == User::class) {
            $headQuarter = $employee->headQuarter->first();
            if ($headQuarter == null || $headQuarter->id != $values["headQuarter"]) {
                if ($headQuarter != null) {
                    $employee->locations()->detach($headQuarter);
                }
                $employee->locations()->attach($values["headQuarter"], [
                    "location_type" => 3
                ]);
            }
            if (isset($values["location_id"])) {
                foreach ($employee->locations as $location) {
                    if ($location->pivot->location_type !== 3 && ! in_array($location->id, $values["location_id"])) {
                        $employee->locations()->detach($location);
                    }
                }

                foreach ($values["location_id"] as $i => $location_id) {
                    $exLocation = $employee->locations->where("id", "=", $location_id)->first();
                    if ($exLocation == null) {
                        $employee->locations()->attach($location_id, [
                            "location_type" => $values["location_type"][$i]
                        ]);
                    } elseif ($exLocation->pivot->location_type != $values["location_type"][$i]) {
                        $employee->locations()->updateExistingPivot($location_id, [
                            "location_type" => $values["location_type"][$i]
                        ]);
                    }
                }
            }
        }

        $msg1 = 'Mail Sent Successfully';
        $msg = 'Great! employee Successfully Stored ';
        return response()->json([
            'message' => $msg,
            'email' => $msg1
        ], 201);
    }

    public function changePasswordEmployee(Request $request)
    {
        $employee = Auth::user();
        $rules = [
            'old_password' => 'required|max:255|min:8',
            'new_password' => 'required|max:255|min:8',
            'confirm_password' => 'required_with:new_password|same:new_password|max:255|min:8'
        ];
        $values = $request->validate($rules);

        if (! Hash::check($values["old_password"], $employee->password)) {
            return response()->json([
                'message' => "The given data was invalid.",
                "errors" => [
                    "old_password" => "Old Password Is Not Equal.Please Provide Correct Password"
                ]
            ], 422);
        } else {
            Auth::user()->password = Hash::make($values['confirm_password']);
            Auth::user()->save();
            $msg = 'Great! Password Successfully Changed';
            return response()->json([
                'message' => $msg,
                "logoutUrl" => route("employee.logout")
            ], 201);
        }
    }

    public function statusEmployee(Employee $employee)
    {
        $employee->status = ($employee->status == 1) ? 0 : 1;
        $employee->save();
        if ($employee->status == 0) {
            DB::table("personal_access_tokens")->where("tokenable_id", "=", $employee->id)
                ->where("tokenable_type", "=", Employee::class)
                ->delete();
        }
        return response()->json([
            'message' => 'Status Update Succesfully'
        ], 201);
    }

    public function deesignationValuation(int $id)
    {
        $availablevaluations = Deesignation::where('valuation', '>', $id)->get();
        $dee = collect();
        $emp = collect();
        foreach ($availablevaluations as $availablevaluation) {
            $dee = $dee->concat($availablevaluation->employees);
        }
        foreach ($dee as $de) {
            $emp = $emp->concat([
                $de->getManagerDetails()
            ]);
        }
        return response()->json([
            'managers' => $emp,
            'type' => 'deesignationValuation'
        ], 201);
    }

    public function forgotPassword(Request $request)
    {
        $request->validate([
            'email' => 'required|email'
        ]);

        $employee = Employee::where('email', $request->email)->first();
        if (! $employee) {
            throw ValidationException::withMessages([
                'email' => [
                    'The provided email are incorrect.'
                ]
            ]);
        }
        $details['pwd'] = Utility::generatePassword();
        $details['email'] = $request->email;
        Mail::to($request->email)->send(new employeeMail($details));
        $employee->password = Hash::make($details['pwd']);
        if (Mail::failures()) {
            dd(Mail::failures());
            return response()->Fail('Sorry! Please try again latter');
        }
        $employee->save();
        $msg1 = 'Mail Sent Successfully';
        return response()->json([
            'message' => $msg1,
            'type' => 'forgotPassword'
        ], 201);
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        $employee = Employee::where('email', $request->email)->first();
        if($employee->status == 0){
            throw ValidationException::withMessages([
                'email' => [
                    'You are not allowed to login'
                ]
            ]);
        }
        if (! $employee || ! Hash::check($request->password, $employee->password)) {
            throw ValidationException::withMessages([
                'email' => [
                    'The provided credentials are incorrect.'
                ]
            ]);
        }

        return response()->json([
            'url' => route("employee.dashboard"),
            'sidebarUrl' => route("employee.sidebar"),
            'csrf' => csrf_token(),
            "type"=>"loginSuccess",
            'token' => $employee->createToken('mobile', [
                'role:employee'
            ])->plainTextToken
        ]);
    }

    public function subordinate(Request $request, Employee $employee = null)
    {
        if ($employee == null) {
            $page = $request->page;
            $search = strtolower($request->search);
            if ($page == null)
                $page = 1;
            $count = 10;
            $user = Auth::user();
            $employees = $user->getAllEmployees();
            if ($search != null) {
                $employees = $employees->filter(function ($emp, $i) use ($search) {
                    return strpos(strtolower($emp->name), $search) !== false || strpos(strtolower($emp->email), $search) !== false || strpos($emp->phone, $search) !== false || strpos(strtolower($emp->getHeadQuarter()->name), $search) !== false || strpos(strtolower($emp->designation->name), $search) !== false || strpos(strtolower($emp->creator->name), $search) !== false || strpos(strtolower($emp->role->name), $search) !== false;
                });
            }
            $lastPage = ($employees->count() % $count == 0) ? intdiv($employees->count(), $count) : intdiv($employees->count(), $count) + 1;

            $employees = $employees->values()
                ->skip(($page - 1) * $count)
                ->take($count)
                ->all();
            $emps = collect();
            $lastno = ($page - 1) * $count;
            foreach ($employees as $employee) {
                $lastno ++;
                $editUrl = "employee.subordinate";
                $emps = $emps->concat([
                    $employee->getRequiredDataTeam($editUrl, $lastno)
                ]);
            }

            $parameters = array();
            if (! empty($search)) {
                $parameters["search"] = $search;
            }
            $editUrl = "employee.subordinate";
            $employee_type = Deesignation::all()->pluck('id')->first();

            $valuation = Deesignation::all()->pluck('valuation')->first();
            $availablevaluations = Deesignation::where('valuation', '>', $valuation)->get();
            $dees = collect();
            $emp = collect();
            foreach ($availablevaluations as $availablevaluation) {
                $dees = $dees->concat($availablevaluation->employees);
            }
            foreach ($dees as $de) {
                $emp = $emp->concat([
                    $de->getManagerDetails()
                ]);
            }

            $Deesignations = Deesignation::all();
            $dee = collect();
            foreach ($Deesignations as $Deesignation) {
                $dee = $dee->concat([
                    $Deesignation->getForEmployeeRequireData("admin.employee.deesignationValuation")
                ]);
            }

            $location_type = Deesignation::all()->pluck('location_type')->first();
            $type2 = '';
            if (get_class($user) == Employee::class) {
                $type2 = 'team';
                $dashboardUrl = route("employee.dashboard");
                $searchUrl = route("employee.subordinate");
                $storeUrl = '';
                // route("employee.subordinate.store");
            } else {
                $dashboardUrl = route("admin.dashboard");
                $searchUrl = route("admin.employee.show");
                $storeUrl = route("admin.employee.store");
            }
            return response()->json([
                "employees" => $emps,
                "pagination" => Utility::getPagination($page, $lastPage, $parameters, $editUrl),
                "type" => "employeeteamList",
                "dashboardUrl" => $dashboardUrl,
                "searchUrl" => $searchUrl,
                "storeUrl" => $storeUrl,
                'locations' => Location::all(),
                "roles" => Employeerole::all(),
                "designations" => $dee,
                "managers" => $emp,
                "search" => $request->search,
                "csrf" => csrf_token(),
                "type2" => $type2
            ], 201);
        }

        return response()->json([
            'employee' => $employee->getEmpDetails(),
            "employeeHQ" => $employee->getHeadQuarter(),
            "employeeStoreLocation" => $employee->getLocationRequiredData(),
            "roles" => Employeerole::all(),
            "type" => "myProfile",
            "type2" => "team",
            "updateUrl" => ''
            // route("employee.subordinate.store", Auth::user())
        ], 201);
    }

    public function sidebar()
    {
        $user = Auth::user();
        $employeeList = $user->getAllEmployees();
        $employeeListLength = count($employeeList);
        $employeeDashboard = array();
        $employeeDashboard[] = array(
            'name' => 'Dashboard',
            'url' => route("employee.dashboard"),
            'iconId' => 'DashboardIcon'
        );

        $employeeDashboard[] = array(
            'name' => 'Doctor',
            'url' => route("employee.doctor.show"),
            'iconId' => 'DoctorIcon'
        );

        $employeeDashboard[] = array(
            'name' => 'Cip',
            'url' => route("employee.cip.show"),
            'iconId' => 'CipIcon'
        );
        $employeeDashboard[] = array(
            'name' => 'Chemist',
            'url' => route("employee.chemist.show"),
            'iconId' => 'SubordinatesIcon'
        );
        $employeeDashboard[] = array(
            'name' => 'Location',
            'url' => route("employee.location.show"),
            'iconId' => 'LocationIcon'
        );

        $employeeDashboard[] = array(
            'name' => 'Plan',
            'url' => route("employee.plan.nextMonthPlan"),
            'iconId' => 'PlanIcon'
        );
        $employeeDashboard[] = array(
            'name' => 'Report',
            'url' => route("employee.report.nextMonthReport"),
            'iconId' => 'PlanIcon'
        );
        if ($employeeListLength > 1) {
            $employeeDashboard[] = array(
                'name' => 'Team',
                'url' => route("employee.subordinate"),
                'iconId' => 'SubordinatesIcon'
            );
        }

        $employeeDashboard[] = array(
            'name' => 'View Plan',
            'url' => route("employee.plan.showAllPlan"),
            'iconId' => 'PlanIcon'
        );

        $employeeDashboard[] = array(
            'name' => 'View Report',
            'url' => route("employee.report.show"),
            'iconId' => 'ReportIcon'
        );

        return response()->json([
            'sidebar' => $employeeDashboard,
            "type" => "sidebar",
            "section" => "",
            "name" => Auth::user()->name,
            "logoutUrl" => route("employee.logout"),
            "csrf" => csrf_token(),
            "changePasswordUrl" => route("employee.employee.changePassword", Auth::user()),
            "profileUrl" => route("employee.employee.show", Auth::user())
        ]);
    }

    private function getcalenderDetails($carbon, $date)
    {
        $user = Auth::user();
        $monthnumber = $carbon->month;
        $month = $carbon->englishMonth;
        $year = $carbon->year;
        $day = 0;
        $firstday = $carbon->subDays($carbon->day - 1)->dayOfWeekIso;
        // return $firstday;
        $totalDay = $carbon->daysInMonth;
        $startDate = Carbon::now();
        if ($monthnumber == $startDate->month) {
            $day = $startDate->day;
        }
        $showDate = '';
        if ($date == null) {
            $showDate = date_format(Carbon::now(), "d-M,Y");
            $plan_date = $startDate->toDateString();
        } else {
            $showDate = Carbon::createFromFormat("Y-m-d", $date)->format("d-M, Y");
            $plan_date = $date;
        }

        $endDate = Carbon::now()->addDays(7);
        // return $endDate->month;
        $visitableDob = DB::table('dashboard_informations')->select('visitable_name', 'type', 'dob')
            ->whereBetween('dob_daymonth', [
            $startDate->month . $startDate->day,
            $endDate->month . $endDate->format("d")
        ])
            ->where('user_id', '=', $user->id)
            ->orderBy('dob_daymonth')
            ->get();

        $visitableAnni = DB::table('dashboard_informations')->select('visitable_name', 'type', 'anniversary')
            ->whereBetween('ann_daymonth', [
            $startDate->month . $startDate->day,
            $endDate->month . $endDate->format("d")
        ])
            ->where('user_id', '=', $user->id)
            ->orderBy('ann_daymonth')
            ->get();
        $month_year = $startDate->format("F") . ' - ' . $startDate->format("Y");
        // $subQuery = DB::table("visit_target")->where('month_year',$month_year);
        // $visitableVisit=DB::table("visitables as v")->join("employee_visitable as ev", "v.id", "=", "ev.visitable_id")
        // ->leftJoin("cips","cips.id","=","v.id")
        // ->leftJoinSub($subQuery, 'vt',["ev.employee_id"=>"vt.employee_id","ev.visitable_id"=>"vt.visitable_id"])
        // ->selectRaw('v.name,vt.visit_count,vt.visit_target,case when cips.id IS NULL THEN \'DOCTOR\' ELSE \'CIP\' END as visitable_type')
        // ->where('ev.employee_id','=', $user->id)
        // ->get();
        $visit_target_table = DB::table("visit_target")->select([
            "name",
            "visit_target",
            "visit_count",
            "visitable_type"
        ])
            ->where('employee_id', '=', $user->id)
            ->where('month_year', $month_year);

        $visitableVisit = DB::table("visitable_visit_terget as vvt")->selectRaw('name,visit_target ,\'0\' as visit_count , visitable_type')
            ->where('employee_id', '=', $user->id)
            ->whereNotIn("visitable_id", function ($query) use ($user, $month_year) {
            // DB::table("visit_target")
            $query->select('visitable_id')
                ->from("visit_target as vt")
                ->where('vt.employee_id', $user->id)
                ->where('month_year', $month_year);
        })
            ->unionAll($visit_target_table)
            ->get();

        $plan_details = Plan::where('plan_date', $plan_date)->where('employee_id', '=', $user->id)->get();
        $planDashboard = [];
        foreach ($plan_details as $planDetail) {
            $planDashboard[] = $planDetail->getRequiredDataForDashboard("employee.plan.store");
        }
        return response()->json([
            "type" => "dashboard",
            "carbon" => $carbon,
            "year" => $year,
            "month" => $month,
            "day" => $day,
            "firstday" => $firstday,
            "preMnUrl" => route("employee.dashboard.showPreviousCalender", $carbon),
            "nextMnUrl" => route("employee.dashboard.showNextCalender", $carbon),
            "totalDay" => $totalDay,
            // 'plan' => $plan,
            'doctor' => $visitableDob->where('type', '=', 'doctor')
                ->values()
                ->toArray(),
            'cip' => $visitableDob->where('type', '=', 'cip')
                ->values()
                ->toArray(),
            'doctorAnn' => $visitableAnni->where('type', '=', 'doctor')
                ->values()
                ->toArray(),
            'cipAnn' => $visitableAnni->where('type', '=', 'cip')
                ->values()
                ->toArray(),
            'planDashboard' => $planDashboard,
            'date' => $showDate,
            'sd' => $startDate,
            "url" => route("employee.dashboard"),
            "doctorVisit" => $visitableVisit->where('visitable_type', '=', 'DOCTOR')
                ->values()
                ->toArray(),
            "cipVisit" => $visitableVisit->where('visitable_type', '=', 'CIP')
                ->values()
                ->toArray(),
            'monthnumber' => str_pad($monthnumber, 2, '0', STR_PAD_LEFT)
        ]);
    }

    public function showPreviousCalender($monthYear)
    {
        return $this->getcalenderDetails(Carbon::createFromFormat('Y-m-d H:i:s', $monthYear)->subMonth(), null);
    }

    public function showNextCalender($monthYear)
    {
        return $this->getcalenderDetails(Carbon::createFromFormat('Y-m-d H:i:s', $monthYear)->addMonth(), null);
    }

    public function dashboard(Request $request, $date = null)
    {
        $carbon = new Carbon();
        return $this->getcalenderDetails($carbon, $date);
    }

    public function logout()
    {
        Auth::user()->tokens()->delete();
        return response()->json([
            'message' => 'Logged out'
        ], 210);
    }
}

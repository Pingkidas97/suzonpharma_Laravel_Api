<?php

namespace App\Http\Controllers;

use App\Mail\employeeMail;
use App\Models\Deesignation;
use App\Models\Employee;
use App\Models\Location;
use App\Models\Utility;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\ValidationException;

class EmployeeApiController extends Controller
{
    public function showEmployee(Request $request,Employee $employee=null)
    {
        if($employee==null)
        {
            $page=$request->page;
            $search=strtolower ($request->search);
            if($page == null)$page = 1;
            $count = 6;
            $employees=Employee::all();
            if($search!=null){
                $employees = $employees->filter(function($emp, $i)use($search){
                    // dump($emp, $emp->headQuarter, $emp->designation, $emp->creator);
                    return strpos(strtolower($emp->name), $search)!==false||strpos(strtolower($emp->email), $search)!==false||strpos($emp->phone, $search)!==false||strpos(strtolower($emp->headQuarter->name), $search)!==false||strpos(strtolower($emp->designation->name), $search)!==false||strpos(strtolower($emp->creator->name), $search)!==false;
                });
            }
            $lastPage = ($employees->count()%$count == 0)? intdiv($employees->count(), $count):intdiv($employees->count(), $count)+1;

            $employees=$employees->values()->skip(($page-1)*$count)->take($count)->all();
            $emps = collect();
            $lastno=($page-1)*$count;
            foreach($employees as $employee){
                $lastno++;
                $editUrl = "admin.employee.show";
                $statusUrl = "admin.employee.status";
                $emps=$emps->concat([$employee->getRequiredData($editUrl,$statusUrl,$lastno)]);
            }

            $parameters = array();
            if(!empty($search)){
                $parameters["search"] = $search;
            }
            $editUrl = "admin.employee.show";

            return response()->json(["employees"=>$emps,"pagination"=>Utility::getPagination($page,$lastPage,$parameters,$editUrl),"type"=>"employeeList","dashboardUrl"=>route("admin.dashboard"),"searchUrl"=>route("admin.employee.show"),"storeUrl"=>route("admin.employee.store"),"locations"=>Location::all(),"designations"=>Deesignation::all(),"managers"=>Employee::all(),"search"=>$request->search,"csrf"=>csrf_token()],201);

            // return response()->json(["employees"=>($employees->values()->skip(($page-1)*$count)->take($count)->all()),"lastPage"=>$lastPage, "currentPage"=>($employees->count() == 0)?0:intval($page),"type"=>"employeeList","dashboardUrl"=>route("admin.dashboard"),"url"=>route("admin.employee.show"),"csrf"=>csrf_token(),"locations"=>Location::all(),"designations"=>Deesignation::all(),"managers"=>Employee::all(),"search"=> $request->search],201);

            //return response()->json(['employees'=>Employee::all()],201);
        }

        return response()->json(['employee'=>$employee,"type"=>"employee","dashboardUrl"=>route("admin.dashboard"),'locations'=>Location::all(),"designations"=>Deesignation::all(),"managers"=>Employee::all(),"url"=>route("admin.employee.show"),"csrf"=>csrf_token()],201);
    }

    public function myProfile(Request $request,Employee $employee)
    {

        return response()->json(['employee'=>$employee->getEmpDetails(),"type"=>"myProfile","updateUrl"=>route("employee.employee.store",Auth::user())],201);
    }
    public function storeEmployee(Request $request ,Employee $employee=null)
    {
        $rules=[
            'phone' => 'required|digits_between:10,15|unique:employees,phone'.(isset($employee)?",".$employee->id:""),
            ];
        $user = Auth::user();
        if(get_class($user) == User::class){
            $rules=[
                'name' => 'required|string|max:255',
                'phone' => 'required|digits_between:10,15|unique:employees,phone'.(isset($employee)?",".$employee->id:""),
                'email' => 'required|email|max:255|unique:employees,email'.(isset($employee)?",".$employee->id:""),
                'doj'=> 'required|date',
                'location_id'=> 'required|exists:locations,id|integer',
                'designation_id'=> 'required|exists:deesignations,id|integer',
                'manager_id'=> 'required|exists:employees,id|integer',
                'status'=> 'nullable',
                ];
        }
            // $employeemsg=[
            //     'name.required' => 'Name is required',
            //     'role.required' => 'Role is required'
            // ];
            // $values = $request->validate($rules, $employeemsg);
            $values = $request->validate($rules);
            if($employee==null)
            {
                $employee = new employee;
                $details['pwd']=Utility::generatePassword();
                $details['email']=$request->email;
                Mail::to($request->email)->send(new employeeMail($details));
                $employee->password=Hash::make($details['pwd']);
                // $employee->password=Hash::make('1234');
                if (Mail::failures()) {
                    dd(Mail::failures());
                    return response()->Fail('Sorry! Please try again latter');
                }

            }

            $user = Auth::user();
            if(get_class($user) == User::class){
                $employee->name = $values["name"];
                $employee->doj = $values["doj"];
                $employee->email = $values["email"];
                $employee->status = $values["status"]??1;
                $employee->designation()->associate(Deesignation::find($values["designation_id"]));
                $employee->manager()->associate(Employee::find($values["manager_id"]));
                $employee->headQuarter()->associate(Location::find($values["location_id"]));
                $employee->creator()->associate(Auth::user());
            }
            $employee->phone = $values["phone"];

            $employee->save();
            $msg1='Mail Sent Successfully';
            $msg='Great! employee Successfully Stored ';
            return response()->json(['message'=>$msg,'email'=>$msg1],201);


    }

    public function changePasswordEmployee(Request $request )
    {
        $employee=Auth::user();
        $rules=[
            'old_password' => 'required|max:255|min:8',
            'new_password' => 'required|max:255|min:8',
            'confirm_password' => 'required_with:new_password|same:new_password|max:255|min:8',
            ];
        $values = $request->validate($rules);
        // dd(["database"=>$employee->password,'client'=>Hash::make($values["old_password"])]);
        // dd(["email"=>Auth::user()->email,"password"=>$values["old_password"], "hash"=>Hash::make($values["old_password"]), "database_password"=>Auth::user()->password]);
        // $database_old_pass=$employee->password;

        // if(Auth::validate(["email"=>Auth::user()->email,"password"=>$values["old_password"]]))
      if(Hash::check( $employee->password , $values["old_password"]))
        {

            // if($values['new_password']==$values['confirm_password'])
            // {
                Auth::user()->password=Hash::make($values['confirm_password']);
                Auth::user()->save();
                $msg='Great! employee Successfully Stored';
                return response()->json(['message'=>$msg,'type'=>'logoutPopup'],201);
            // }
            // else{
            //     return response()->json([
            //         'message'=>"The given data was invalid.",
            //         "errors"=>[
            //             "pass"=>"New Password & Confirm password Are Not Equal",
            //         ],],422);
            // }
        }
        else{
            return response()->json([
                'message'=>"The given data was invalid.",
                "errors"=>[
                    "old_password"=>"Old Password Is Not Equal.Please Provide Correct Password",
                ],],422);
        }
    }
    public function statusEmployee(Employee $employee)
    {
        $employee->status=($employee->status=='1')? '0':'1';
        $employee->save();
       return response()->json(['message'=>'Status Update Succesfully'],201);

    }
    public function login(Request $request)
    {

        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $employee = Employee::where('email', $request->email)->first();
        if (!$employee || !Hash::check($request->password, $employee->password)) {

        // Sreturn response()->json(Hash::make($request->password));
            throw ValidationException::withMessages([
                'email' => ['The provided credentials are incorrect.'],
            ]);
        }

        return response()->json([
            'url' => route("employee.dashboard"),
            'sidebarUrl' => route("employee.sidebar"),
            'csrf'=>csrf_token(),
            'token' => $employee->createToken('mobile', ['role:employee'])->plainTextToken
        ]);


    }
    public function subordinate(){
        $user = Auth::user();
        return response()->json(['Reports'=>$user->getAllEmployees()],201);
    }
    public function sidebar(){
        $user = Auth::user();
        $employeeList=$user->getAllEmployees();
        $employeeListLength=count($employeeList);
        $employeeDashboard= array();
        $employeeDashboard[]= array('name' => 'Dashboard', 'url' => route("employee.dashboard"), 'iconId' => 'DashboardIcon');

        $employeeDashboard[]= array('name' => 'Doctor', 'url' =>route("employee.doctor.show"), 'iconId' => 'DoctorIcon');

        $employeeDashboard[]= array('name' => 'Cip', 'url' =>route("employee.cip.show"), 'iconId' => 'CipIcon');

        $employeeDashboard[]=array('name' => 'View Report', 'url' =>route("employee.report.show"), 'iconId' => 'ReportIcon');

        $employeeDashboard[]=array('name' => 'Location', 'url' =>route("employee.location.show"), 'iconId' => 'LocationIcon');

        $employeeDashboard[]=array('name' => 'Plan', 'url' => route("employee.plan.nextMonthPlan"), 'iconId' => 'PlanIcon');

        $employeeDashboard[]=array('name' => 'Chemist', 'url' =>route("employee.chemist.show"), 'iconId' => 'SubordinatesIcon');


        if($employeeListLength>1)
            {$employeeDashboard[]=
                array('name' => 'Team', 'url' =>route("employee.subordinate"), 'iconId' => 'SubordinatesIcon');
            }

        return response()->json(['sidebar'=>$employeeDashboard,"type"=>"sidebar","name"=>Auth::user()->name,"logoutUrl"=>route("employee.logout"),"csrf"=>csrf_token(),"changePasswordUrl"=>route("employee.employee.changePassword",Auth::user()),"profileUrl"=>route("employee.employee.show",Auth::user())]);
        // return response()->json(['Reports'=>$user->getAllEmployees()],201);
        // return json_encode(Auth::user());
    //    return response()->json(["dashboard"=>view('employee.dashboard')->render(),"type"=>"dashboard"]);
    }
    public function dashboard(){
        $user = Auth::user();

        $carbon=new Carbon();
        $year=$carbon->year;
        $month=$carbon->englishMonth;
        $year=$carbon->year;
        $day=$carbon->day;
        $firstday=$carbon->subDays($day-1)->dayOfWeekIso;
        $totalDay=$carbon->daysInMonth;
        return response()->json(["type"=>"dashboard","carbon"=>$carbon,"year"=>$year,"month"=>$month,"day"=>$day,"firstday"=>$firstday,"totalDay"=>$totalDay]);
        // return response()->json(['Reports'=>$user->getAllEmployees()],201);
        // return json_encode(Auth::user());
    //    return response()->json(["dashboard"=>view('employee.dashboard')->render(),"type"=>"dashboard"]);
    }

    public function logout()
    {
        Auth::user()->tokens()->delete();
        return response()->json(['message'=>'Logged out'],210);

    }

}

<?php
namespace App\Http\Controllers;

use Illuminate\Support\Facades\Mail;
use App\Mail\UserMail;
use App\Models\Adminrole;
use App\Models\Cip;
use App\Models\Deesignation;
use App\Models\Doctor;
use App\Models\Employee;
use App\Models\User;
use App\Models\Employeerole;
use App\Models\Holiday;
use App\Models\Location;
use App\Models\Plan;
use App\Models\Report;
use App\Models\Role;
use App\Models\Sfc;
use App\Models\Utility;
use App\Models\Work;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator as FacadesValidator;
use Illuminate\Validation\ValidationException;

// success 201_________________-- error 422
class UserApiController extends Controller
{

    public function showUser(Request $request, User $user = null)
    {
        if ($user == null) {
            $page = $request->page;
            $search = strtolower($request->search);
            if ($page == null)
                $page = 1;
            $count = 10;
            $users = User::all();
            if ($search != null) {
                $users = $users->filter(function ($emp, $i) use ($search) {
                    return strpos(strtolower($emp->name), $search) !== false || strpos(strtolower($emp->email), $search) !== false || strpos(strtolower($emp->adminrole->name), $search) !== false;
                });
            }
            $lastPage = ($users->count() % $count == 0) ? intdiv($users->count(), $count) : intdiv($users->count(), $count) + 1;

            $users = $users->values()
                ->skip(($page - 1) * $count)
                ->take($count)
                ->all();
            $emps = collect();
            $lastno = ($page - 1) * $count;
            foreach ($users as $user) {
                $lastno ++;
                $editUrl = "admin.user.show";
                $statusUrl = "admin.user.status";
                $emps = $emps->concat([
                    $user->getRequiredData($editUrl, $statusUrl, $lastno)
                ]);
            }

            $parameters = array();
            if (! empty($search)) {
                $parameters["search"] = $search;
            }
            $editUrl = "admin.user.show";

            return response()->json([
                "users" => $emps,
                "pagination" => Utility::getPagination($page, $lastPage, $parameters, $editUrl),
                "type" => "adminuserlist",
                "dashboardUrl" => route("admin.dashboard"),
                "searchUrl" => route("admin.user.show"),
                "storeUrl" => route("admin.user.store"),
                "roles" => Adminrole::all(),
                "search" => $request->search,
                "csrf" => csrf_token()
            ], 201);
        }
        // return response()->json(['users'=>$user],201);
        return response()->json([
            'user' => $user,
            "type" => "adminuser",
            "roles" => Adminrole::all(),
            "dashboardUrl" => route("admin.dashboard"),
            "url" => route("admin.user.show"),
            "csrf" => csrf_token()
        ], 201);
    }

    public function storeUser(Request $request, User $user = null)
    {
        // $data=$request->all();
        $rules = [
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email' . (isset($user) ? "," . $user->id : ""),
            'role_id' => 'required|exists:adminroles,id|integer',
            'status' => 'nullable'
        ];

        $values = $request->validate($rules);
        // $validator=FacadesValidator::make($data,$rules,$usermsg);
        // if($validator->fails())
        // {
        // return response()->json($validator->errors(),422);
        // }
        // return($values['role_id']);
        if ($user == null) {
            $user = new user();
            $details['pwd'] = Utility::generatePassword();
            $details['email'] = $request->email;
            Mail::to($request->email)->send(new UserMail($details));
            $user->password = Hash::make($details['pwd']);
            // $user->password=Hash::make('1234');
            if (Mail::failures()) {
                dd(Mail::failures());
                return response()->Fail('Sorry! Please try again latter');
            }
        }

        $user->name = $values["name"];
        $user->email = $values["email"];
        $user->status = $values["status"] ?? 1;
        $user->role()->associate(Adminrole::find($values["role_id"]));
        $user->creator()->associate(Auth::user());
        $user->save();
        $msg1 = 'Mail Sent Successfully';
        $msg = 'Great! User Successfully Stored ';
        return response()->json([
            'message' => $msg,
            'email' => $msg1
        ], 201);
    }

    public function statusUser(User $user)
    {
        $user->status = ($user->status == '1') ? '0' : '1';
        $user->save();
        return response()->json([
            'message' => 'Status Update Succesfully'
        ], 201);
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        $user = User::where('email', $request->email)->first();
        if ($user->status == 0) {
            throw ValidationException::withMessages([
                'email' => [
                    'You are not allowed to login'
                ]
            ]);
        }
        if (! $user || ! Hash::check($request->password, $user->password)) {
            throw ValidationException::withMessages([
                'email' => [
                    'The provided credentials are incorrect.'
                ]
            ]);
        }

        return response()->json([
            'url' => route("admin.dashboard"),
            'sidebarUrl' => route("admin.sidebar"),
            'csrf' => csrf_token(),
            'token' => $user->createToken('mobile', [
                'role:user'
            ])->plainTextToken
        ]);
    }

    public function DashboardDetails()
    {
        $adminDashboard = array();
        $adminDashboard[] = array(
            'name' => 'Admin Role',
            'url' => route("admin.role.show"),
            'iconId' => 'RoleIcon',
            'total' => sprintf("%02d", Adminrole::all()->count())
        );
        $adminDashboard[] = array(
            'name' => 'Admin user',
            'url' => route("admin.user.show"),
            'iconId' => 'SubordinatesIcon',
            'total' => sprintf("%02d", user::all()->count())
        );
        $adminDashboard[] = array(
            'name' => 'Chemist',
            'url' => route("admin.chemist.show"),
            'iconId' => 'ChemistIcon',
            'total' => sprintf("%02d", Cip::all()->count())
        );
        $adminDashboard[] = array(
            'name' => 'Cip',
            'url' => route("admin.cip.show"),
            'iconId' => 'CipIcon',
            'total' => sprintf("%02d", Cip::all()->count())
        );
        $adminDashboard[] = array(
            'name' => 'Designation',
            'url' => route("admin.deesignation.show"),
            'iconId' => 'DesignationIcon',
            'total' => sprintf("%02d", Deesignation::all()->count())
        );
        $adminDashboard[] = array(
            'name' => 'Doctor',
            'url' => route("admin.doctor.show"),
            'iconId' => 'DoctorIcon',
            'total' => sprintf("%02d", Doctor::all()->count())
        );
        $adminDashboard[] = array(
            'name' => 'Employee',
            'url' => route("admin.employee.show"),
            'iconId' => 'SubordinatesIcon',
            'total' => sprintf("%02d", Employee::all()->count())
        );
        $adminDashboard[] = array(
            'name' => 'Employee Role',
            'url' => route("admin.employeerole.show"),
            'iconId' => 'RoleIcon',
            'total' => sprintf("%02d", Employeerole::all()->count())
        );
        $adminDashboard[] = array(
            'name' => 'Holiday',
            'url' => route("admin.holiday.show"),
            'iconId' => 'HolidayIcon',
            'total' => sprintf("%02d", Holiday::all()->count())
        );
        $adminDashboard[] = array(
            'name' => 'Location',
            'url' => route("admin.location.show"),
            'iconId' => 'LocationIcon',
            'total' => sprintf("%02d", Location::all()->count())
        );
        $adminDashboard[] = array(
            'name' => 'View Plan',
            'url' => route("admin.plan.show"),
            'iconId' => 'PlanIcon',
            'total' => sprintf("%02d", Plan::all()->count())
        );
        $adminDashboard[] = array(
            'name' => 'View Report',
            'url' => route("admin.report.show"),
            'iconId' => 'ReportIcon',
            'total' => sprintf("%02d", Report::all()->count())
        );
        $adminDashboard[] = array(
            'name' => 'S F C',
            'url' => route("admin.sfc.show"),
            'iconId' => 'WorkIcon',
            'total' => sprintf("%02d", Sfc::all()->count())
        );
        $adminDashboard[] = array(
            'name' => 'Work Type',
            'url' => route("admin.work.show"),
            'iconId' => 'WorkIcon',
            'total' => sprintf("%02d", Work::all()->count())
        );

        return $adminDashboard;
    }

    public function sidebar()
    {
        $adminDashboard = array();

        $adminDashboard[] = array(
            'name' => 'Admin Dashboard',
            'url' => route("admin.dashboard"),
            'iconId' => 'DashboardIcon'
        );
        $adminDashboard[] = array(
            'name' => 'Admin Role',
            'url' => route("admin.role.show"),
            'iconId' => 'RoleIcon'
        );
        $adminDashboard[] = array(
            'name' => 'Admin User',
            'url' => route("admin.user.show"),
            'iconId' => 'SubordinatesIcon'
        );

        $adminDashboard[] = array(
            'name' => 'Chemist',
            'url' => route("admin.chemist.show"),
            'iconId' => 'ChemistIcon'
        );
        $adminDashboard[] = array(
            'name' => 'Cip',
            'url' => route("admin.cip.show"),
            'iconId' => 'CipIcon'
        );
        $adminDashboard[] = array(
            'name' => 'Designation',
            'url' => route("admin.deesignation.show"),
            'iconId' => 'DesignationIcon'
        );
        $adminDashboard[] = array(
            'name' => 'Doctor',
            'url' => route("admin.doctor.show"),
            'iconId' => 'DoctorIcon'
        );
        $adminDashboard[] = array(
            'name' => 'Employee',
            'url' => route("admin.employee.show"),
            'iconId' => 'SubordinatesIcon'
        );
        $adminDashboard[] = array(
            'name' => 'employee Role',
            'url' => route("admin.employeerole.show"),
            'iconId' => 'RoleIcon'
        );
        $adminDashboard[] = array(
            'name' => 'Holiday',
            'url' => route("admin.holiday.show"),
            'iconId' => 'HolidayIcon'
        );
        $adminDashboard[] = array(
            'name' => 'Location',
            'url' => route("admin.location.show"),
            'iconId' => 'LocationIcon'
        );
        $adminDashboard[] = array(
            'name' => 'Medicine',
            'url' => route("admin.medicine.show"),
            'iconId' => 'PermissionIcon'
        );
        $adminDashboard[] = array(
            'name' => 'Permission',
            'url' => route("admin.permission.show"),
            'iconId' => 'PermissionIcon'
        );
        $adminDashboard[] = array(
            'name' => 'Set Allowances',
            'url' => route("admin.allowence.show",1),
            'iconId' => 'RoleIcon'
        );
        $adminDashboard[] = array(
            'name' => 'View Plan',
            'url' => route("admin.plan.show"),
            'iconId' => 'PlanIcon'
        );
        $adminDashboard[] = array(
            'name' => 'View Report',
            'url' => route("admin.report.show"),
            'iconId' => 'ReportIcon'
        );
        $adminDashboard[] = array(
            'name' => 'S f c',
            'url' => route("admin.sfc.show"),
            'iconId' => 'ReportIcon'
        );
        $adminDashboard[] = array(
            'name' => 'Work Type',
            'url' => route("admin.work.show"),
            'iconId' => 'WorkIcon'
        );

        return response()->json([
            'sidebar' => $adminDashboard,
            "type" => "sidebar",
            "section" => "admin",
            "name" => Auth::user()->name,
            "csrf" => csrf_token(),
            "changePasswordUrl" => route("admin.admin.changePassword", Auth::user()),
            "logoutUrl" => route("admin.logout")
        ]);
    }

    public function changePasswordAdmin(Request $request)
    {
        $user = Auth::user();
        $rules = [
            'old_password' => 'required|max:255|min:8',
            'new_password' => 'required|max:255|min:8',
            'confirm_password' => 'required_with:new_password|same:new_password|max:255|min:8'
        ];
        $values = $request->validate($rules);

        if (! Hash::check($values["old_password"], $user->password)) {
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
                "logoutUrl" => route("admin.logout")
            ], 201);
        }
    }

    public function dashboard()
    {
        return response()->json([
            'type' => "admin_dashboard",
            "dashboardUrl" => route("admin.dashboard"),
            'sidebar' => $this->DashboardDetails()
        ], 201);
    }

    public function logout()
    {
        Auth::user()->tokens()->delete();
        return response()->json([
            'message' => 'Logged out'
        ], 210);
    }

    public function forgotPassword(Request $request)
    {
        $request->validate([
            'email' => 'required|email'
        ]);

        $user = User::where('email', $request->email)->first();
        if (! $user) {
            throw ValidationException::withMessages([
                'email' => [
                    'The provided email are incorrect.'
                ]
            ]);
        }
        $details['pwd'] = Utility::generatePassword();
        $details['email'] = $request->email;
        Mail::to($request->email)->send(new UserMail($details));
        $user->password = Hash::make($details['pwd']);
        if (Mail::failures()) {
            dd(Mail::failures());
            return response()->Fail('Sorry! Please try again latter');
        }
        $user->save();
        $msg1 = 'Mail Sent Successfully';
        return response()->json([
            'message' => $msg1,
            'type' => 'forgotPassword'
        ], 201);
    }
}

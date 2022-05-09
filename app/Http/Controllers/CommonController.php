<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CommonController extends Controller
{
    public function checkForLogin()
    {
        // dd(Auth::check());
        if (Auth::check())
        {
            $user = Auth::user();
            if(get_class($user) == User::class)
            {
                return response()->json([
                    'url' => route("admin.dashboard"),
                    'sidebarUrl' => route("admin.sidebar"),
                    'csrf'=>csrf_token(),
                    'type'=>'admin',
                    'token' => $user->createToken('mobile', ['role:user'])->plainTextToken
                ]);
            }
            else
            {
                return response()->json([
                    'url' => route("employee.dashboard"),
                    'sidebarUrl' => route("employee.sidebar"),
                    'csrf'=>csrf_token(),
                    'type'=>'employee',
                    'token' => $user->createToken('mobile', ['role:employee'])->plainTextToken
                ]);
            }
        }else{
            return response()->json([
                'adminUrl' => route("admin.login"),
                'employeeUrl' => route("employee.login"),
                'adminFPUrl' => route("admin.forgotPassword"),
                'employeeFPUrl' => route("employee.forgotPassword"),
                'csrf'=>csrf_token(),'type'=>'login'
            ]);
        }

    }
}

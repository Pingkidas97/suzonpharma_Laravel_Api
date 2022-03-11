<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Mail;
use App\Mail\UserMail;
use App\Models\Role;
use App\Models\User;
use App\Models\Utility;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator as FacadesValidator;
use Illuminate\Validation\ValidationException;

//success 201_________________-- error 422
class UserApiController extends Controller
{

    public function showUser(User $user=null)
    {
        if($user==null)
        {
            return response()->json(['users'=>User::all()],201);
        }
        return response()->json(['users'=>$user],201);
    }

    public function storeUser(Request $request ,User $user=null)
    {
        $data=$request->all();
            $rules=[
                'name' => 'required|string|max:255',
                'email' => 'required|email|max:255|unique:users,email'.(isset($user)?",".$user->id:""),
                'role_id'=> 'required|exists:roles,id|integer',
                'status'=> 'nullable',
                ];
            $usermsg=[
                'name.required' => 'Name is required',
                'role.required' => 'Role is required'
            ];
            $values = $request->validate($rules, $usermsg);
            // $validator=FacadesValidator::make($data,$rules,$usermsg);
            // if($validator->fails())
            // {
            //     return response()->json($validator->errors(),422);
            // }
            if($user==null)
            {
                $user = new user;
                $details['pwd']=Utility::generatePassword();
                $details['email']=$request->email;
                Mail::to($request->email)->send(new UserMail($details));
                $user->password=Hash::make($details['pwd']);
                // $user->password=Hash::make('1234');
                if (Mail::failures()) {
                    dd(Mail::failures());
                    return response()->Fail('Sorry! Please try again latter');
                }

            }

            $user->name = $values["name"];
            $user->email = $values["email"];
            $user->status = $values["status"]??1;
            $user->role()->associate(Role::find($values["role_id"]));
            $user->creator()->associate(Auth::user());
            $user->save();
            $msg1='Mail Sent Successfully';
            $msg='Great! User Successfully Store ';
            return response()->json(['message'=>$msg,'email'=>$msg1],201);


    }

    public function statusUser(User $user)
    {
        $user->status=($user->status=='1')? '0':'1';
        $user->save();
       return response()->json(['message'=>'Status Update Succesfully'],201);

    }
    public function login(Request $request)
    {
        // $user=User::where('email',$request->email)->first();
        //  if(!$user || !Hash::check($request->password,$user->password))
        // {
        //     return response()->json(['error'=>'Email Or Password is not matched'],422);
        // }
        // $token=$user->createToken('LaravelAuthApp')->plainTextToken;
        // return response()->json(['message'=>'login done','token'=>$token],201);

        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            throw ValidationException::withMessages([
                'email' => ['The provided credentials are incorrect.'],
            ]);
        }

        return response()->json([
            'url' => route("admin.dashboard"),
            'token' => $user->createToken('mobile', ['role:user'])->plainTextToken
        ]);


    }
    public function dashboard(){
        // return json_encode(Auth::user());
        return view('admin.dashboard');
    }
    public function logout(Request $request)
    {
        auth()->user()->tokens()->delete();
        return[
            'message'=>'Logged out'
        ];
    }


}

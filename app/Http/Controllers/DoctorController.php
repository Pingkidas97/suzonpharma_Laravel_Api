<?php

namespace App\Http\Controllers;

use App\Models\Doctor;
use App\Models\Employee;
use App\Models\Location;
use App\Models\User;
use App\Models\Visitable;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DoctorController extends Controller
{
    public function showDoctor(Request $request, Doctor $doctor=null)
    {
        $user = Auth::user();
        // dd(get_class($user) == User::class);
        if($doctor==null)
        {
            $responseArray = $this->getDoctors($user, $request->page);
            $responseArray["type"] = "doctorList";
            $responseArray["url"]=route("employee.doctor.show");
            return response()->json($responseArray,200);

        }
        if(get_class($user) == User::class || $user->getAllDoctors()->pluck('id')->contains($doctor->id))
        {
            return response()->json(["csrf"=>csrf_token(),'doctor'=>$doctor, "locations"=>$user->getAlllocations(),"type"=>"doctor","url"=>route("employee.doctor.show")],200);
        }
        throw new AuthorizationException("You are not authorised to view this doctor");
    }



    public function storeDoctor(Request $request,Doctor $doctor=null)
    {
        // dd("before validation");
        $rules=[
            'name' => 'required|string|max:255',
            'phone' => 'required|digits_between:10,15|unique:visitables,phone'.(isset($doctor)?",".$doctor->id:""),
            'email' => 'required|email|max:255|unique:visitables,email'.(isset($doctor)?",".$doctor->id:""),
            'dob'=> 'required|date',
            'anniversary'=> 'required|date',
            'location_id'=> 'required|exists:locations,id|integer',
            'speciality'=> 'required|string|max:255',
            'category'=> 'required',
        ];

        $values = $request->validate($rules);
        // dd("after validation");
        $parentLocation = Location::find($values["location_id"]);
        $user = Auth::user();
        if(get_class($user) == Employee::class)
        {
            if(!$user->getAllLocations()->pluck("id")->contains($values["location_id"])){
                return response()->json([
                    'message'=>"The given data was invalid.",
                    "errors"=>[
                        "location_id"=>"You cannot use this location ",
                    ],],422);
            }
        }
        if($parentLocation->type ==1)
        {
            return response()->json([
                'message'=>"The given data was invalid.",
                "errors"=>[
                    "location_id"=>"You cannot select Region as a location ",
                ],],422);
        }





        if($doctor==null)
        {
            $doctor = new Doctor;
            $visitable=new Visitable;

        }
        else
        {
            $visitable=Visitable::find($doctor->id );
        }


        $visitable->name = $values["name"];
        $visitable->phone = $values["phone"];
        $visitable->dob = $values["dob"];
        $visitable->anniversary = $values["anniversary"];
        $visitable->location_id = $values["location_id"];
        $visitable->email = $values["email"];
        // $visitable->status = $values["status"];
        $visitable->save();
        // $doctor->id = $visitable->id;
        $doctor->speciality = $values["speciality"];
        $doctor->category = $values["category"];
        $doctor->visitable()->associate($visitable);
        $doctor->save();
        $responseArray = $this->getDoctors($user, $request->page);
        $responseArray["type"] = "doctorList";
        $responseArray["url"]=route("employee.doctor.show");
        $responseArray["message"]='Great! Doctor Successfully Store ';
        return response()->json($responseArray,201);

    }

    private function getDoctors($user, $page){
        if($page == null)$page = 1;
        $count = 5;
        $doctors = null;
        if(get_class($user) == User::class)
        {
            $doctors = Visitable::all()->whereNotNull('doctor');
        }else{
            $doctors = $user->getAllDoctors();
        }
        $lastPage = ($doctors->count()%$count == 0)? intdiv($doctors->count(), $count):intdiv($doctors->count(), $count)+1;
        return ["doctors"=>$doctors->values()->skip(($page-1)*$count)->take($count)->all(),"lastPage"=>$lastPage, "currentPage"=>intval($page)];

    }

}

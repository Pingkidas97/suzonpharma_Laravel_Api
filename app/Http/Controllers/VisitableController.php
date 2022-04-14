<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Visitable;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class VisitableController extends Controller
{
    public function status(Visitable $visitable)
    {
        $user = Auth::user();
        if(get_class($user) == Employee::class)
        {
            if($visitable->doctor!=Null){
                if(!$user->getAllDoctors()->pluck('id')->contains($visitable->id)){
                    return response()->json([
                        'message'=>"The given data was invalid.",
                        "errors"=>[
                            "Doctor"=>"You cannot change status of this doctor ",
                        ],],422);
                }
            }
            if($visitable->cip!=Null){
                if(!$user->getAllCips()->pluck('id')->contains($visitable->id)){
                    return response()->json([
                        'message'=>"The given data was invalid.",
                        "errors"=>[
                            "Cip"=>"You cannot change status of this cip ",
                        ],],422);
                }
            }
        }
        $visitable->status=($visitable->status=='1')? '0':'1';
        $visitable->save();
       return response()->json(['message'=>'Status Update Succesfully'],201);

    }
    public function showAvailableLocation()
    {
        $locations=Auth::user()->headQuarter->getAlllocations()->filter(function ($value, $key) {
            return $value['type']> 1;
        });
        $locs = collect();
        foreach($locations as $locaction){
            $locs = $locs->concat([$locaction->getRequiredDataForVisitable("")]);
        }
        $responseArray["locations"]=$locs;
        return response()->json($responseArray,200);
    }
}

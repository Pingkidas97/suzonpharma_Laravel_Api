<?php
namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Visitable;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Location;
use App\Models\VisitableCategory;

class VisitableController extends Controller
{

    public function status(Visitable $visitable)
    {
        $user = Auth::user();
        if (get_class($user) == Employee::class) {
            if ($visitable->doctor != Null) {
                if (! $user->getAllDoctors()
                    ->pluck('id')
                    ->contains($visitable->id)) {
                    return response()->json([
                        'message' => "The given data was invalid.",
                        "errors" => [
                            "Doctor" => "You cannot change status of this doctor "
                        ]
                    ], 422);
                }
            }
            if ($visitable->cip != Null) {
                if (! $user->getAllCips()
                    ->pluck('id')
                    ->contains($visitable->id)) {
                    return response()->json([
                        'message' => "The given data was invalid.",
                        "errors" => [
                            "Cip" => "You cannot change status of this cip "
                        ]
                    ], 422);
                }
            }
        }
        else {
            return response()->json([
                'message' => "The given data was invalid.",
                "errors" => [
                    "Cip" => "You cannot change status of this cip "
                ]
            ], 422);
        }
        // $visitable->status = ($visitable->status == '1') ? '0' : '1';
        // dd($visitable->employees->where('id',$user->id));
        $categoryId=$visitable->employees->where('id',$user->id)->first()->pivot->category_id;
        $status=($visitable->employees->where('id',$user->id)->first()->pivot->status=='1')?'0':'1';

        $user->visitables()->updateExistingPivot($visitable, [
            "status" => $status,
            "category_id" => $categoryId
        ]);

        $visitable->save();
        return response()->json([
            'message' => 'Status Update Succesfully'
        ], 201);
    }

    public function tagLocation(Request $request, Visitable $visitable, Location $location)
    {
        $values = $request->validate([
            "lat" => "required|numeric",
            "long" => "required|numeric"
        ]);
        $user = Auth::user();
        if (! $user->locations->pluck("id")->contains($location->id)) {
            return response()->json([
                'message' => "The given data was invalid.",
                "errors" => [
                    "location" => "You cannot tag for this location!"
                ]
            ], 422);
        }
        if (! $user->visitables->pluck("id")->contains($visitable->id)) {
            return response()->json([
                'message' => "The given data was invalid.",
                "errors" => [
                    "visitable" => "You cannot tag this doctor/cip!"
                ]
            ], 422);
        }
        if (! $visitable->location->pluck("id")->contains($location->id)) {
            return response()->json([
                'message' => "The given data was invalid.",
                "errors" => [
                    "visitable" => "The doctor/cip does not belong to this location"
                ]
            ], 422);
        }
        $visitable->location()->updateExistingPivot($location, [
            "lat" => $values["lat"],
            "long" => $values["long"]
        ]);
        $responseArray = array();
        $responseArray["message"] = "Location tagged successfully";
//         $responseArray["categories"] = VisitableCategory::all([
//             "id",
//             "name"
//         ]);
//         $locations = $user->getAllLocations();
//         $locs = collect();
//         foreach ($locations as $locaction) {
//             $locs = $locs->concat([
//                 $locaction->getRequiredDataForVisitable("")
//             ]);
//         }
//         $responseArray["locations"] = $locs;
//         $responseArray["dashboardUrl"] = route("employee.dashboard");
        if ($visitable->cip == null) {
//             $responseArray["storeUrl"] = route("employee.doctor.store", $visitable->doctor);
            $responseArray["type"] = "doctorList";
            $responseArray["url"] = route("employee.doctor.show");
//             $responseArray["doctor"] = $visitable->getDoctorDetails($user);
        } else {
//             $responseArray["storeUrl"] = route("employee.cip.store", $visitable->cip);
            $responseArray["type"] = "cipList";
            $responseArray["url"] = route("employee.cip.show");      
//             $responseArray["cip"] = $visitable->getCipDetails($user);
        }
        return response()->json($responseArray, 201);
    }

    public function showAvailableLocation()
    {
        $locations = Auth::user()->getAllLocations();
        $locs = collect();
        foreach ($locations as $locaction) {
            $locs = $locs->concat([
                $locaction->getRequiredDataForVisitable("")
            ]);
        }
        $responseArray["locations"] = $locs;
        return response()->json($responseArray, 200);
    }

   public function showAllCategories()
   {
    $responseArray["categories"] = VisitableCategory::all([
        "id",
        "name"
    ]);
    return response()->json($responseArray, 200);
   }
}

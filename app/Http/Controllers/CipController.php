<?php
namespace App\Http\Controllers;

use App\Models\Cip;
use App\Models\User;
use App\Models\Employee;
use App\Models\Location;
use App\Models\Utility;
use App\Models\Visitable;
use App\Models\VisitableCategory;
use Carbon\Carbon;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CipController extends Controller
{

    public function showCip(Request $request, Cip $cip = null)
    {
        $user = Auth::user();
        if ($cip == null) {
            $responseArray = $this->getCips($user, $request->page, strtolower($request->search));
            $responseArray["type"] = "cipList";
            if (get_class($user) == User::class) {
                $responseArray["searchUrl"] = route("admin.cip.show");
                $responseArray["dashboardUrl"] = route("admin.dashboard");
                $responseArray["storeUrl"] = route("admin.cip.store");
                $responseArray["employees"] = Employee::getDataForAdminVisitable();
            } else {
                $locations = $user->getAllLocations();
                $locs = collect();
                foreach ($locations as $locaction) {
                    $locs = $locs->concat([
                        $locaction->getRequiredDataForVisitable("")
                    ]);
                }
                $responseArray["categories"] = VisitableCategory::all([
                    "id",
                    "name"
                ]);
                $responseArray["locations"] = $locs;
                $responseArray["dashboardUrl"] = route("employee.dashboard");
                $responseArray["storeUrl"] = route("employee.cip.store");
                $responseArray["searchUrl"] = route("employee.cip.show");
            }
            $responseArray["search"] = $request->search;
            $responseArray["csrf"] = csrf_token();
            return response()->json($responseArray, 200);
        }
        if (get_class($user) == User::class || $user->getAllCips()
            ->pluck('id')
            ->contains($cip->id)) {
            if (get_class($user) == User::class) {
                $responseArray["dashboardUrl"] = route("admin.dashboard");
                $responseArray["storeUrl"] = route("admin.cip.store", $cip);
                $responseArray["employees"] = Employee::getDataForAdminVisitable();
                $responseArray["view"] = "admin";
            } else {
                $responseArray["categories"] = VisitableCategory::all([
                    "id",
                    "name"
                ]);
                $locations = $user->getAllLocations();
                $locs = collect();
                foreach ($locations as $locaction) {
                    $locs = $locs->concat([
                        $locaction->getRequiredDataForVisitable("")
                    ]);
                }
                $responseArray["locations"] = $locs;
                $responseArray["dashboardUrl"] = route("employee.dashboard");
                $responseArray["storeUrl"] = route("employee.cip.store", $cip);
                $responseArray["selectLocation"] = $cip->visitable->location->pluck('id');
            }
            $responseArray["type"] = "cip";
            $responseArray["cip"] = $cip->visitable->getCipDetails($user);
            return response()->json($responseArray, 200);
        }
        throw new AuthorizationException("You are not authorised to view this cip");
    }

    public function storeCip(Request $request, Cip $cip = null)
    {
        $user = Auth::user();
        $date = Carbon::now()->subYears(18)->format("Y-m-d");
        $count = 0;
        foreach ($request->location_id as $location) {
            if ($location != null) {
                $count ++;
            }
        }
        if ($count > 1) {
            $count = 1;
        } else {
            $count = count($request->location_id);
        }
        $rules = [
            'name' => 'required|string|max:255',
            'phone' => 'required|digits_between:10,15'/*|unique:visitables,phone'.(isset($cip)?",".$cip->id:"")*/,
            'email' => 'nullable|email|max:255|unique:visitables,email' . (isset($cip) ? "," . $cip->id : ""),
            'dob' => 'nullable|date|before:' . $date,
            'anniversary' => 'nullable|date',
            'associated_hospital' => 'required|string|max:255',
            'location_id' => (get_class($user) == Employee::class) ? 'required|array|max:' . $count : "nullable",
            'category_id' => (get_class($user) == Employee::class) ? 'required|integer|exists:visitable_categories,id' : "",
            "location_id.*" => (get_class($user) == Employee::class) ? "required|integer|exists:locations,id|integer" : ""
        ];
        $values = $request->validate($rules);

        if (get_class($user) == Employee::class) {
            foreach ($values["location_id"] as $key => $value) {
                if (! $user->getAllLocations()
                    ->pluck("id")
                    ->contains($value)) {
                    return response()->json([
                        'message' => "The given data was invalid.",
                        "errors" => [
                            "location_id." . $key => "You cannot use this location "
                        ]
                    ], 422);
                }
            }
            // foreach ($values["location_id"] as $key => $value) {
            // $parentLocation = Location::find($value);
            // if ($parentLocation->type == 1) {
            // return response()->json([
            // 'message' => "The given data was invalid.",
            // "errors" => [
            // "location_id" => "You cannot select Region as a location "
            // ]
            // ], 422);
            // }
            // }
        }

        if ($cip == null) {
            $cip = new Cip();
            $visitable = new Visitable();
        } else {
            $visitable = $cip->visitable;
        }

        $visitable->name = $values["name"];
        $visitable->phone = $values["phone"];
        $visitable->dob = $values["dob"];
        $visitable->anniversary = $values["anniversary"];
        $visitable->email = $values["email"];
        $visitable->save();
        if (get_class($user) == Employee::class) {
            foreach ($user->headQuarter->getAllLocations() as $id) {
                $visitable->location()->detach($id);
            }
            foreach ($values["location_id"] as $id) {

                $visitable->location()->attach(Location::find($id));
            }
        }
        $cip->associated_hospital = $values["associated_hospital"];
        $cip->visitable()->associate($visitable);
        $cip->save();
        $responseArray = $this->getCips($user, $request->page, strtolower($request->search));
        if (get_class($user) == Employee::class) {
            if ($user->visitables->where("id", "=", $visitable->id)->count() == 0) {
                $user->visitables()->attach($visitable, [
                    "status" => 1,
                    "category_id" => $values["category_id"]
                ]);
            } else {
                $user->visitables()->updateExistingPivot($visitable, [
                    "status" => 1,
                    "category_id" => $values["category_id"]
                ]);
            }
        }
        $responseArray["type"] = "cipList";
        $responseArray["url"] = route("employee.cip.show");

        $responseArray["message"] = 'Great! Cip Successfully Store ';
        return response()->json($responseArray, 201);
    }

    private function getCips($user, $page, $search)
    {
        if ($page == null)
            $page = 1;
        $count = 6;
        $cips = null;
        if (get_class($user) == User::class) {
            $cips = Visitable::all()->whereNotNull('cip');
        } else {
            $cips = $user->getAllCips();
        }
        if ($search != null) {
            $cips = $cips->filter(function ($cip, $i) use ($search) {
                return strpos(strtolower($cip->name), $search) !== false || strpos(strtolower($cip->email), $search) !== false || strpos(strtolower($cip->phone), $search) !== false || strpos(strtolower(implode(' ,', $cip->location->pluck("name")
                    ->all())), $search) !== false || strpos(strtolower($cip->cip->associated_hospital), $search) !== false;
            });
        }
        $lastPage = ($cips->count() % $count == 0) ? intdiv($cips->count(), $count) : intdiv($cips->count(), $count) + 1;
        $cips = $cips->values()
            ->skip(($page - 1) * $count)
            ->take($count)
            ->all();
        $cips = collect();
        $lastno = ($page - 1) * $count;
        foreach ($cips as $cip) {
            $lastno ++;
            if (get_class($user) == User::class) {
                $editUrl = "admin.cip.show";
                $statusUrl = null;
            } else {
                $editUrl = "employee.cip.show";
                $statusUrl = "employee.cip.status";
            }
            $cip1 = $cip->getRequiredCipData($editUrl, $statusUrl, $lastno);
            if (get_class($user) == Employee::class) {
                $empVisitable = $cip->employeeVisitable->where("employee_id", "=", $user->id)->first();
                $cip1->status = $cip->pivot->status;
                $cip->category = $empVisitable ? $empVisitable->visitableCategory->name : "undefined";
            }
            $cips = $cips->concat([
                $cip
            ]);
        }
        $parameters = array();
        if (! empty($search)) {
            $parameters["search"] = $search;
        }
        if (get_class(Auth::user()) == User::class) {
            $routeName = "admin.cip.show";
        } else {
            $routeName = "employee.cip.show";
        }
        return [
            "cips" => $cips,
            "pagination" => Utility::getPagination($page, $lastPage, $parameters, $routeName)
        ];
    }
}

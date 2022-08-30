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
                $responseArray["categories"] = VisitableCategory::all([
                    "id",
                    "name"
                ]);
                $responseArray["view"] = "admin";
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
            // dd($responseArray);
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
                $responseArray["categories"] = VisitableCategory::all([
                    "id",
                    "name"
                ]);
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
                // $responseArray["selectLocation"] = $cip->visitable->location->pluck('id');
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

        $rules = [
            'name' => 'required|string|max:255',
            'phone' => 'required|digits_between:10,15'/*|unique:visitables,phone'.(isset($cip)?",".$cip->id:"")*/,
            'email' => 'nullable|email|max:255|unique:visitables,email' . (isset($cip) ? "," . $cip->id : ""),
            'dob' => 'nullable|date|before:' . $date,
            'anniversary' => 'nullable|date',
            'associated_hospital' => 'required|string|max:255'
            // 'location_id' => (get_class($user) == Employee::class) ? 'required|array|max:' . $count : "nullable",
            // 'category_id' => (get_class($user) == Employee::class) ? 'required|integer|exists:visitable_categories,id' : "",
            // "location_id.*" => (get_class($user) == Employee::class) ? "nullable|integer|exists:locations,id|integer" : ""
        ];
        if (get_class($user) == Employee::class) {
            $rules = array_merge($rules, $this->getEmployeeValidators($request));
        } else {
            $rules = array_merge($rules, $this->getAdminValidators($request));
        }
        $values = $request->validate($rules);

        if (get_class($user) == Employee::class) {
            $returnValue = $this->checkEmployeeLocation($values["location_id"], $user);
            if (! is_array($returnValue)) {
                return $returnValue;
            }
            $values["location_id"] = $returnValue;
        } else {
            $returnValue = $this->checkAdminLocation($values["employee_location_id"], $values["employee_id"]);
            if (! is_array($returnValue)) {
                return $returnValue;
            }
            $values["employee_location_id"] = $returnValue["locations"];
            $values["employee_id"] = $returnValue["employees"];
        }

        if ($cip == null) {
            $cip = new Cip();
            $visitable = new Visitable();
        } else {
            $visitable = $cip->visitable;
        }

        $visitable->name = $values["name"];
        $visitable->phone = $values["phone"];
        if (isset($values["dob"])) {
            $visitable->dob = $values["dob"];
        }
        if (isset($values["anniversary"])) {
            $visitable->anniversary = $values["anniversary"];
        }
        $visitable->email = $values["email"];
        $visitable->save();

        $cip->associated_hospital = $values["associated_hospital"];
        $cip->visitable()->associate($visitable);
        $cip->save();
        $responseArray = $this->getCips($user, $request->page, strtolower($request->search));

        if (get_class($user) == Employee::class) {
            $this->attachEmployee($visitable, $user, $values["category_id"], $values["location_id"]);
        } else {
            $this->attachAdminEmployees($visitable, $values["employee_id"], $values["category_id"], $values["employee_location_id"]);
            $responseArray["view"] = "admin";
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
        $count = 10;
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
        $returnCips = collect();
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
            $cip1 = $cip->getRequiredCipData($editUrl, $lastno, $statusUrl);
            if (get_class($user) == Employee::class) {
                $empVisitable = $cip->employeeVisitable->where("employee_id", "=", $user->id)->first();
                $cip1->status = $empVisitable ? $empVisitable->status : 0;
                $cip1->category = $empVisitable ? $empVisitable->visitableCategory->name : "undefined";
            }
            $returnCips = $returnCips->concat([
                $cip1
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
            "cips" => $returnCips,
            "pagination" => Utility::getPagination($page, $lastPage, $parameters, $routeName)
        ];
    }

    private function getAdminValidators($request): array
    {
        $size = count($request->employee_id);
        $validationArray = [
            "category_id" => "nullable|array|size:" . $size,
            "category_id.*" => "nullable|integer|exists:visitable_categories,id",
            "employee_id" => "nullable|array|size:" . $size,
            "employee_id.*" => "nullable|integer|exists:employees,id",
            "employee_location_id" => "nullable|array|size:" . $size,
            "employee_location_id.*.*" => "nullable|integer|exists:locations,id|integer"
        ];
        foreach ($request->employee_location_id as $i => $location_id) {
            $count = 0;
            if ($location_id == null) {
                continue;
            }
            foreach ($location_id as $location) {
                if ($location != null) {
                    $count ++;
                }
            }
            if ($count > 2) {
                $count = 2;
            } else {
                $count = count($request->employee_location_id[$i]);
            }
            $validationArray = array_merge($validationArray, [
                'employee_location_id.' . $i => 'required|array|max:' . $count
            ]);
        }
        return $validationArray;
    }

    private function getEmployeeValidators(Request $request): array
    {
        $count = 0;
        // dump($request->location_id);
        if (! isset($request->location_id)) {
            $count = 1;
        } else {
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
        }
        return [
            'category_id' => 'required|integer|exists:visitable_categories,id',
            'location_id' => 'required|array|max:' . $count . 'min:1',
            "location_id.*" => "nullable|integer|exists:locations,id|integer"
        ];
    }

    private function checkAdminLocation(array $locations, array $employeeIds)
    {
        foreach ($employeeIds as $i => $employeeId) {
            if ($employeeId == null) {
                unset($employeeIds[$i]);
                unset($locations[$i]);
            } else {
                $retValue = $this->checkEmployeeLocation($locations[$i], Employee::find($employeeId));
                if (! is_array($retValue)) {
                    return $retValue;
                }
                $locations[$i] = $retValue;
            }
        }
        return [
            "locations" => $locations,
            "employees" => $employeeIds
        ];
    }

    private function checkEmployeeLocation(array $locations, Employee $user)
    {
        foreach ($locations as $key => $value) {
            if ($value == null) {
                unset($locations[$key]);
            } elseif (! $user->locations->pluck("id")->contains($value)) {
                return response()->json([
                    'message' => "The given data was invalid.",
                    "errors" => [
                        "location_id." . $key => "You cannot use this location "
                    ]
                ], 422);
            }
        }

        return $locations;
    }

    private function attachAdminEmployees(Visitable $visitable, array $employeeIds, array $categoryIds, array $locationIds)
    {
        foreach ($employeeIds as $i => $employeeId) {
            $this->attachEmployee($visitable, Employee::find($employeeId), $categoryIds[$i], $locationIds[$i]);
        }
    }

    private function attachEmployee(Visitable $visitable, Employee $user, int $categoryId, array $locationIds)
    {
        if ($user->visitables->where("id", "=", $visitable->id)->count() == 0) {
            $user->visitables()->attach($visitable, [
                "status" => 1,
                "category_id" => $categoryId
            ]);
        } else {
            $user->visitables()->updateExistingPivot($visitable, [
                "status" => 1,
                "category_id" => $categoryId
            ]);
        }
        foreach ($user->locations as $id) {
            $visitable->location()->detach($id);
        }
        foreach ($locationIds as $id) {
            $visitable->location()->attach($id);
        }
        // TODO Change code for employee visitable location change
    }
}

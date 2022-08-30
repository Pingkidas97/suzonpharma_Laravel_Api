<?php
namespace App\Http\Controllers;

use App\Models\Doctor;
use App\Models\Employee;
use App\Models\Location;
use App\Models\User;
use App\Models\Utility;
use App\Models\Visitable;
use Carbon\Carbon;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\VisitableCategory;
use Illuminate\Http\Response;

class DoctorController extends Controller
{

    public function showDoctor(Request $request, Doctor $doctor = null)
    {
        $user = Auth::user();
        if ($doctor == null) {
            $responseArray = $this->getDoctors($user, $request->page, strtolower($request->search));
            $responseArray["type"] = "doctorList";

            if (get_class($user) == User::class) {
                $responseArray["searchUrl"] = route("admin.doctor.show");
                $responseArray["dashboardUrl"] = route("admin.dashboard");
                $responseArray["storeUrl"] = route("admin.doctor.store");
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
                $responseArray["storeUrl"] = route("employee.doctor.store");
                $responseArray["searchUrl"] = route("employee.doctor.show");
            }
            $responseArray["search"] = $request->search;
            $responseArray["csrf"] = csrf_token();
            return response()->json($responseArray, 200);
        }
        if (get_class($user) == User::class || $user->getAllDoctors()
            ->pluck('id')
            ->contains($doctor->id)) {
            if (get_class($user) == User::class) {
                $responseArray["dashboardUrl"] = route("admin.dashboard");
                $responseArray["storeUrl"] = route("admin.doctor.store", $doctor);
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
                $responseArray["storeUrl"] = route("employee.doctor.store", $doctor);
                // $responseArray["selectLocation"] = $doctor->visitable->location->pluck('id');
            }
            $responseArray["type"] = "doctor";
            // $empVisitable = $doctor->visitable->employeeVisitable->where("employee_id", "=", $user->id)->first();
            $responseArray["doctor"] = $doctor->visitable->getDoctorDetails($user);
            // $doc->category = $empVisitable ? $empVisitable->category_id : - 1;
            return response()->json($responseArray, 200);
        }
        throw new AuthorizationException("You are not authorised to view this doctor");
    }

    public function storeDoctor(Request $request, Doctor $doctor = null)
    {
        $user = Auth::user();
        $date = Carbon::now()->subYears(22)->format("Y-m-d");
        // dd($request->location_id);
        $rules = [
            'name' => 'required|string|max:255',
            'phone' => 'required|digits_between:10,15'/*|unique:visitables,phone'.(isset($doctor)?",".$doctor->id:"")*/,
            'email' => 'nullable|email|max:255|unique:visitables,email' . (isset($doctor) ? "," . $doctor->id : ""),
            'dob' => 'nullable|date|before:' . $date,
            'anniversary' => 'nullable|date',
            'speciality' => 'required|string|max:255',
            "qualification" => "required|string|max:255"
            // "location_id"=>'required|array|',
        ];
        if (get_class($user) == Employee::class) {
            $rules = array_merge($rules, $this->getEmployeeValidators($request));
        } else {
            $rules = array_merge($rules, $this->getAdminValidators($request));
        }
        $values = $request->validate($rules);

        // dd("after validation");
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

        if ($doctor == null) {
            $doctor = new Doctor();
            $visitable = new Visitable();
        } else {
            $visitable = $doctor->visitable;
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

        $doctor->speciality = $values["speciality"];
        $doctor->qualification = $values["qualification"];
        $doctor->visitable()->associate($visitable);
        $doctor->save();
        $responseArray = $this->getDoctors($user, $request->page, strtolower($request->search));
        // dd($user->visitables, $user->visitables->where("id", "=", $doctor->id),$doctor->id);
        if (get_class($user) == Employee::class) {
            $this->attachEmployee($visitable, $user, $values["category_id"], $values["location_id"]);
        } else {
            $this->attachAdminEmployees($visitable, $values["employee_id"], $values["category_id"], $values["employee_location_id"]);
            $responseArray["view"] = "admin";
        }
        $responseArray["type"] = "doctorList";
        $responseArray["url"] = route("employee.doctor.show");
        $responseArray["message"] = 'Great! Doctor Successfully Stored ';
        return response()->json($responseArray, 201);
    }

    private function getDoctors($user, $page, $search)
    {
        if ($page == null)
            $page = 1;
        $count = 10;
        $doctors = null;
        if (get_class($user) == User::class) {
            $doctors = Visitable::all()->whereNotNull('doctor');
        } else {
            $doctors = $user->getAllDoctors();
        }

        if ($search != null) {
            $doctors = $doctors->filter(function ($doc, $i) use ($search) {
                return strpos(strtolower($doc->name), $search) !== false || strpos(strtolower($doc->email), $search) !== false || strpos(strtolower($doc->phone), $search) !== false || strpos(strtolower($doc->doctor->speciality), $search) !== false || strpos(strtolower($doc->doctor->qualification), $search) !== false || strpos(strtolower($doc->doctor->category), $search) !== false || strpos(strtolower(implode(' ,', $doc->location->pluck("name")
                    ->all())), $search) !== false;
            });
        }
        $lastPage = ($doctors->count() % $count == 0) ? intdiv($doctors->count(), $count) : intdiv($doctors->count(), $count) + 1;
        $doctors = $doctors->values()
            ->skip(($page - 1) * $count)
            ->take($count)
            ->all();
        $doct = collect();
        $lastno = ($page - 1) * $count;
        foreach ($doctors as $doctor) {
            $lastno ++;
            if (get_class($user) == User::class) {
                $editUrl = "admin.doctor.show";
                $statusUrl = null;
            } else {
                $editUrl = "employee.doctor.show";
                $statusUrl = "employee.doctor.status";
            }
            $doc = $doctor->getRequiredDoctorData($editUrl, $lastno, $statusUrl);
            if (get_class($user) == Employee::class) {
                $empVisitable = $doctor->employeeVisitable->where("employee_id", "=", $user->id)->first();
                $doc->status = $empVisitable ? $empVisitable->status : 0;
                $doc->category = $empVisitable ? $empVisitable->visitableCategory->name : "undefined";
            }
            $doct = $doct->concat([
                $doc
            ]);
        }
        // dd($doct, $doctors);
        $parameters = array();
        if (! empty($search)) {
            $parameters["search"] = $search;
        }
        if (get_class(Auth::user()) == User::class) {
            $routeName = "admin.doctor.show";
        } else {
            $routeName = "employee.doctor.show";
        }

        return [
            "doctors" => $doct,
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
            if ($location_id !== null) {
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
        }
        return $validationArray;
    }

    private function getEmployeeValidators(Request $request): array
    {
        $count = 0;
        // dump($request->location_id);
        if (! isset($request->location_id)) {
            $count = 2;
        } else {
            foreach ($request->location_id as $location) {
                if ($location != null) {
                    $count ++;
                }
            }
            if ($count > 2) {
                $count = 2;
            } else {
                $count = count($request->location_id);
            }
        }

        return [
            'category_id' => 'required|integer|exists:visitable_categories,id',
            'location_id' => 'required|array|max:' . $count . '|min:1',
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
        foreach ($visitable->employees->pluck("id")->diff($employeeIds) as $employeeId) {
            $employee = Employee::find($employeeId);
            $visitable->location()->detach($employee->locations->pluck("id")
                ->all());
            $visitable->employees()->detach($employee);
        }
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
        // $visitable->location()->detach($user->locations->all());
        // foreach ($visitable->location->pluck("id")){

        // }

        // foreach ($locationIds as $id) {
        // if($)
        // $visitable->location()->attach($id);
        // }
    }
}

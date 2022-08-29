<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;
use Illuminate\Routing\Route;

class Visitable extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'phone',
        'email',
        'anniversary',
        'dob'
    ];

    // protected $with = [
    // "location"
    // ];
    public function location()
    {
        return $this->belongsToMany(Location::class)->withPivot([
            "lat",
            "long"
        ]);
    }

    public function employees()
    {
        return $this->belongsToMany(Employee::class, "employee_visitable")->withPivot([
            "status",
            "category_id"
        ]);
    }

    public function doctor()
    {
        return $this->hasOne(Doctor::class, 'id');
    }

    public function cip()
    {
        return $this->hasOne(Cip::class, 'id');
    }

    public function locationPlanVisitable()
    {
        return $this->morphMany(LocationPlanVisitable::class, "visitable");
    }

    public function report()
    {
        return $this->hasMany(Report::class, 'id');
    }

    public function employeeVisitable()
    {
        return $this->hasMany(EmployeeVisitable::class, "visitable_id");
    }

    public function getRequiredDoctorData(string $editUrl, string $srNo, string $statusUrl = null): \stdClass
    {
        $doc = new \stdClass();
        $doc->name = $this->name;
        $doc->email = $this->email ?? "N.A.";
        $doc->phone = $this->phone;
        // $doc->status = $this->status;
        // $doc->category = $this->doctor->category;
        $doc->speciality = $this->doctor->speciality;
        $doc->qualification = $this->doctor->qualification;
        $doc->editUrl = route($editUrl, $this);
        if (isset($statusUrl)) {
            $doc->statusUrl = route($statusUrl, $this);
        }
        $doc->srNo = $srNo;
        return $doc;
    }

    public function getRequiredCipData(string $editUrl, string $srNo, string $statusUrl = null): \stdClass
    {
        $cip = new \stdClass();
        $cip->name = $this->name;
        $cip->email = $this->email ?? "N.A.";
        $cip->phone = $this->phone;
        // $cip->status = $this->status;
        $cip->associated_hospital = $this->cip->associated_hospital;
        $cip->editUrl = route($editUrl, $this);
        if (isset($statusUrl)) {
            $cip->statusUrl = route($statusUrl, $this);
        }
        $cip->srNo = $srNo;
        return $cip;
    }

    public function getDoctorDetails($user): \stdClass
    {
        $doc = new \stdClass();
        $doc->name = $this->name;
        $doc->email = $this->email ?? "";
        $doc->phone = $this->phone;
        $doc->anniversary = $this->anniversary;
        $doc->dob = $this->dob;
        // $doc->category = $this->doctor->category;
        $doc->speciality = $this->doctor->speciality;
        $doc->qualification = $this->doctor->qualification;
        if (get_class($user) == User::class) {
            $doc->employees = $this->getAdminVisitableEmployeeDetails();
        } else {
            $doc->locations = $this->getEmployeeLocationDetails($user);
            $doc->category = $this->employeeVisitable->where("employee_id", $user->id)->first()->visitableCategory->id;
        }
        return $doc;
    }

    public function getCipDetails($user): \stdClass
    {
        $cip = new \stdClass();
        $cip->name = $this->name;
        $cip->email = $this->email ?? "";
        $cip->phone = $this->phone;
        $cip->anniversary = $this->anniversary;
        $cip->dob = $this->dob;
        $cip->associated_hospital = $this->cip->associated_hospital;
        if (get_class($user) == User::class) {
            $cip->employees = $this->getAdminVisitableEmployeeDetails();
        } else {
            $cip->locations = $this->getEmployeeLocationDetails($user);
            $cip->category = $this->employeeVisitable->where("employee_id", $user->id)->first()->visitableCategory->id;
        }
        return $cip;
    }

    private function getAdminVisitableEmployeeDetails()
    {
        $employees = array();
        foreach ($this->employees as $employee) {
            $emp = new \stdClass();
            $emp->id = $employee->id;
            $emp->category = $employee->pivot->category_id;
            $emp->locations = $employee->getAllRequiredLocationData();
            $emp->selectedLocations = $this->getEmployeeLocationDetails($employee);
            $employees[] = $emp;
        }
        return $employees;
    }

    private function getEmployeeLocationDetails(Employee $employee)
    {
        $locs = array();
        foreach ($this->location->whereIn("id", $employee->locations->pluck("id")
            ->all()) as $location) {
            $loc = new \stdClass();
            $loc->id = $location->id;
            $routeName = ($location->pivot->lat == null || $location->pivot->lat == 0.00) ? null : (($this->cip != null) ? "employee.cip.tagLocation" : "employee.doctor.tagLocation");
            if ($routeName == null) {
                $loc->tagUrl = null;
            } else {
                $loc->tagUrl = route($routeName, [
                    $this,
                    $location
                ]);
            }
            $locs[] = $loc;
        }
        return $locs;
    }
}

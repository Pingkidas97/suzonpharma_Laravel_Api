<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;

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
        return $this->belongsToMany(Location::class);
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

    public function getRequiredCipData(string $editUrl, string $statusUrl, string $srNo): \stdClass
    {
        $cip = new \stdClass();
        $cip->name = $this->name;
        $cip->email = $this->email;
        $cip->phone = $this->phone;
        $cip->status = $this->status;
        $cip->associated_hospital = $this->cip->associated_hospital;
        $cip->editUrl = route($editUrl, $this);
        $cip->statusUrl = route($statusUrl, $this);
        $cip->srNo = $srNo;
        return $cip;
    }

    public function getDoctorDetails($user): \stdClass
    {
        $doc = new \stdClass();
        $doc->name = $this->name;
        $doc->email = $this->email ?? "N.A.";
        $doc->phone = $this->phone;
        $doc->anniversary = $this->anniversary;
        $doc->dob = $this->dob;
        // $doc->category = $this->doctor->category;
        $doc->speciality = $this->doctor->speciality;
        $doc->qualification = $this->doctor->qualification;
        if (get_class($user) == User::class) {
            $employees = array();
            foreach ($this->employees as $employee) {
                $emp = new \stdClass();
                $emp->id = $employee->id;
                $emp->category = $employee->pivot->category_id;
                $locs = array();
                foreach ($this->location->whereIn("id", $employee->locations->pluck("id")
                    ->all()) as $location) {
                    $locs[] = $location->id;
                }
                $emp->locations = $locs;
                $employees[] = $emp;
            }
            $doc->employees = $employees;
        } else {
            $locations = array();
            foreach ($this->location->whereIn("id", $user->locations->pluck("id")
                ->all()) as $location) {
                $locations[] = $location->id;
            }
            $doc->locations = $locations;
        }
        return $doc;
    }

    public function getCipDetails(): \stdClass
    {
        $cip = new \stdClass();
        $cip->name = $this->name;
        $cip->email = $this->email;
        $cip->phone = $this->phone;
        $cip->anniversary = $this->anniversary;
        $cip->dob = $this->dob;
        $cip->associated_hospital = $this->cip->associated_hospital;
        return $cip;
    }
}

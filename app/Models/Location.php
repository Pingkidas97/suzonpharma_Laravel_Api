<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;
use stdClass;

class Location extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'type'
    ];

    // protected $with =["parent"];

    // public function parent()
    // {
    // return $this->belongsTo(Location::class, "location_id");
    // }
    public function locationplan()
    {
        return $this->hasMany(LocationPlan::class, "location_id");
    }

    // public function children()
    // {
    // return $this->hasMany(Location::class);
    // }
    public function vistables()
    {
        return $this->belongsToMany(Visitable::class);
    }

    public function chemists()
    {
        return $this->hasMany(Chemist::class);
    }

    public function employees()
    {
        return $this->belongsToMany(Employee::class, "employee_location")->withPivot([
            "location_type"
        ]);
    }

//     public function getAllChemists(): Collection
//     {
//         $allChemists = $this->chemists;
//         foreach ($this->children as $child) {
//             $allChemists = $allChemists->concat($child->getAllChemists());
//         }
//         return $allChemists;
//     }

    public function getLocationDoctors(Employee $user): Collection
    {
        $docs = $this->vistables->whereNotNull('doctor')->whereIn("id", $user->getAllDoctors()->pluck("id")->all());
        $doctors = collect();
        foreach ($docs as $doc) {
            $doctor = new \stdClass();
            $doctor->name = $doc->name;
            $doctor->id = $doc->id;
            $doctors = $doctors->concat([
                $doctor
            ]);
        }
        return $doctors;
    }

    public function getAllDoctors(): Collection
    {
        return $this->vistables->whereNotNull('doctor');
//         // dd($allDoctors);
//         foreach ($this->children as $child) {
//             $allDoctors = $allDoctors->concat($child->getAllDoctors());
//         }
//         // dump($allDoctors);
//         return $allDoctors;
    }

    public function getAllCips(): Collection
    {
        return $this->vistables->whereNotNull('cip');
        // dd($allCips);
//         foreach ($this->children as $child) {
//             $allCips = $allCips->concat($child->getAllCips());
//         }
//         return $allCips;
    }

//     public function getAllLocations(): Collection
//     {
//         $allLocations = collect([
//             $this
//         ]);
//         foreach ($this->children as $child) {
//             $allLocations = $allLocations->concat($child->getAllLocations());
//         }
//         return $allLocations;
//     }

    public function getAllVisitables(): Collection
    {
        $allVisitables = $this->vistables;
        foreach ($this->children as $child) {
            $allVisitables = $allVisitables->concat($child->getAllVisitables());
        }
        return $allVisitables;
    }

    public function plan()
    {
        return $this->morphMany(Plan::class, 'planable');
    }
    
    public function getLocationRequiredData():\stdClass{
        $loc = new \stdClass();
        $loc->id = $this->id;
        $loc->name = $this->name;
        return  $loc;
    }

    public function getRequiredData(string $routeName, string $srNo): \stdClass
    {
        $loc = new \stdClass();
        $loc->id = $this->id;
        $loc->name = $this->name;
//         $loc->type = Utility::getLocationTypeName($this->type);
//         $loc->parent = $this->parent ? $this->parent->name : "";
        if (! empty($routeName)) {
            $loc->editUrl = route($routeName, $this);
        }
        $loc->srNo = $srNo;
        return $loc;
    }

    public function getRequiredDataForVisitable(string $routeName): \stdClass
    {
        $loc = new \stdClass();
        $loc->id = $this->id;
        $loc->name = $this->name;
        if (! empty($routeName)) {
            $loc->editUrl = route($routeName, $this);
        }
        return $loc;
    }

    public function getRequiredDataForPlan(Employee $user, array $geoLocation = null): \stdClass
    {
        $loc = new \stdClass();
        $loc->id = $this->id;
        $loc->name = $this->name;
        $loc->doc = collect();
        $loc->cip = collect();
        $loc->chemist = collect();
        if(isset($geoLocation)){
            $visitables = Utility::getNearDoctors($geoLocation["lat"], $geoLocation["long"])/* ->pluck("visitable_id") */->all();
        }
//         dd($geoLocation,$visitables??"not set");
        if(isset($visitables)){
            $visitableIds = $user->visitables->whereIn("id", collect($visitables)->pluck("visitable_id"))->pluck("id")->all();
        }else {
            $visitableIds = $user->visitables->pluck("id")->all();
        }
        dump($visitableIds, $visitables??"No visitables", $geoLocation);
        foreach ($this->vistables->whereIn("id", $visitableIds) as $visitable) {
            $vis = new \stdClass();
            $vis->id = $visitable->id;
            $vis->name = $visitable->name;
            $vis->phone = $visitable->phone;
            $vis->value=$this->id.'_'.$visitable->id;
            if ($visitable->doctor != null) {
                $vis->speciality = $visitable->doctor->speciality;
                $loc->doc = $loc->doc->concat([
                    $vis
                ]);
            }
            if ($visitable->cip != null) {
                $vis->associated_hospital = $visitable->cip->associated_hospital;
                $loc->cip = $loc->cip->concat([
                    $vis
                ]);
            }
        }
        foreach ($this->chemists as $chemist) {
            $che = new \stdClass();
            $che->id = $chemist->id;
            $che->name = $chemist->name;
            $che->phone = $chemist->phone;
            $che->value=$this->id.'_'.$chemist->id;
            $che->contact_person = $chemist->contact_person;
            $loc->chemist = $loc->chemist->concat([
                $che
            ]);
        }
//         dump($loc);
        return $loc;
    }

    public function getRequiredPlanData(): \stdClass
    {
        $loc = new \stdClass();
        $loc->id = $this->id;
        $loc->name = $this->name;
        $loc->doc = collect();
        $loc->cip = collect();
        foreach ($this->vistables as $visitable) {
            $vis = new \stdClass();
            $vis->id = $visitable->id;
            $vis->name = $visitable->name;
            $vis->phone = $visitable->phone;
            if ($visitable->doctor != null) {
                $vis->speciality = $visitable->doctor->speciality;
                $loc->doc = $loc->doc->concat([
                    $vis
                ]);
            }
            if ($visitable->cip != null) {
                $vis->associated_hospital = $visitable->cip->associated_hospital;
                $loc->cip = $loc->cip->concat([
                    $vis
                ]);
            }
        }
        return $loc;
    }
}

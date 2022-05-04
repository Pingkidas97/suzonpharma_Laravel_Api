<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Plan extends Model
{
    use HasFactory;
    // public function planable()
    // {
    //     return $this->morphTo();
    // }
    public function employee()
    {
        return $this->belongsTo(Employee::class, "employee_id");
    }
    public function work()
    {
        return $this->belongsTo(Work::class, "type_id");
    }

    public function locationPlans()
    {
        return $this->hasMany(LocationPlan::class, "plan_id");
    }
    public function getRequiredData():\stdClass{
        $pl = new \stdClass();
        $pl->id = $this->id;
        $pl->date = $this->plan_date;
        $pl->field = $this->type_id;
        $pl->duration = $this->duration;
        $pl->showdate=date("d-M-Y", strtotime($this->plan_date));
        $pl->locplan = collect();
        $pl->cip = collect();
        foreach($this->locationPlans as $locationPlan){
            $lp = new \stdClass();
            $lp->location_id = $locationPlan->location_id;
            $pl->locplan = $pl->locplan->concat([$lp]);
        }
        return $pl;
    }

}

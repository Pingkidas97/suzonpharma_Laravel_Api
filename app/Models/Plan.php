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
    public function getRequiredData(string $editUrl):\stdClass{
        $pl = new \stdClass();
        $pl->id = $this->id;
        $pl->date = $this->plan_date;
        $pl->field = $this->type_id;
        $pl->duration =Utility::getDurationId($this->duration) ;
        $pl->showdate=date("d-M-Y", strtotime($this->plan_date));

        $pl->url = route($editUrl,$this);
        $pl->locplan = collect();
        // $pl->cip = collect();
        foreach($this->locationPlans as $locationPlan){
            $pl->locplan = $pl->locplan->concat([$locationPlan->getRequiredData()]);
        }
        return $pl;
    }
    public function getRequiredDataForDashboard(string $editUrl):\stdClass{
        $pl = new \stdClass();
        $pl->id = $this->id;
        $pl->date = $this->plan_date;
        $pl->field = strtoupper($this->work->name);
        $pl->duration =strtoupper($this->duration .' Day')  ;
        $pl->showdate=date("d-M-Y", strtotime($this->plan_date));

        $pl->url = route($editUrl,$this);
        $pl->locplan = collect();
        // $pl->cip = collect();
        foreach($this->locationPlans as $locationPlan){
            $pl->locplan = $pl->locplan->concat([$locationPlan->getRequiredDataForDashboard()]);
        }
        return $pl;
    }


    public function getRequiredDataForReport(string $editUrl):\stdClass{
        $pl = new \stdClass();
        $pl->id = $this->id;
        $pl->date = $this->plan_date;
        $pl->field = $this->type_id;
        $pl->duration =Utility::getDurationId($this->duration) ;
        $pl->showdate=date("d-M-Y", strtotime($this->plan_date));

        $pl->url = route($editUrl);
        $pl->locplan = collect();
        // $pl->cip = collect();
        foreach($this->locationPlans as $locationPlan){
            $pl->locplan = $pl->locplan->concat([$locationPlan->getRequiredData()]);
        }
        return $pl;
    }
    public function delete()
    {
        foreach($this->locationPlans as $locationPlan){
            $locationPlan->delete();
        }
        parent::delete();
    }

}

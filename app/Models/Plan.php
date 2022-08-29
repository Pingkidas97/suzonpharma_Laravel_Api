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
        $pl->status =  $this->status;
        $pl->url = route($editUrl,$this);
        $pl->locplan = collect();
        // $pl->cip = collect();
        foreach($this->locationPlans as $locationPlan){
            $pl->locplan = $pl->locplan->concat([$locationPlan->getRequiredData()]);
        }
        return $pl;
    }
    public function getRequiredDataForAllPlan(string $srNo/*,string $statusUrl,*/,string $showUrl):\stdClass{
        $pl = new \stdClass();
        $pl->id = $this->id;
        $pl->date = $this->plan_date;
        $pl->duration = $this->duration /*$this->visitable->name*/;
        $pl->field = $this->work->name /*$this->reportcallnotes->callnotes*/;
        // $pl->remarks =  $this->remarks;
        $pl->status =  $this->status/*$this->medicines->pluck('name')*/;
        // $pl->statusUrl = route($statusUrl,$this->id);
        $pl->showUrl = route($showUrl,$this->id);
        $pl->srNo=$srNo;
        return $pl;
    }
    public function getRequiredDataForDashboard(string $editUrl):\stdClass{
        $pl = new \stdClass();
        $pl->id = $this->id;
        $pl->date = $this->plan_date;
        $pl->field = strtolower($this->work->name);
        $pl->duration =strtolower($this->duration .' Day')  ;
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
        $pl->field = $this->work->id;
        $pl->duration =Utility::getDurationId($this->duration) ;
        $pl->showdate=date("d-M-Y", strtotime($this->plan_date));

        $pl->url = route($editUrl);
        $pl->locplan = collect();
        // $pl->cip = collect();
        foreach($this->locationPlans as $locationPlan){
            $pl->locplan = $pl->locplan->concat([$locationPlan->getRequiredData()]);
        }
        if($this->work->id == 3){
            $locations = $this->locationPlans->pluck("location")->flatten()->pluck("id")->all();
            $distance = Sfc::whereIn("location_id1", $locations)->whereIn("location_id2", $locations)->get(["distance"])->first();
            $pl->distance = $distance?$distance->distance:0;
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

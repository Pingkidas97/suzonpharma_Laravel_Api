<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LocationPlan extends Model
{
    use HasFactory;
    public $timestamps=false;
    public function plans()
    {
        return $this->belongsTo(Plan::class, "plan_id");
    }
    public function Location()
    {
        return $this->belongsTo(Location::class, "location_id");
    }
    public function locationPlanVisitables()
    {
        return $this->hasMany(LocationPlanVisitable::class, "locationPlan_id");
    }
    public function locationPlanTransits()
    {
        return $this->hasOne(LocationPlanTransit::class, "locationPlan_id");
    }

    public function deleteVisitables(){
        foreach($this->locationPlanVisitables as $visitable){
            $visitable->delete();
        }
    }

    public function deleteTransits(){
        if($this->locationPlanTransits!=null){
            $this->locationPlanTransits->delete();
        }
    }

    public function delete()
    {
        $this->deleteTransits();
        $this->deleteVisitables();
        parent::delete();
    }
    public function getRequiredData(){
        // dd($this->locationPlanVisitables);
        $lp = new \stdClass();
        $lp->location_id = $this->Location->id;
        $lp->visitables = collect();
        foreach($this->locationPlanVisitables as $visitable){
            $lp->visitables = $lp->visitables->concat([$visitable->getRequiredData()]);
        }
        if($this->locationPlanTransits!=null){
            $lp->transit = $this->locationPlanTransits->transitType;
        }
        return $lp;
    }

    public function getRequiredDataForDashboard(){
        // dd($this->locationPlanVisitables);
        $lp = new \stdClass();
        $lp->location_id = $this->Location->name;
        $lp->visitables = collect();
        foreach($this->locationPlanVisitables as $visitable){
            $lp->visitables = $lp->visitables->concat([$visitable->getRequiredDataForDashboard()]);
        }
        if($this->locationPlanTransits!=null){
            $lp->transit = $this->locationPlanTransits->transitType;
        }
        return $lp;
    }
}

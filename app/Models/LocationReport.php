<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LocationReport extends Model
{
    use HasFactory;
    public $timestamps=false;
    public function reports()
    {
        return $this->belongsTo(Report::class, "report_id");
    }
    public function Location()
    {
        return $this->belongsTo(Location::class, "location_id");
    }
    public function locationReportVisitables()
    {
        return $this->hasMany(LocationReportVisitable::class, "location_report_id");
    }
    public function locationReportTransits()
    {
        return $this->hasOne(LocationReportTransit::class, "location_report_id");
    }
    public function deleteVisitables(){
        foreach($this->locationReportVisitables as $visitable){
            $visitable->delete();
        }
    }

    public function deleteTransits(){
        if($this->locationReportTransits!=null){
            $this->locationReportTransits->delete();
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
        foreach($this->locationReportVisitables as $visitable){
            $lp->visitables = $lp->visitables->concat([$visitable->getRequiredData()]);
        }
        if($this->locationReportTransits!=null){
            $lp->transit = $this->locationReportTransits->transitType;
        }
        return $lp;
    }
}



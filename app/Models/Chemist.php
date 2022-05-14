<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Chemist extends Model
{
    use HasFactory;
    public function getRequiredData(string $editUrl, string $statusUrl,string $srNo):\stdClass{
        $emps = new \stdClass();
        $emps->id = $this->id;
        $emps->name = $this->name;
        $emps->email = $this->email;
        $emps->phone = $this->phone;
        $emps->status = $this->status;
        $emps->contact_person = $this->contact_person;
        $emps->amount = Utility::getAmountRatioName($this->amount);
        $emps->editUrl = route($editUrl,$this);
        $emps->statusUrl = route($statusUrl,$this);
        $emps->srNo=$srNo;
        return $emps;
    }
    public function headQuarter()
    {
        return $this->belongsTo(Location::class, "location_id");
    }
    public function locationPlanVisitable(){
        return $this->morphMany(LocationPlanVisitable::class, "visitable");
    }

}

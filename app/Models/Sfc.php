<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Sfc extends Model
{
    use HasFactory;
    public $timestamps=false;
    public function Location1()
    {
        return $this->belongsTo(Location::class, "location_id1");
    }
    public function Location2()
    {
        return $this->belongsTo(Location::class, "location_id2");
    }
    public function getRequiredData(string $editUrl,string $srNo):\stdClass{
        $emps = new \stdClass();
        $emps->location1 = $this->Location1->name;
        $emps->location2 = $this->Location2->name;
        $emps->distance = $this->distance;
        $emps->editUrl = route($editUrl,$this);
        $emps->srNo=$srNo;
        return $emps;
    }
}

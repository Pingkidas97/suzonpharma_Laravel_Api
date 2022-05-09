<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LocationPlanTransit extends Model
{
    use HasFactory;
    public $timestamps=false;
    protected $primaryKey = "locationPlan_id";
    public function LocationPlan()
    {
        return $this->belongsTo(LocationPlan::class, "locationPlan_id");
    }

}

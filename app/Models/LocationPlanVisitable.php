<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LocationPlanVisitable extends Model
{
    use HasFactory;
    public function LocationPlans()
    {
        return $this->belongsTo(LocationPlan::class, "locationPlan_id");
    }
    public function Visitable()
    {
        return $this->belongsTo(Visitable::class, "visitable_id");
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LocationPlanVisitable extends Model
{
    use HasFactory;
    public function LocationPlan()
    {
        return $this->hasMany(LocationPlan::class, "locationPlan_id");
    }
    public function Visitable()
    {
        return $this->hasMany(Visitable::class, "visitable_id");
    }
}

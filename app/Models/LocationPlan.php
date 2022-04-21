<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LocationPlan extends Model
{
    use HasFactory;
    public function plans()
    {
        return $this->hasMany(Plan::class, "plan_id");
    }
    public function Location()
    {
        return $this->hasMany(Location::class, "location_id");
    }
}

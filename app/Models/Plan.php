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

    public function locationPlan()
    {
        return $this->hasMany(LocationPlan::class, "plan_id");
    }

}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LocationReportTransit extends Model
{
    use HasFactory;
    public $timestamps=false;
    protected $primaryKey = "location_report_id";
    public function LocationPlan()
    {
        return $this->belongsTo(LocationPlan::class, "location_report_id");
    }
}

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
}

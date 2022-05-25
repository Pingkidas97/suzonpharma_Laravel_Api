<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ReportTransitDetails extends Model
{
    use HasFactory;
    public $timestamps=false;
    public $primaryKey ="report_id";
    public function reports()
    {
        return $this->belongsTo(Report::class, "report_id");
    }
}

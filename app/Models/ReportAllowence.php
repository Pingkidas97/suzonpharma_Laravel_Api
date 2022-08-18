<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ReportAllowence extends Model
{
    use HasFactory;
    public $primaryKey ="report_id";
    public function report()
    {
        return $this->belongsTo(Report::class,"report_id");
    }
}

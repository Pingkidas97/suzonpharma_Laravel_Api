<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class create_reports_admin_table extends Model
{
    use HasFactory;
    public function reports()
    {
        return $this->belongsTo(Report::class, "report_id");
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ReportAdminDetails extends Model
{
    use HasFactory;
    public function reports()
    {
        return $this->belongsTo(Report::class, "report_id");
    }
    
    public function getPurposeDetails():\stdClass{
        $r = new \stdClass();
        $r->id = $this->id;
        $r->purpose = $this->purpose;
        return $r;
    }
}

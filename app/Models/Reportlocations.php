<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Reportlocations extends Model
{
    use HasFactory;
    public $timestamps=false;
    public function report()
    {
        return $this->belongsTo(Report::class,"id");
    }
}

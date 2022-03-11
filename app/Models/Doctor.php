<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Doctor extends Model
{
    use HasFactory;

    protected $with =["visitable"];

    public function visitable()
    {
        return $this->belongsTo(Visitable::class,"id");
    }
}

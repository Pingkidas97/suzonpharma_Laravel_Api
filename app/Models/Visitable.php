<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;

class Visitable extends Model
{
    use HasFactory;
    protected $fillable = [
        'name',
        'phone',
        'email',
        'anniversary',
        'dob',
    ];
    protected $with =["location"];
    public function location()
    {
        return $this->belongsToMany(Location::class);
    }
    public function doctor()
    {
        return $this->hasOne(Doctor::class,'id');
    }
    public function cip()
    {
        return $this->hasOne(Cip::class,'id');
    }
    public function report()
    {
        return $this->hasMany(Report::class,'id');
    }
}

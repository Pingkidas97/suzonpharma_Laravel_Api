<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Work extends Model
{
    use HasFactory;
    protected $fillable = [
        'name',
    ];
    public function getRequiredData(string $editUrl):\stdClass{
        $weks = new \stdClass();
        $weks->id = $this->id;
        $weks->name = $this->name;
        $weks->editUrl = route($editUrl,$this);
        return $weks;
    }
}

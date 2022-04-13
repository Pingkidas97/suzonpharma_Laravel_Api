<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Deesignation extends Model
{
    use HasFactory;
    protected $fillable = [
        'name',
    ];
    public function getRequiredData(string $editUrl):\stdClass{
        $dees = new \stdClass();
        $dees->id = $this->id;
        $dees->name = $this->name;
        $dees->editUrl = route($editUrl,$this);
        return $dees;
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Employeerole extends Model
{
    use HasFactory;
    protected $fillable = [
        'name',
    ];
    public function getRequiredData(string $editUrl,string $srNo):\stdClass{
        $emps = new \stdClass();
        $emps->id = $this->id;
        $emps->name = $this->name;
        $emps->editUrl = route($editUrl,$this);
        $emps->srNo=$srNo;
        return $emps;
    }
}

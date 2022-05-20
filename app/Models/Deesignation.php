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

    public function employees(){
        return $this->hasMany(Employee::class, "designation_id");
    }

    public function getRequiredData(string $editUrl,string $srNo):\stdClass{
        $dees = new \stdClass();
        $dees->id = $this->id;
        $dees->name = $this->name;
        $dees->location_type =Utility::getLocationTypeName($this->location_type);
        $dees->valuation=$this->valuation;
        $dees->editUrl = route($editUrl,$this);
        $dees->srNo=$srNo;
        return $dees;
    }

    public function getForEmployeeRequireData(string $url):\stdClass{
        $dees = new \stdClass();
        $dees->id = $this->id;
        $dees->name = $this->name;
        $dees->url = route($url,$this->location_type);
        return $dees;
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Medicine extends Model
{
    use HasFactory;
    protected $fillable = [
        'name',
    ];
    public function getRequiredData(string $editUrl,string $srNo):\stdClass{
        $hol = new \stdClass();
            $hol->name =$this->name ;
            $hol->editUrl = route($editUrl,$this);
            $hol->srNo=$srNo;
        return $hol;
    }
}

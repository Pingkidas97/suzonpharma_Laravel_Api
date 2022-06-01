<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Holiday extends Model
{
    use HasFactory;
    public function getRequiredData(string $editUrl,string $srNo):\stdClass{
        $hol = new \stdClass();
            $hol->date =$this->date ;
            $hol->description = $this->description;
            $hol->editUrl = route($editUrl,$this);
            $hol->srNo=$srNo;
        return $hol;
    }
}

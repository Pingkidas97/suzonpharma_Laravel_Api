<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Allowence extends Model
{
    use HasFactory;
    public function designation()
    {
        return $this->belongsTo(Deesignation::class, "designation_id");
    }
    public function getRequiredData(string $editUrl,string $srNo):\stdClass{
        $dees = new \stdClass();
        $dees->id = $this->id;
        $dees->designation = $this->designation->name;
        $dees->hq_allowence = $this->hq_allowence;
        $dees->ex_st_allowence =$this->ex_st_allowence;
        $dees->out_st_allowence=$this->out_st_allowence;
        $dees->tr_allowence=$this->tr_allowence;
        $dees->editUrl = route($editUrl,$this);
        $dees->srNo=$srNo;
        return $dees;
    }

}

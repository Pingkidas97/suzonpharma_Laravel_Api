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
    public function getRequiredData(string $editUrl,string $statusUrl):\stdClass{
        $doc = new \stdClass();
            $doc->name = $this->name;
            $doc->email = $this->email;
            $doc->phone = $this->phone;
            $doc->status = $this->status;
            $doc->category = $this->doctor->category;
            $doc->speciality = $this->doctor->speciality;
            $doc->editUrl = route($editUrl,$this);
            $doc->statusUrl = route($statusUrl,$this);
        return $doc;
    }
}

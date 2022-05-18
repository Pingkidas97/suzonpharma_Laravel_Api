<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;

class Work extends Model
{
    use HasFactory;
    protected $fillable = [
        'name',
    ];
    public function getRequiredData(string $editUrl,string $srNo):\stdClass{
        $weks = new \stdClass();
        $weks->id = $this->id;
        $weks->name = $this->name;
        $weks->editUrl = route($editUrl,$this);
        $weks->srNo=$srNo;
        return $weks;
    }

    public static function getAllWorks():Collection{
        $works = Work::all(["id","name"]);
        foreach($works as $work){
            $work->url = route("employee.work.fieldForReport", $work);
        }
        return $works;
    }
    public static function getPlanWorks():Collection{
        $works = Work::where('id', '!=', '9')->get(["id","name"]);
        foreach($works as $work){
            $work->url = route("employee.work.field", $work);
        }
        return $works;
    }

    // public static function getReportWorks():Collection{
    //     $works = Work::where('id', '!=', '9')->get(["id","name"]);
    //     foreach($works as $work){
    //         $work->url = route("employee.work.fieldForReport", $work);
    //     }
    //     return $works;
    // }
    public function fieldWork()
    {
        return $this->hasMany(Fieldwork::class);
    }

    public function reportFieldWork()
    {
        return $this->hasMany(ReportFieldwork::class);
    }
}

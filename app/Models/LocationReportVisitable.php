<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use stdClass;

class LocationReportVisitable extends Model
{
    use HasFactory;

    // protected function setKeysForSaveQuery($query)
    // {
    // $query
    // ->where("visitable_id", '=', $this->getAttribute("visitable_id"))
    // ->where("location_report_id", '=', $this->getAttribute("location_report_id"))
    // ->where("visitable_type", "=", $this->getAttribute("visitable_type"));

    // return $query;
    // }
    public function LocationReports()
    {
        return $this->belongsTo(LocationReport::class, "location_report_id");
    }

    public function visitable()
    {
        return $this->morphTo();
    }

    public function medicines()
    {
        return $this->belongsToMany(Medicine::class, "visitable_medicines", "location_report_visitables_id", "medicine_id");
    }

    public function visitWith()
    {
        return $this->belongsToMany(Employee::class, "visitable_with_employees", "location_report_visitables_id", "employee_id");
    }

    public function delete()
    {
        $this->deleteMecicines();
        $this->deleteVisitWith();
        parent::delete();
    }

    private function deleteMecicines(){
        foreach($this->medicines as $medicine){
            $this->medicines()->detach($medicine);
        }
    }

    private function deleteVisitWith(){
        foreach($this->visitWith as $emp ){
            $this->visitWith()->detach($emp);
        }
    }

    public function getRequiredData()
    {
        $visitable = new stdClass();
        $visitable->id = $this->visitable->id;
        $visitable->class = get_class($this->visitable);
        $visitable->visit = 2;
        $visitable->remarks = $this->remarks;
        $visitable->medicines = $this->medicines->pluck("id")->all();
        $visitable->visited_with = $this->visitWith->pluck("id")->all();
        $visitable->location = [
            "lat" => $this->lat,
            "long" => $this->long
        ];
        return $visitable;
    }
}

<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use stdClass;

class LocationPlanVisitable extends Model
{
    use HasFactory;

    protected function setKeysForSaveQuery($query)
    {
        $query->where("visitable_id", '=', $this->getAttribute("visitable_id"))
            ->where("locationPlan_id", '=', $this->getAttribute("locationPlan_id"))
            ->where("visitable_type", "=", $this->getAttribute("visitable_type"));

        return $query;
    }

    public function LocationPlans()
    {
        return $this->belongsTo(LocationPlan::class, "locationPlan_id");
    }

    public function visitable()
    {
        return $this->morphTo();
    }

    public function getRequiredData()
    {
        $visitable = new stdClass();
        $visitable->id = $this->visitable->id;
        if (get_class($this->visitable) == Visitable::class) {
            if ($this->visitable->doctor == null) {
                $visitable->class = Cip::class;
            } else {
                $visitable->class = Doctor::class;
            }
        } else {
            $visitable->class = get_class($this->visitable);
        }
        return $visitable;
    }


    public function getRequiredDataForDashboard()
    {
        $visitable = new stdClass();
        $visitable->id = $this->visitable->name;
        if (get_class($this->visitable) == Visitable::class) {
            if ($this->visitable->doctor == null) {
                $visitable->class = Cip::class;
            } else {
                $visitable->class = Doctor::class;
            }
        } else {
            $visitable->class = get_class($this->visitable);
        }
        return $visitable;
    }
}

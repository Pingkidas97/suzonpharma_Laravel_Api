<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Report extends Model
{
    use HasFactory;

    protected $with = [
        "reportlocations",
        "reportcallnotes"
    ];

    public function employee()
    {
        return $this->belongsTo(Employee::class, "employee_id");
    }

    public function visitable()
    {
        return $this->belongsTo(Visitable::class, "visitable_id");
    }

    public function reportlocations()
    {
        return $this->hasOne(Reportlocations::class, 'id');
    }

    public function locationReports()
    {
        return $this->hasMany(LocationReport::class, "report_id");
    }

    public function adminPurpose()
    {
        return $this->hasOne(ReportAdminDetails::class, "report_id");
    }

    public function deleteAdminPurpose()
    {
        if ($this->adminPurpose != null) {
            $this->adminPurpose->delete();
        }
    }

    public function reportCme()
    {
        return $this->hasOne(ReportCmeDetails::class, "report_id");
    }

    public function deleteReportCme()
    {
        if ($this->reportCme != null) {
            $this->reportCme->delete();
        }
    }

    public function reportTransit()
    {
        return $this->hasOne(ReportTransitDetails::class, "report_id");
    }

    public function deleteReportTransit()
    {
        if ($this->reportTransit != null) {
            $this->reportTransit->delete();
        }
    }

    public function work()
    {
        return $this->belongsTo(Work::class, "type_id");
    }

    public function reportcallnotes()
    {
        return $this->hasOne(Reportcallnotes::class, 'id');
    }
    public function reportAllowance()
    {
        return $this->hasOne(ReportAllowence::class, 'report_id');
    }
    // public function medicines()
    // {
    // return $this->belongsToMany(Medicine::class, "visitable_medicines");
    // }
    public function getRequiredData(string $srNo, string $statusUrl, string $showUrl): \stdClass
    {
        $rep = new \stdClass();
        $rep->id = $this->id;
        $rep->date = $this->report_date;
        $rep->duration = $this->duration /*$this->visitable->name*/;
        $rep->field = $this->work->name /*$this->reportcallnotes->callnotes*/;
        if($this->reportAllowance == null){
            $rep->daily_allowance = "0.0";
            $rep->tr_allowence = "0.0";
        }else{
            $rep->daily_allowance = $this->reportAllowance->daily_allowence;
            $rep->tr_allowence = $this->reportAllowance->tr_allowence;
        }
        $rep->status = $this->status/*$this->medicines->pluck('name')*/;
        $rep->statusUrl = route($statusUrl, $this->id);
        $rep->showUrl = route($showUrl, $this->id);
        $rep->srNo = $srNo;
        return $rep;
    }

    public function getRequiredDataCAlenderReport(string $editUrl): \stdClass
    {
        $pl = new \stdClass();
        $pl->id = $this->id;
        $pl->date = $this->report_date;
        $pl->field = $this->type_id;
        $pl->duration = Utility::getDurationId($this->duration);
        $pl->showdate = date("d-M-Y", strtotime($this->report_date));
        $pl->remarks = $this->remarks;
        $pl->status = $this->status;
        $pl->url = route($editUrl, $this->id);
        $pl->locplan = collect();
        if ($this->type_id == 1) {
            $pl->purpose = $this->adminPurpose->getPurposeDetails();
        }
        if ($this->type_id == 2) {
            $pl->cme = $this->reportCme;
        }
        if ($this->type_id == 3) {
            $pl->transit = $this->reportTransit;
        }
        // $pl->cip = collect();
        foreach ($this->locationReports as $locationReport) {
            $pl->locplan = $pl->locplan->concat([
                $locationReport->getRequiredData()
            ]);
        }

        return $pl;
    }

    public function delete()
    {
        foreach ($this->locationReports as $locationReport) {
            $locationReport->delete();
        }
        if (isset($this->adminPurpose)) {
            $this->adminPurpose->delete();
        }
        parent::delete();
    }
}

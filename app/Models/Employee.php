<?php
namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Collection;
use Laravel\Sanctum\HasApiTokens;
use stdClass;

class Employee extends Model
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'phone',
        'email',
        'password',
        'doj',
        'status'
    ];

    // protected $with = [
    // "creator",
    // "headQuarter",
    // "locations",
    // "designation",
    // "manager"
    // ];
    public function creator()
    {
        return $this->belongsTo(User::class, "user_id");
    }

    public function locations()
    {
        return $this->belongsToMany(Location::class, "employee_location")->withPivot([
            "location_type"
        ]);
    }

    public function headQuarter()
    {
        return $this->belongsToMany(Location::class, "employee_location")->wherePivot("location_type", "=", "3");
    }

    public function designation()
    {
        return $this->belongsTo(Deesignation::class, "designation_id");
    }

    public function role()
    {
        return $this->belongsTo(Employeerole::class, "role_id");
    }

    public function manager()
    {
        return $this->belongsTo(Employee::class, "manager_id");
    }

    public function subordinates()
    {
        return $this->hasMany(Employee::class, "manager_id");
    }

    public function employeeVisitables()
    {
        return $this->hasMany(EmployeeVisitable::class, "employee_id");
    }

    public function permission()
    {
        return $this->hasMany(Permission::class);
    }

    public function visitables()
    {
        return $this->belongsToMany(Visitable::class, "employee_visitable")->withPivot([
            "status",
            "category_id"
        ]);
    }

    public function getHeadQuarter(): \stdClass
    {
        return $this->headQuarter->first() ? $this->headQuarter->first()->getLocationRequiredData() : new \stdClass();
    }

    public function getLocationRequiredData(): Collection
    {
        $locations = collect();
        foreach ($this->locations as $location) {
            if ($location->pivot->location_type != 3) {
                $loc = $location->getLocationRequiredData();
                $loc->location_type = Utility::getLocationTypeName($location->pivot->location_type);
                $locations = $locations->concat([
                    $loc
                ]);
            }
        }
        return $locations;
    }

    public function getAllEmployeeDoctors()
    {
        return $this->visitables->whereNotNull("doctor");
    }
    private function getSubordinates(): Collection
    {
        if ($this->subordinates == null) {
            return collect();
        }
        $subordinates = collect();
        foreach($this->subordinates as $subordinate) {
            $subordinates = $subordinates->concat($subordinate->getSubordinates()->concat([$subordinate]));
        }
        return $subordinates;
    }


    public function getAllSeniorAndJunior(): array
    {
        $returnArray = collect();
        foreach($this->getManagers() as $emp){
            $returnArray = $returnArray->concat([$this->getEmployeeDetails($emp)]);
        }
        foreach ($this->getSubordinates() as $emp){
            $returnArray = $returnArray->concat([$this->getEmployeeDetails($emp)]);
        }
        return $returnArray->all();
    }

    private function getEmployeeDetails(Employee $emp){
        $employee = new \stdClass();
        $employee->name = $emp->name;
        $employee->id = $emp->id;
        return $employee;
    }

    public function getAllEmployeeCips()
    {
        return $this->visitables->whereNotNull("cip");
    }

    public function getAllDoctors(): Collection
    {
        $doctors = $this->getAllEmployeeDoctors();
        foreach ($this->subordinates as $subordinate) {
            $doctors = $doctors->concat($subordinate->getAllDoctors());
        }
        return $doctors;
    }

    private function getManagers(): Collection
    {
        if ($this->manager == null) {
            return collect();
        }
        return $this->manager->getManagers()->concat([$this->manager]);
    }

    public function getAllManagers(): Collection
    {
        $managers = User::all();
        $managers = $managers->concat($this->getManagers());
        return $managers;
    }

    public function getAllLocations(): Collection
    {
        $allLocations = $this->locations;
        foreach ($this->subordinates as $subordinate) {
            $allLocations = $allLocations->concat($subordinate->getAllLocations());
        }
        return $allLocations->unique("id");
    }

    public function getAllRequiredLocationData(): array
    {
        $locations = array();
        foreach ($this->getAllLocations() as $location) {
            $loc = new \stdClass();
            $loc->id = $location->id;
            $loc->name = $location->name;
            $locations[] = $loc;
        }
        return $locations;
    }

    public function getAllCips(): Collection
    {
        $allCips = $this->getAllEmployeeCips();
        foreach ($this->subordinates as $subordinates) {
            $allCips = $allCips->concat($subordinates->getAllCips());
        }
        return $allCips->unique('id');
    }

    public function getAllChemists(): Collection
    {
        $allChemists = collect();
        foreach ($this->getAllLocations() as $location) {
            $allChemists = $allChemists->concat($location->chemists);
        }
        return $allChemists->unique('id');
    }

    public function getAllEmployees(): Collection
    {
        $allEmployees = collect([
            $this
        ]);
        foreach ($this->subordinates as $subordinate) {
            $allEmployees = $allEmployees->concat($subordinate->getAllEmployees());
        }
        return $allEmployees;
    }

    public function getAllVisitables(): Collection
    {
        $allVisitables = $this->visitables;
        foreach ($this->subordinates as $subordinates) {
            $allVisitables = $allVisitables->concat($subordinates->getAllVisitables());
        }
        return $allVisitables->unique('id');

        // $allVisitables = collect();
        // foreach ($this->getAllLocations() as $location) {
        //     if($location->visitables!=null){
        //         $allVisitables = $allVisitables->concat($location->visitables);
        //     }

        // }
        // return $allVisitables->unique('id');
    }

    public function reports()
    {
        return $this->hasMany(Report::class, 'employee_id');
    }

    public function plans()
    {
        return $this->hasMany(Plan::class);
    }

    public function getNextMonthPlan(string $storeUrl, Carbon $startDate): Collection
    {
        // $startDate = Carbon::now()->addMonth()->setDay(1)->format("Y-m-d");
        $endDate = $startDate->clone()
            ->addMonth()
            ->subDay()
            ->format("Y-m-d");
        $plans = $this->plans->whereBetween("plan_date", [
            $startDate->format("Y-m-d"),
            $endDate
        ]);
        $retPlan = collect();
        foreach ($plans as $plan) {
            $pl = new \stdClass();
            $pl->day = Carbon::createFromFormat("Y-m-d", $plan->plan_date)->format("d");
            $pl->duration = $plan->duration;
            $pl->storeUrl = route($storeUrl, $plan->id);
            $retPlan = $retPlan->concat([
                $pl
            ]);
        }
        return $retPlan;
    }

    public function getHolidayPlan(string $storeUrl, Carbon $startDate): Collection
    {
        // $startDate = Carbon::now()->addMonth()->setDay(1)->format("Y-m-d");
        $endDate = $startDate->clone()
            ->addMonth()
            ->subDay();
        $holidays = Holiday::whereBetween("date", [
            $startDate,
            $endDate
        ])->get();
        // $plans=$this->plans->whereBetween("plan_date",[$startDate, $endDate]);
        $retPlan = collect();
        foreach ($holidays as $holiday) {
            $pl = new \stdClass();
            $pl->day = Carbon::createFromFormat("Y-m-d", $holiday->date)->format("d");
            $retPlan = $retPlan->concat([
                $pl
            ]);
        }
        // dd($startDate,$endDate);
        while ($startDate->lessThanOrEqualTo($endDate)) {
            if ($startDate->dayOfWeekIso == 7) {
                $pl = new \stdClass();
                $pl->day = $startDate->format("d");
                $retPlan = $retPlan->concat([
                    $pl
                ]);
            }
            $startDate->addDay();
            // dump($startDate, $endDate);
        }
        // dd($retPlan);
        return $retPlan;
    }

    public function getMonthPlan(string $storeUrl, Carbon $startDate): Collection
    {
        // $startDate = Carbon::now()->addMonth()->setDay(1)->format("Y-m-d");
        $endDate = $startDate->clone()
            ->addMonth()
            ->subDay()
            ->format("Y-m-d");
        $plans = $this->plans->whereBetween("plan_date", [
            $startDate->format("Y-m-d"),
            $endDate
        ]);
        $retPlan = collect();
        foreach ($plans as $plan) {
            $pl = new \stdClass();
            $pl->day = Carbon::createFromFormat("Y-m-d", $plan->plan_date)->format("d");
            $pl->duration = $plan->duration;
            $pl->storeUrl = route($storeUrl, $plan->id);
            $retPlan = $retPlan->concat([
                $pl
            ]);
        }
        return $retPlan;
    }

    public function getMonthReport(string $storeUrl, Carbon $startDate): Collection
    {
        $start = $startDate->clone()->format("Y-m-d");
        $endDate = $startDate->clone()
            ->addMonth()
            ->subDay()
            ->format("Y-m-d");
        $reports = $this->reports->whereBetween("report_date", [
            $start,
            $endDate
        ]);
        $retPlan = collect();
        foreach ($reports as $report) {
            $pl = new \stdClass();
            $pl->day = Carbon::createFromFormat("Y-m-d", $report->report_date)->format("d");
            $pl->duration = $report->duration;
            $pl->storeUrl = route($storeUrl, $report->id);
            $retPlan = $retPlan->concat([
                $pl
            ]);
        }
        return $retPlan;
    }

    public function getEmpDetails(): \stdClass
    {
        $emps = new \stdClass();
        $emps->id = $this->id;
        $emps->name = $this->name;
        $emps->email = $this->email;
        $emps->phone = $this->phone;
        $emps->doj = $this->doj;
        $emps->location = $this->headQuarter->first()->name;
        $emps->manager = $this->manager ? $this->manager->name : "";
        $emps->role = $this->role->name;
        $emps->designation = $this->designation->name;
        $emps->headQuarter = $this->getHeadQuarter();
        $emps->locations = $this->getLocationRequiredData()->toArray();
        return $emps;
    }

    public function getManagerDetails(): \stdClass
    {
        $emps = new \stdClass();
        $emps->id = $this->id;
        $emps->name = $this->name;
        return $emps;
    }

    public function getRequiredData(string $editUrl, string $statusUrl, string $srNo): \stdClass
    {
        $emps = new \stdClass();
        $emps->id = $this->id;
        $emps->name = $this->name;
        $emps->email = $this->email;
        $emps->phone = $this->phone;
        $emps->doj = $this->doj;
        $emps->location = ($this->headQuarter->count() > 0) ? $this->headQuarter->first()->name : "";
        $emps->manager = $this->manager ? $this->manager->name : "";
        $emps->designation = $this->designation->name;
        $emps->role = $this->role->name;
        $emps->status = $this->status;
        $emps->editUrl = route($editUrl, $this);
        $emps->statusUrl = route($statusUrl, $this);
        $emps->srNo = $srNo;
        return $emps;
    }

    public function getRequiredDataTeam(string $editUrl, string $srNo): \stdClass
    {
        $emps = new \stdClass();
        $emps->id = $this->id;
        $emps->name = $this->name;
        $emps->email = $this->email;
        $emps->phone = $this->phone;
        $emps->doj = $this->doj;
        $emps->location = $this->headQuarter->first()->name;
        $emps->manager = $this->manager ? $this->manager->name : "";
        $emps->designation = $this->designation->name;
        $emps->role = $this->role->name;
        $emps->editUrl = route($editUrl, $this);
        $emps->srNo = $srNo;
        return $emps;
    }

    public function getHq(): array
    {
        return $this->headQuarter->first()->only(["id","name"]);
    }

    public function getAllPlanLocation(): Collection
    {
        $locations = $this->getAllLocations();
        $loc = collect();
        foreach ($locations as $location) {
            $loc = $loc->concat([
                $location->getRequiredPlanData()
            ]);
        }
        return $loc;
    }

    public function getEmpPermissionDetails(): \stdClass
    {
        $emps = new \stdClass();
        $emps->id = $this->id;
        $emps->name = $this->name . '(' . $this->email . ')';
        return $emps;
    }

    public function getAllPlanDoctorLocation(): Collection
    {
        $loc = collect();
        foreach ($this->locations as $location) {
            $loc = $loc->concat([
                $location->getRequiredDataForVisitable("employee.location.getLocationDoctors")
            ]);
        }
        return $loc;
    }

    public static function getDataForAdminVisitable(): Collection
    {
        $employees = Employee::where("status", 1)->get([
            "name",
            "id"
        ]);
        $employees = $employees->filter(function ($value, $key) {
            return $value->locations->count() > 0;
        });
        foreach ($employees as $employee) {
            $employee->url = route("admin.employee.location", $employee);
        }
        return $employees;
    }

    public function getRequiredDataForViewReport(string $url)
    {
        $emp = new \stdClass();
        $emp->name = $this->name;
        $emp->url = route($url, [
            "employee" => $this
        ]);
        return $emp;
    }

    public function getRequiredDataForViewPlan(string $url)
    {
        $emp = new \stdClass();
        $emp->name = $this->name;
        $emp->url = route($url, [
            "employee" => $this
        ]);
        return $emp;
    }
}

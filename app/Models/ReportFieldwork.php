<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ReportFieldwork extends Model
{
    use HasFactory;

    public function getDataForField(Employee $user, array $geoLocation = null, Report $report = null): array
    {
        switch ($this->field) {
            case 1:
                $locations = $user->getAllLocations();
                $locs = collect();
                foreach ($locations as $location) {
                    $locs = $locs->concat([
                        $location->getRequiredDataForPlan($user, $geoLocation)
                    ]);
                }
                return [
                    "value" => $locs,
                    "name" => "multilocation"
                ];
            case 2:
                return [
                    "value" => $user->getHq(),
                    "name" => "adminHQ"
                ];
                break;
            case 3:
                return [
                    "value" => $user->getAllPlanLocation(),
                    "name" => "allPlanLocation"
                ];
                break;
            case 4:
                return [
                    "value" => '',
                    "name" => "remarks"
                ];
                break;
            case 5:
                return [
                    "value" => '',
                    "name" => "purpose"
                ];
                break;
            case 6:
                return [
                    "value" => '',
                    "name" => "noOf"
                ];
                break;
            case 7:
                return [
                    "value" => '',
                    "name" => "cost"
                ];
                break;
            case 8:
                return [
                    "value" => '',
                    "name" => "km"
                ];
                break;
            case 9:
                return [
                    "value" => '',
                    "name" => "mode"
                ];
                break;
            case 10:
//                 dd(isset($report) /* , $report->work->id == 8 , $report->locationReports->first() != null */);
                if (isset($report) && $report->work->id == 8 && $report->locationReports->first() != null) {
                    $values = $report->locationReports->first()->Location->getLocationDoctors($user);
                } else {
                    $values = $user->headQuarter->first()->getLocationDoctors($user);
                }
                return [
                    "value" => $values,
                    "name" => "allDoctor"
                ];
                break;
            case 11:
                return [
                    "value" => $user->getAllPlanDoctorLocation(),
                    "name" => "allDoctorLocation"
                ];
                break;
            default:
                # code...
                return array();
            // break;
        }
    }
}

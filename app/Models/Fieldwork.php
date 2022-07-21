<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Fieldwork extends Model
{
    use HasFactory;

    public function getDataForField(Employee $user, array $geoLocation = null, Model $report=null):array
    {

        switch ($this->field) {
            case 1:
                $locations=$user->getAllLocations();
                $locs = collect();
//                 dd($geoLocation." in Fieldwork data.");
                foreach($locations as $locaction){
                    $locs = $locs->concat([$locaction->getRequiredDataForPlan($user/* , $geoLocation */)]);
                }
              return ["value" => $locs,"name"=>"multilocation"];
            case 2:
                return ["value" => $user->getHq(),"name"=>"adminHQ"];
                break;
            case 3:
                return ["value" => $user->getAllPlanLocation(),"name"=>"allPlanLocation"];
                break;
            case 10:
                if($report != null){
                    if(get_class($report) == Report::class){
                        $locaction = $report->locationReports->first()->Location;
                    }elseif(get_class($report) == Plan::class){
                        $locaction = $report->locationPlans->first()->Location;
                    }                    
                }else{
                    $locaction = $user->headQuarter->first();
                }
                return ["value" => $locaction->getLocationDoctors($user),"name"=>"allDoctor"];
                break;
            case 11:
                return ["value" => $user->getAllPlanDoctorLocation(),"name"=>"allDoctorLocation"];
                break;
            default:
                # code...
                return array();
                // break;
        }
    }
}

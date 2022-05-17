<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ReportFieldwork extends Model
{
    use HasFactory;

    public function getDataForField(Employee $user):array
    {

        switch ($this->field) {
            case 1:
                $locations=$user->getAlllocations()->filter(function ($value, $key) {
                    return $value['type']> 2;
                });
                $locs = collect();
                foreach($locations as $locaction){
                    $locs = $locs->concat([$locaction->getRequiredDataForPlan("")]);
                }
              return ["value" => $locs,"name"=>"multilocation"];
            case 2:
                return ["value" => $user->getHq(),"name"=>"adminHQ"];
                break;
            case 3:
                return ["value" => $user->getAllPlanLocation(),"name"=>"allPlanLocation"];
                break;
            case 4:
                return ["value" => '',"name"=>"remarks"];
                break;
            case 5:
                return ["value" => '',"name"=>"purpose"];
                break;
            case 6:
                return ["value" => '',"name"=>"noOf"];
                break;
            case 7:
                return ["value" => '',"name"=>"cost"];
                break;
            default:
                # code...
                return array();
                // break;
        }
    }
}

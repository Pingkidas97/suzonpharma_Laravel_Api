<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Fieldwork extends Model
{
    use HasFactory;
    // public static function getFieldDetails(int $field) :string{
    //     switch($field){
    //         case 1:
    //             return "multipleLocation";
    //         case 2:
    //             return "duration";
    //         case 3:
    //             return "1L to 2L";
    //         case 4:
    //             return "2L to 5L";
    //         case 5:
    //             return "5L to 10L";
    //         case 6:
    //             return "10L to Above";
    //         default:
    //             return "";
    //     }
    // }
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
                // $responseArray["locations"]=$locs;




              return ["value" => $locs,
                //   "value" => ($user->getAllLocations()->filter(function ($value, $key) {
                //       return $value['type']> 2;
                //     })->only(["name","id"])),
                  "name"=>"multilocation"
                ];
                // break;

            default:
                # code...
                return array();
                // break;
        }
    }
}

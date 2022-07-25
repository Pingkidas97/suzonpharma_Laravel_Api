<?php
namespace App\Models;

use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Model;

class Utility
{

    private function __construct()
    {}

    public static function generatePassword()
    {
        $comb = "abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789@/*+";
        $shfl = str_shuffle($comb);
        return substr($shfl, 0, 8);
    }

    public static function getLocationTypeName(int $type): string
    {
        switch ($type) {
            case 1:
                return "Region";
            case 2:
                return "Area";
            case 3:
                return "Head Quarter";
            case 4:
                return "Ex-Station";
            case 5:
                return "Out-Station";
            default:
                return "";
        }
    }

    public static function getLocationTypeArray(): array
    {
        return ([
            [
                'id' => '1',
                'name' => "Region"
            ],
            [
                'id' => '2',
                'name' => 'Area'
            ],
            [
                'id' => '3',
                'name' => 'Head Quaters'
            ],
            [
                'id' => '4',
                'name' => 'Ex-Station'
            ],
            [
                'id' => '5',
                'name' => 'Out-Station'
            ]
        ]);
    }

    public static function getEmployeeLocationTypeArray(): array
    {
        return ([
            [
                'id' => '4',
                'name' => 'Ex-Station'
            ],
            [
                'id' => '5',
                'name' => 'Out-Station'
            ]
        ]);
    }

    public static function getAmountRatioName(int $amount): string
    {
        switch ($amount) {
            case 1:
                return "Less Than 50K";
            case 2:
                return "50K to 1L";
            case 3:
                return "1L to 2L";
            case 4:
                return "2L to 5L";
            case 5:
                return "5L to 10L";
            case 6:
                return "10L to Above";
            default:
                return "";
        }
    }

    public static function getAmountArray(): array
    {
        return ([
            [
                'id' => '1',
                'name' => "Less Than 50K"
            ],
            [
                'id' => '2',
                'name' => '50K to 1L'
            ],
            [
                'id' => '3',
                'name' => '1L to 2L'
            ],
            [
                'id' => '4',
                'name' => '2L to 5L'
            ],
            [
                'id' => '5',
                'name' => '5L to 10'
            ],
            [
                'id' => '6',
                'name' => '10L to Above'
            ]
        ]);
    }

    public static function getPaginationPage(array $parmeters, int $pageNo, string $routeName): \stdClass
    {
        $page = new \stdClass();
        $parmeters["page"] = $page->num = $pageNo;
        $page->url = route($routeName, $parmeters);
        return $page;
    }

    public static function getPagination(int $page, int $lastPage, array $parmeters, string $routeName): array
    {
        $pagination = array();
        if ($page < $lastPage) {
            $pagination["nextPage"] = Utility::getPaginationPage($parmeters, $page + 1, $routeName);
            $pagination["lastPage"] = Utility::getPaginationPage($parmeters, $lastPage, $routeName);
        }
        if ($page > 1) {
            $pagination["firstPage"] = Utility::getPaginationPage($parmeters, 1, $routeName);
            $pagination["previousPage"] = Utility::getPaginationPage($parmeters, $page - 1, $routeName);
        }
        $details = new \stdClass();
        $details->page = ($lastPage == 0) ? 0 : $page;
        $details->last = $lastPage;
        $pagination["currentPage"] = $details;
        return $pagination;
    }

    public static function getDuration(): array
    {
        return ([
            [
                'id' => '1',
                'name' => "Full Day"
            ],
            [
                'id' => '2',
                'name' => 'Half Day'
            ]
        ]);
    }

    public static function getPermissionType(): array
    {
        return ([
            [
                'id' => '1',
                'name' => "Planning"
            ],
            [
                'id' => '2',
                'name' => 'Reporting'
            ]
        ]);
    }

    public static function getDurationName(int $duration): string
    {
        switch ($duration) {
            case 1:
                return "full";
            case 2:
                return "half";
            default:
                return "";
        }
    }

    public static function getPermissionTypeName(int $duration): string
    {
        switch ($duration) {
            case 1:
                return "Planning";
            case 2:
                return "Reporting";
            default:
                return "";
        }
    }

    public static function getDurationId(string $duration): string
    {
        switch ($duration) {
            case 'full':
                return 1;
            case 'half':
                return 2;
            default:
                return "";
        }
    }

    public static function getVisitOption(): array
    {
        return ([
            [
                'id' => '1',
                'name' => "Not Visited"
            ],
            [
                'id' => '2',
                'name' => 'Visited'
            ]
        ]);
    }

    public static function getFieldWorkDetails(Collection $fieldworks, $user, $type, $geoLocation, Model $report = null): array
    {
        $responseArray = Utility::getCommonFieldsForWork($type, $user);
        // dd($fieldworks, $geoLocation);
        foreach ($fieldworks as $fieldwork) {
            $data = $fieldwork->getDataForField($user, $geoLocation, $report);
            $responseArray["form_items"][$data["name"]]["value"] = $data["value"];
            $responseArray["form_items"][$data["name"]]["count"] = $fieldwork->count;
        }
        // $responseArray["field"] = $
        // $field = $data["name"];
        // $responseArray[$field]= $data["value"];
        // $responseArray['count']= $fieldwork->count;
        // $responseArray['field']= $fieldwork->work_id;
        // $responseArray[$i][$field] = $data["value"];
        // $responseArray[$i]['count'] = $fieldwork->count;
        // $responseArray[$i]['field'] = $fieldwork->work_id;
        // if ($responseArray[$i]['field'] == '8') {
        // $responseArray[$i]['location'] = $user->location_id;
        // }
        // if ($responseArray[$i]['field'] == '10') {
        // $responseArray[$i]['medicine'] = Medicine::all();
        // $responseArray[$i]['visit'] = Utility::getVisitOption();
        // $responseArray[$i]["employee"] = $user->getAllSeniorAndJunior();
        // }
        // if ($responseArray[$i]['field'] == '3') {
        // $responseArray[$i]['url'] = route("employee.sfc.distance");
        // }
        // }

        return $responseArray;
    }

    public static function getCommonFieldsForWork(int $type, Employee $user): array
    {
        $content["field"] = $type;
        switch ($type) {
            case 3:
                $content['url'] = route("employee.sfc.distance");
                break;
            case 8:
                $content["selected_location"] = $user->getHeadQuarter();
                break;
            case 10:
                $content['medicine'] = Medicine::all();
                $content['visit'] = Utility::getVisitOption();
                $content["employee"] = $user->getAllSeniorAndJunior();
                break;
            default:
                break;
        }
        return $content;
    }

    // public static function getFieldWorkReportDetails(Collection $fieldworks, $user): array
    // {
    // $responseArray = array();
    // // dd($fieldworks);
    // foreach ($fieldworks as $i => $fieldwork) {
    // $data = $fieldwork->getDataForField($user);
    // $field = $data["name"];
    // $responseArray[$i][$field] = $data["value"];
    // $responseArray[$i]['count'] = $fieldwork->count;
    // $responseArray[$i]['field'] = $fieldwork->work_id;
    // }
    // return $responseArray;
    // }
    public static function checkDisallowedDate(Carbon $firstDate): bool
    {
        $currentDate = Carbon::now();
//         dd($currentDate->day < 26, $firstDate->greaterThanOrEqualTo($currentDate->clone()
//             ->addMonth()
//             ->firstOfMonth()), $firstDate->greaterThanOrEqualTo($currentDate->clone()
//             ->addMonths(2)
//             ->firstOfMonth()));
        return (! ($currentDate->day < 26 && $firstDate->greaterThanOrEqualTo($currentDate->clone()
            ->addMonth()
            ->firstOfMonth()))) || ! $firstDate->greaterThanOrEqualTo($$currentDate->clone()
            ->addMonths(2)
            ->firstOfMonth());
    }

    public static function checkDisallowedDateReport(Carbon $reportDate): bool
    {
        $currentDate = Carbon::now();
        // return ($currentDate->day > 25 && $firstDate.lessThanOrEqualTo($currentDate->clone()->addMonth()->firstOfMonth()))||$firstDate->lessThanOrEqualTo($currentDate);
        // dd($currentDate, $reportDate, $currentDate->format("Y-m-d"), $currentDate->format("Y-m-d"));

        return ! ($currentDate->format("Y-m-d") == $reportDate->format("Y-m-d"));
    }

    public static function isDisabled(Carbon $date, Collection $permissions): bool
    {
        foreach ($permissions as $permission) {
            // dump($permission->startDate, $permission->endDate, $firstDate->format("Y-m-d"));
            if (Carbon::createFromFormat("Y-m-d H:i:s", $permission->startDate . " 00:00:00")->lessThanOrEqualTo($date) && Carbon::createFromFormat("Y-m-d H:i:s", $permission->endDate . " 23:59:59")->greaterThanOrEqualTo($date)) {
                // dump($firstDate->day, $firstDate);
                return false;
            }
        }
        return true;
    }

    public static function getNearDoctors(float $lat, float $long)
    {
        return DB::table("location_visitable")->selectRaw("visitable_id, location_id, lat, `long`, 
                         ( 6371000 * acos( cos( radians(?) ) *
                           cos( radians( lat ) )
                           * cos( radians( `long`) - radians(?)
                           ) + sin( radians(?) ) *
                           sin( radians( lat ) ) )
                         ) AS distance", [
            $lat,
            $long,
            $lat
        ])
            ->where("distance", "<", 200.0)
            ->orderBy("distance", 'asc')
            ->offset(0)
            ->distinct()
            ->get();
    }
}

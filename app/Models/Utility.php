<?php

namespace App\Models;

use Illuminate\Support\Collection;

class Utility{
    private function __construct(){}

    public static function generatePassword()
    {
        $comb = "abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789@/*+";
        $shfl = str_shuffle($comb);
        return substr($shfl,0,8);
    }

    public static function getLocationTypeName(int $type) :string{
        switch($type){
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
    public static function getAmountRatioName(int $amount) :string{
        switch($amount){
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

    public static function getPaginationPage(array $parmeters, int $pageNo, string $routeName):\stdClass{
        $page = new \stdClass();
        $parmeters["page"]=$page->num = $pageNo;
        $page->url = route($routeName,$parmeters);
        return $page;
    }

    public static function getPagination(int $page, int $lastPage, array $parmeters, string $routeName):Collection
    {
        $pagination = array();
        if($page !== $lastPage){
            $pagination["nextPage"]=Utility::getPaginationPage($parmeters, $page+1, $routeName);
            $pagination ["lastPage"]=Utility::getPaginationPage($parmeters, $lastPage, $routeName);
        }
        if($page !== 1){
            $pagination ["firstPage"]=Utility::getPaginationPage($parmeters, 1, $routeName);
            $pagination["previousPage"]=Utility::getPaginationPage($parmeters, $page-1, $routeName);
        }
        $details = new \stdClass();
        $details->page = $page;
        $details->last = $lastPage;
        $pagination["currentPage"]=$details;

        return collect($pagination);
    }

}

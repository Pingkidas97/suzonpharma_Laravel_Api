<?php

namespace App\Models;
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
                return "Location";
            default:
                return "";
        }
    }
}

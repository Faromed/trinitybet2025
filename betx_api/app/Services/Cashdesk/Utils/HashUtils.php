<?php


namespace App\Services\Cashdesk\Utils;

class HashUtils
{
    public static function generateSHA256($string)
    {
        return hash('sha256', $string);
    }

    public static function generateMD5($string)
    {
        return md5($string);
    }
}
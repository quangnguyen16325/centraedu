<?php
// Prevent redeclaration of functions if this file is included multiple times
if (!function_exists('is_in_vietnam')) {
    function is_in_vietnam() {
        require_once 'geolite2/GeoLite2Helper.php';
        $helper = new GeoLite2Helper();
        error_reporting(E_ALL);
        echo $helper->checkIpFromVietnam() === "VN";
        die();
    }
}

if (!function_exists('lang')) {
    function lang($l0, $l1){
        if (Session::get('lang') == 'vn')
        {
            return $l0;
        }
        if (Session::get('lang') == 'en')
        {
            return $l1;
        }
        return $l0;
    }
}

// Add function_exists checks for ALL functions in this file
// This prevents "Cannot redeclare" errors when the file is included multiple times

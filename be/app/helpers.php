<?php

if (!function_exists('idr')) {
    function idr($angka)
    {
        return number_format($angka, 0, ',', '.');
    }
}



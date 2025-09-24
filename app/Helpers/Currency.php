<?php

if (!function_exists('currency')) {
    function currency($amount) {
        return 'Shs ' . number_format($amount, 0);
    }
}
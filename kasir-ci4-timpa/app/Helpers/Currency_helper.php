<?php

if (!function_exists("formatCurrency")) {
    function formatCurrency($amount, $currency = "IDR", $locale = "id_ID") {
        $formatter = new NumberFormatter($locale, NumberFormatter::CURRENCY);
        return $formatter->formatCurrency($amount, $currency);
    }
}

if (!function_exists("parseCurrency")) {
    function parseCurrency($str) {
        return (int)preg_replace("/[^\d]/", "", $str);
    }
}
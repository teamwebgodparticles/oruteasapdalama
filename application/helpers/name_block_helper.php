<?php
defined('BASEPATH') OR exit('No direct script access allowed');

function normalize_name($name)
{
    $name = strtolower($name);
    $name = preg_replace('/[^a-z0-9\s]/', ' ', $name);
    $name = preg_replace('/\s+/', ' ', $name);
    return trim($name);
}

function is_blocked_name($contains, $inputName)
{
    if (empty($contains) || empty($inputName)) {
        return false;
    }

    $input = normalize_name($inputName);

    $contains = strtolower($contains);
    $contains = str_replace(',', '|', $contains);
    $contains = trim($contains, '|');

    $blockedList = explode('|', $contains);

    foreach ($blockedList as $block) {
        $block = normalize_name($block);

        if (strlen($block) < 2) {
            continue;
        }

        if (strpos($input, $block) !== false) {
            return true;
        }
    }

    return false;
}
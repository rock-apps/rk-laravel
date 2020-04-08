<?php

$state_machine =[];
//foreach (glob(__DIR__ . '/../src/Models/*.php') as $file) {
//    $class = basename($file, '.php');
//    $file = '\\Rockapps\\RkLaravel\\Models\\' . $class;
//    if ($class !== '_Sample' && class_exists('\\Rockapps\\RkLaravel\\Models\\' . $class) && isset($file::$state_machine)) {
//        $state_machine[strtolower($class)] =  $file::$state_machine;
//    }
//}
foreach (glob(__DIR__ . '/../src/Traits/States/*.php') as $file) {
    $class = basename($file, '.php');
    $file = '\\Rockapps\\RkLaravel\\Traits\\States\\' . $class;
//    dd($file::$state_machine);
    $state_machine[strtolower(str_replace('StateTrait','',$class))] =  $file::$state_machine;
//    if ($class !== '_Sample' && class_exists('\\Rockapps\\RkLaravel\\Traits\\States\\' . $class) && isset($file::$state_machine)) {
//        $state_machine[strtolower($class)] =  $file::$state_machine;
//    }
}
//dd($state_machine);
return $state_machine;

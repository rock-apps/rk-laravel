<?php
$state_machine = [];

foreach (glob(__DIR__ . '/../app/Models/*.php') as $file) {
    $class = basename($file, '.php');
    $file = '\\App\\Models\\' . $class;
    if ($class !== '_Sample' && class_exists('\\App\\Models\\' . $class) && isset($file::$state_machine)) {
        $state_machine[strtolower($class)] =  $file::$state_machine;
    }
}
return $state_machine;

<?php
require_once __DIR__ . '/config/config.php';
$m = new Member();
$names = ['Calista Monica Alfi', 'Farhad Khan', 'Nurman Ramadona', 'Rielno Wahyu Rizky'];
foreach ($names as $name) {
    $res = $m->search($name);
    if ($res) {
        echo $res[0]['name'] . " | " . $res[0]['position'] . " | " . $res[0]['division'] . " | " . $res[0]['photo'] . PHP_EOL;
    } else {
        echo "$name NOT FOUND" . PHP_EOL;
    }
}
?>

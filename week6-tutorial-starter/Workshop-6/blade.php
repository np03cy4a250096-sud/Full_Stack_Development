<?php

require __DIR__ . '/vendor/autoload.php';

$views = __DIR__ . '/views';
$cache = __DIR__ . '/cache';

$blade = new \eftec\bladeone\BladeOne(
    $views,
    $cache,
    \eftec\bladeone\BladeOne::MODE_AUTO
);

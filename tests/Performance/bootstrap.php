<?php

$database = dirname(__DIR__, 2).'/database/performance-rf16-rf17.sqlite';

if (! file_exists($database)) {
    touch($database);
}

require dirname(__DIR__, 2).'/vendor/autoload.php';

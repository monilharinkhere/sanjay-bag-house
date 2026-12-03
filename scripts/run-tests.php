<?php

declare(strict_types=1);

require __DIR__.'/../vendor/autoload.php';

$argvInput = $_SERVER['argv'] ?? ['phpunit'];
$argvInput[0] = 'phpunit';

exit((new PHPUnit\TextUI\Application)->run($argvInput));

<?php

declare(strict_types=1);

use App\Application;
use App\Database;

require __DIR__ . '/../vendor/autoload.php';

$path = getenv('DATABASE_PATH') ?: __DIR__ . '/../var/app.sqlite';

Application::create(Database::connect($path))->run();

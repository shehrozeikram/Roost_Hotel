<?php

require __DIR__ . '/../bootstrap.php';

use App\Core\Router;

$router = new Router();

// Register routes
require __DIR__ . '/../routes/web.php';

$router->dispatch();

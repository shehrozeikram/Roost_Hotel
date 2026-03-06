<?php

require __DIR__ . '/../bootstrap.php';

use App\Core\Auth;
use App\Controllers\ReportController;

$controller = new ReportController();
$controller->fullBreakdown();

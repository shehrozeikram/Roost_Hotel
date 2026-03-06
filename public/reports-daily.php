<?php
// Direct reports-daily entry point when rewrite is not available.
$_SERVER['REQUEST_URI'] = '/reports/daily';
require __DIR__ . '/index.php';

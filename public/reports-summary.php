<?php
// Direct entry for summary report without rewrite
$_SERVER['REQUEST_URI'] = '/reports/summary';
require __DIR__ . '/index.php';

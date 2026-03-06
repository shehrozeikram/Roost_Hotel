<?php
// Direct entry for summary report when mod_rewrite is unavailable.
$_SERVER['REQUEST_URI'] = '/reports/summary';
require __DIR__ . '/../index.php';

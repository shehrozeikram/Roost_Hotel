<?php
// Direct Z-report entry point when rewrite is not available.
$_SERVER['REQUEST_URI'] = '/cash/z-report';
require __DIR__ . '/index.php';

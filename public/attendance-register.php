<?php
// Direct attendance register entry point when rewrite is not available.
$_SERVER['REQUEST_URI'] = '/attendance-register';
require __DIR__ . '/index.php';

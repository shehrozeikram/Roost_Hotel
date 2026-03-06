<?php
// Direct POS entry point when rewrite is not available.
$_SERVER['REQUEST_URI'] = '/pos-test-fire.php';
require __DIR__ . '/index.php';

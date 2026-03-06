<?php
// Direct cash entry point when rewrite is not available.
$_SERVER['REQUEST_URI'] = '/cash';
require __DIR__ . '/index.php';

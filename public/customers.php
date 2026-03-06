<?php
// Direct entry point when rewrite is not available.
$_SERVER['REQUEST_URI'] = '/customers';
require __DIR__ . '/index.php';

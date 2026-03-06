<?php
// Direct transfers entry point when rewrite is not available.
$_SERVER['REQUEST_URI'] = '/transfers';
require __DIR__ . '/index.php';

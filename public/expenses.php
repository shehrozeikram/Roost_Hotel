<?php
// Direct expenses entry point when rewrite is not available.
$_SERVER['REQUEST_URI'] = '/expenses';
require __DIR__ . '/index.php';

<?php
// Direct receipt entry point when rewrite is not available.
$_SERVER['REQUEST_URI'] = '/pos/receipt';
require __DIR__ . '/index.php';

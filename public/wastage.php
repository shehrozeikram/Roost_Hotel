<?php
// Direct wastage entry point when rewrite is not available.
$_SERVER['REQUEST_URI'] = '/wastage';
require __DIR__ . '/index.php';

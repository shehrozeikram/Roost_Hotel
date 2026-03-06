<?php
// Direct wastage report entry point when rewrite is not available.
$_SERVER['REQUEST_URI'] = '/wastage-report';
require __DIR__ . '/index.php';

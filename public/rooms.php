<?php
// Direct rooms entry point when rewrite is not available.
$_SERVER['REQUEST_URI'] = '/rooms';
require __DIR__ . '/index.php';

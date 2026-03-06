<?php
// Direct logout entry point
$_SERVER['REQUEST_URI'] = '/logout';
require __DIR__ . '/index.php';

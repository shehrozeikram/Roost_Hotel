<?php
// Direct portal entry point when rewrite is not available.
$_SERVER['REQUEST_URI'] = '/portal';
require __DIR__ . '/index.php';

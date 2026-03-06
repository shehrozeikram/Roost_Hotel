<?php
// Direct production entry point when rewrite is not available.
$_SERVER['REQUEST_URI'] = '/production';
require __DIR__ . '/index.php';

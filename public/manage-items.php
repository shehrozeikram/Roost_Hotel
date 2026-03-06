<?php
// Direct entry point when rewrite is not available.
$_SERVER['REQUEST_URI'] = '/manage-items';
require __DIR__ . '/index.php';

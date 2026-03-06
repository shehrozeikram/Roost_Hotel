<?php
// Direct user management entry point when rewrite is not available.
$_SERVER['REQUEST_URI'] = '/users';
require __DIR__ . '/index.php';

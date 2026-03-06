<?php
// Direct login entry point for environments where rewrite is not applied.
$_SERVER['REQUEST_URI'] = '/login';
require __DIR__ . '/index.php';

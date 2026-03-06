<?php
// Direct inventory entry point for environments where rewrite is not applied.
$_SERVER['REQUEST_URI'] = '/inventory';
require __DIR__ . '/index.php';

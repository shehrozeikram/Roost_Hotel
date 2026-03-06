<?php
// Direct status entry point for environments where rewrite is not applied.
$_SERVER['REQUEST_URI'] = '/status';
require __DIR__ . '/index.php';

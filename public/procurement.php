<?php
// Direct procurement entry point for environments without rewrite.
$_SERVER['REQUEST_URI'] = '/procurement';
require __DIR__ . '/index.php';

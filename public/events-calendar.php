<?php
// Direct events calendar entry point when rewrite is not available.
$_SERVER['REQUEST_URI'] = '/events/calendar';
require __DIR__ . '/index.php';

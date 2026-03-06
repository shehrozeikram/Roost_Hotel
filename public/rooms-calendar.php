<?php
// Direct calendar entry point when rewrite is not available.
$_SERVER['REQUEST_URI'] = '/rooms/calendar';
require __DIR__ . '/index.php';

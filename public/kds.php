<?php
// Direct KDS entry point when rewrite is not available.
$_SERVER['REQUEST_URI'] = '/kds';
require __DIR__ . '/index.php';

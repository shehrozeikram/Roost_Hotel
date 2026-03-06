<?php
// Direct folio receipt entry point when rewrite is not available.
$_SERVER['REQUEST_URI'] = '/folio/receipt';
require __DIR__ . '/index.php';

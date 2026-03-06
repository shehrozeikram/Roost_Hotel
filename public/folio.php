<?php
// Direct folio entry point when rewrite is not available.
$_SERVER['REQUEST_URI'] = '/folio';
require __DIR__ . '/index.php';

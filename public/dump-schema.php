<?php
require __DIR__ . '/../bootstrap.php';
use App\Core\Database;

try {
    $pdo = Database::pdo();
    $output = "";

    $res = $pdo->query("SHOW CREATE TABLE orders")->fetch(PDO::FETCH_ASSOC);
    $output .= "ORDERS TABLE:\n" . $res['Create Table'] . "\n\n";

    $res = $pdo->query("SHOW CREATE TABLE folio_charges")->fetch(PDO::FETCH_ASSOC);
    $output .= "FOLIO_CHARGES TABLE:\n" . $res['Create Table'] . "\n\n";

    file_put_contents(__DIR__ . '/schema_dump.txt', $output);
    echo "Done. Check schema_dump.txt";

} catch (Exception $e) {
    file_put_contents(__DIR__ . '/schema_dump.txt', "Error: " . $e->getMessage());
}

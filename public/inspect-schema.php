<?php
require __DIR__ . '/../bootstrap.php';
use App\Core\Database;

try {
    $pdo = Database::pdo();

    echo "<h2>Orders Schema</h2><pre>";
    print_r($pdo->query("SHOW CREATE TABLE orders")->fetch(PDO::FETCH_ASSOC));
    echo "</pre>";

    echo "<h2>Folio Charges Schema</h2><pre>";
    print_r($pdo->query("SHOW CREATE TABLE folio_charges")->fetch(PDO::FETCH_ASSOC));
    echo "</pre>";

} catch (Exception $e) {
    echo $e->getMessage();
}

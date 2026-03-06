<?php
require __DIR__ . '/../bootstrap.php';
use App\Core\Database;
$pdo = Database::pdo();

echo "Checking dining_tables for 'Marquee':\n";
$tables = $pdo->query("SELECT * FROM dining_tables WHERE name LIKE '%Marquee%'")->fetchAll();
print_r($tables);

echo "\nChecking orders for 'Marquee' in any way (maybe table_id related):\n";
// Can't easily check orders without joining, but if tables are renamed, orders pointing to them are fine.

// Check if there's an 'event_locations' or similar? 
// Based on grep, EventsController exists. Let's see if there is an 'events' table and if it has a type/location.
echo "\nChecking schema for events table:\n";
try {
    $cols = $pdo->query("DESCRIBE events")->fetchAll(PDO::FETCH_ASSOC);
    print_r($cols);

    echo "\nChecking events content for 'Marquee':\n";
    // Assuming 'type' or 'location' column exists based on DESCRIBE, but I'll blindly check common columns if DESCRIBE fails or just `SELECT *`
    $events = $pdo->query("SELECT * FROM events LIMIT 5")->fetchAll();
    print_r($events);
} catch (Exception $e) {
    echo "No events table or error: " . $e->getMessage();
}

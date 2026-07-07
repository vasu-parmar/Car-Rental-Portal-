<?php
// Test DB connection for car rental project
define('DB_HOST','localhost');
define('DB_USER','root');
define('DB_PASS','');
define('DB_NAME','carrental');

try {
    $dbh = new PDO("mysql:host=".DB_HOST.";dbname=".DB_NAME,DB_USER, DB_PASS, array(PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES 'utf8'"));
    echo "SUCCESS: Connected to database 'carrental' successfully!\n";
    $stmt = $dbh->query("SHOW TABLES");
    $tables = $stmt->fetchAll(PDO::FETCH_COLUMN);
    echo "Tables found: " . implode(', ', $tables) . "\n";
} catch (PDOException $e) {
    echo "ERROR: " . $e->getMessage() . "\n";
    // Try without specific DB
    try {
        $dbh_no_db = new PDO("mysql:host=".DB_HOST, DB_USER, DB_PASS);
        echo "Connected to MySQL server but 'carrental' DB missing.\n";
        $dbs = $dbh_no_db->query("SHOW DATABASES")->fetchAll(PDO::FETCH_COLUMN);
        echo "Existing DBs: " . implode(', ', $dbs) . "\n";
    } catch (PDOException $e2) {
        echo "Server connection failed: " . $e2->getMessage() . "\n";
    }
}
?>

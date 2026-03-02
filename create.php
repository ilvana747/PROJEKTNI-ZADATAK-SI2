<?php
// Konfiguracija baze podataka
define('DB_HOST', 'localhost');
define('DB_USER', 'root');       // Promijeni prema svom MySQL korisniku
define('DB_PASS', '');           // Promijeni prema svojoj MySQL lozinci
define('DB_NAME', 'php_mysql_backend');

// PDO konekcija
try {
    $pdo = new PDO(
        "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8",
        DB_USER,
        DB_PASS,
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]
    );
} catch (PDOException $e) {
    die(json_encode(['error' => 'Konekcija na bazu nije uspjela: ' . $e->getMessage()]));
}
?>

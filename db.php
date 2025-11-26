<?php
// db.php - include this in other files
$DB_HOST = 'localhost';
$DB_NAME = 'crop_management';
$DB_USER = 'root';
$DB_PASS = ''; // default XAMPP MySQL root password is empty. If you set one, put it here.

try {
    $pdo = new PDO("mysql:host=$DB_HOST;dbname=$DB_NAME;charset=utf8mb4", $DB_USER, $DB_PASS);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    // For development only — shows DB errors.
    die("Database connection failed: " . $e->getMessage());
}
?>

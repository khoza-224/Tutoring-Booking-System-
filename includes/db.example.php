<?php
// Database connection using PDO (prepared statements = SQL injection protection)
// Copy this file, rename the copy to db.php, and enter your own MySQL details.
const DB_HOST = 'localhost';
const DB_NAME = 'tutoring_system';
const DB_USER = 'your_mysql_username';
const DB_PASS = 'your_mysql_password';

try {
    $pdo = new PDO(
        'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4',
        DB_USER,
        DB_PASS,
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]
    );
} catch (PDOException $ex) {
    error_log($ex->getMessage());
    http_response_code(500);
    exit('Database connection failed.');
}
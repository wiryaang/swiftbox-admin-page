
<?php

$host = getenv('DB_HOST') ?: 'localhost';
$user = getenv('DB_USER') ?: 'root';
$password = getenv('DB_PASSWORD') ?: 'root';
$db = getenv('DB_NAME') ?: 'swiftbox_db';
$port = (int) (getenv('DB_PORT') ?: 3306);

mysqli_report(MYSQLI_REPORT_OFF);

$conn = new mysqli($host, $user, $password, $db, $port);

if ($conn->connect_error) {
    error_log('SwiftBox database connection failed: ' . $conn->connect_error);
    http_response_code(500);
    exit('Unable to connect to the database. Please try again later.');
}

$conn->set_charset('utf8mb4');

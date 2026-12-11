<?php
// Database settings - change these to the values from your hosting panel
$DB_HOST = 'localhost';
$DB_USER = 'root';
$DB_PASS = '';
$DB_NAME = 'glowe_beauty';

mysqli_report(MYSQLI_REPORT_OFF);
$conn = @new mysqli($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME);
if ($conn->connect_error) {
    $conn = null; // pages show a friendly message if DB is down
} else {
    $conn->set_charset('utf8mb4');
}

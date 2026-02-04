<?php
// Start session if not already started
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Database connection details
$serverName = "localhost\\SQLEXPRESS";
$connectionOptions = [
    "Database" => "ElectricityDB",
    "TrustServerCertificate" => true,
    "CharacterSet" => "UTF-8"
];

// Connect to SQL Server using Windows Authentication
$conn = sqlsrv_connect($serverName, $connectionOptions);

// Check connection
if (!$conn) {
    die("Database connection failed: " . print_r(sqlsrv_errors(), true));
}
?>

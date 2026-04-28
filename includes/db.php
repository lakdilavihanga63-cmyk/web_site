<?php
/**
 * GlobeTrek Adventures - Database Connection
 * This file handles the connection between the website and the MySQL database.
 */

// Database configuration details
$host = 'localhost';
$user = 'root';
$pass = ''; // Default XAMPP password is empty
$dbname = 'globetrek_db';

// Create connection using MySQLi
$conn = new mysqli($host, $user, $pass, $dbname);

// Check if the connection was successful
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Start a new session to store user login information
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Set the default timezone to Sri Lanka
date_default_timezone_set('Asia/Colombo');
?>

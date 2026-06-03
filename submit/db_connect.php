<?php
/* Database settings for the local XAMPP/MySQL setup */
$servername = "localhost";
$username = "root";   // default for XAMPP
$password = "";       // default for XAMPP
$dbname = "message_app_db"; // must match your database name

/* Open the MySQL connection used by the submit pages */
$conn = new mysqli($servername, $username, $password, $dbname);

/* Stop early if the database cannot be reached */
if ($conn->connect_error) {
    die("❌ Connection failed: " . $conn->connect_error);
}
?>


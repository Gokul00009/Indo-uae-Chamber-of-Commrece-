<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "business_chamber_db";

// Create connection
$conn = new mysqli($servername, $username, $password);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Select the database
$db_selected = $conn->select_db($dbname);

// If database doesn't exist, we fallback to just the connection object
// so that setup scripts can create it.
if (!$db_selected) {
    // Database will be created by db_setup.php
}
?>
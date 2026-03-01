<?php
$conn = new mysqli("localhost", "root", "", "business_chamber_db");

if ($conn->connect_error) {
    // Try to create the DB if it doesn't exist
    $conn = new mysqli("localhost", "root", "");
    $conn->query("CREATE DATABASE IF NOT EXISTS business_chamber_db");
    $conn->select_db("business_chamber_db");
}

// Create membership_applications table if not exists
$sql1 = "CREATE TABLE IF NOT EXISTS membership_applications (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    company_name VARCHAR(100) NOT NULL,
    company_website VARCHAR(255),
    country VARCHAR(100),
    industry VARCHAR(100),
    business_description TEXT,
    status ENUM('pending', 'approved', 'rejected') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

// Create users table for login
$sql2 = "CREATE TABLE IF NOT EXISTS users (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('member', 'admin') DEFAULT 'member',
    status ENUM('active', 'inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

if ($conn->query($sql1) === TRUE && $conn->query($sql2) === TRUE) {
    echo "Tables checked/created successfully ✅";
} else {
    echo "Error creating tables: " . $conn->error;
}

$conn->close();
?>

<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "business_chamber_db";

// 1. Create connection to MySQL (without database first)
$conn = new mysqli($servername, $username, $password);

// Check connection
if ($conn->connect_error) {
    die("<div style='color:red; font-family:sans-serif;'>Connection failed: " . $conn->connect_error . "</div>");
}

// 2. Create the Database if it doesn't exist
$sql_db = "CREATE DATABASE IF NOT EXISTS $dbname";
if ($conn->query($sql_db) === TRUE) {
    // Select the database
    $conn->select_db($dbname);
} else {
    die("Error creating database: " . $conn->error);
}

// 3. Create 'users' table (for Login)
$table_users = "CREATE TABLE IF NOT EXISTS users (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('member', 'admin') DEFAULT 'member',
    status ENUM('active', 'inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

// 4. Create 'membership_applications' table (for Applications)
$table_apps = "CREATE TABLE IF NOT EXISTS membership_applications (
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

// Execute table creation
$conn->query($table_users);
$conn->query($table_apps);

// 5. Create a Default Admin User (Password: admin123) 
// Only inserts if the email doesn't already exist
$admin_email = "admin@indouaecc.org";
$check_admin = $conn->query("SELECT id FROM users WHERE email = '$admin_email'");

if ($check_admin->num_rows == 0) {
    $hashed_pw = password_hash("admin123", PASSWORD_DEFAULT);
    $conn->query("INSERT INTO users (full_name, email, password, role) VALUES ('System Admin', '$admin_email', '$hashed_pw', 'admin')");
}

// --- Success UI ---
?>
<!DOCTYPE html>
<html>

<head>
    <title>Database Setup | IUECC</title>
    <style>
        body {
            font-family: sans-serif;
            display: flex;
            align-items: center;
            justify-content: center;
            height: 100vh;
            background: #f4f7fa;
            color: #333;
        }

        .success-card {
            background: white;
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
            text-align: center;
            max-width: 400px;
        }

        .icon {
            font-size: 50px;
            color: #30722d;
            margin-bottom: 20px;
        }

        h2 {
            color: #30722d;
            margin-bottom: 10px;
        }

        p {
            color: #666;
            line-height: 1.5;
            margin-bottom: 25px;
        }

        .btn {
            display: inline-block;
            padding: 12px 25px;
            background: #30722d;
            color: white;
            text-decoration: none;
            border-radius: 10px;
            font-weight: bold;
        }

        .creds {
            background: #f9f9f9;
            padding: 15px;
            border-radius: 10px;
            font-size: 13px;
            text-align: left;
            border: 1px solid #eee;
        }
    </style>
</head>

<body>
    <div class="success-card">
        <div class="icon">✔</div>
        <h2>Database Connected!</h2>
        <p>The database <b>
                <?php echo $dbname; ?>
            </b> and necessary tables have been created successfully.</p>

        <div class="creds">
            <strong>Default Admin Login:</strong><br>
            Email: admin@indouaecc.org<br>
            Password: admin123
        </div>
        <br>
        <a href="login.php" class="btn">Go to Login Page</a>
    </div>
</body>

</html>
<?php
$conn = mysqli_connect("localhost", "root", "", "business_chamber_db");

if (!$conn) {
    die("Database connect aagala da: " . mysqli_connect_error());
}
echo "Database connected da mapla 💪";
?>
s
<?php
$host = "localhost";
$user = "root"; // XAMPP साठी default user
$pass = "";     // XAMPP साठी password usually रिकामं असतं
$db = "food_delivery";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>

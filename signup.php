<?php
require 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST["username"];
    $email    = $_POST["email"];
    $address  = $_POST["address"];
    $password = password_hash($_POST["password"], PASSWORD_DEFAULT); // सुरक्षित पासवर्ड

    $stmt = $conn->prepare("INSERT INTO users (username, email, address, password) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $username, $email, $address, $password);

    if ($stmt->execute()) {
        echo "Signup successful! <a href='index.html'>Go to login</a>";
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();
}
?>

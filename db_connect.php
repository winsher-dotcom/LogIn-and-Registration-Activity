<?php
$host = 'localhost';
$db   = 'login_registration_php';
$user = 'root'; // Change if your MySQL username is different
$pass = 'password';     // Change if your MySQL password is not empty
$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die('Connection failed: ' . $conn->connect_error);
}
?>

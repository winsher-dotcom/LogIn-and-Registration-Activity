<?php

$host = "localhost";
$user = "root";
$password = "";
$database = "login_registration_db";

$conn = mysqli_connect($host, $user, $password, $database);

if ($conn -> connect_error) {
    die("Connection failed: " . mysqli_connect_error());
}
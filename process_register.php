
<?php
// process_register.php: Handles registration form submission
require 'db_connect.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Collect and sanitize input
    $lastName = trim($_POST['LastName'] ?? '');
    $firstName = trim($_POST['FirstName'] ?? '');
    $middleName = trim($_POST['MiddleName'] ?? '');
    $birthdate = trim($_POST['birthdate'] ?? '');
    $gender = trim($_POST['gender'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = trim($_POST['EnterPassword'] ?? '');
    $confirmPassword = trim($_POST['confirmPassword'] ?? '');



    $errors = [];
    // Basic validation
    if (!$lastName || !$firstName || !$middleName || !$birthdate || !$gender || !$phone || !$email || !$password || !$confirmPassword) {
        $errors[] = 'All fields are required.';
    }
    if ($password !== $confirmPassword) {
        $errors[] = 'Passwords do not match.';
    }
    if (strlen($password) < 8) {
        $errors[] = 'Password must be at least 8 characters.';
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Invalid email address.';
    }
    if (!preg_match('/^[0-9]{10}$/', $phone)) {
        $errors[] = 'Phone number must be 10 digits.';
    }

    // Check for duplicate email
    $checkedEmail = $conn->prepare("SELECT id FROM users WHERE email = ?");
    $checkedEmail->bind_param("s", $email);
    $checkedEmail->execute();
    $checkedEmail->store_result();
    if ($checkedEmail->num_rows > 0) {
        echo '<h2>Registration Error</h2>';
        echo '<p>Email already exists. Please use a different email.</p>';
        echo '<a href="register.php">Go back to registration</a>';
        $checkedEmail->close();
        $conn->close();
        exit();
    }
    $checkedEmail->close();

    if ($errors) {
        echo '<h2>Registration Error</h2>';
        echo '<ul>';
        foreach ($errors as $error) {
            echo '<li>' . htmlspecialchars($error) . '</li>';
        }
        echo '</ul>';
        echo '<a href="register.php">Go back to registration</a>';
    } else {
        // Save to database
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $conn->prepare("INSERT INTO users (last_name, first_name, middle_name, birthdate, gender, phone, email, password_hash) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssssssss", $lastName, $firstName, $middleName, $birthdate, $gender, $phone, $email, $hashedPassword);
        if ($stmt->execute()) {
            echo '<h2>Registration Successful!</h2>';
            echo '<p>Welcome, ' . htmlspecialchars($firstName) . ' ' . htmlspecialchars($lastName) . '!</p>';
            echo '<a href="index.php">Go to Home</a>';
        } else {
            echo '<h2>Registration Error</h2>';
            echo '<p>There was a problem saving your registration. Please try again.</p>';
            echo '<a href="register.php">Go back to registration</a>';
        }
        $stmt->close();
    }
    $conn->close();
} else {
    // If accessed directly, redirect to registration form
    header('Location: index.php');
    exit();
}

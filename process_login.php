
<?php
// process_login.php: Handles login form submission
require 'db_connect.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = trim($_POST['password'] ?? '');
    $errors = [];

    if (!$email || !$password) {
        $errors[] = 'Both email and password are required.';
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Invalid email address.';
    }

    if ($errors) {
        echo '<h2>Login Error</h2>';
        echo '<ul>';
        foreach ($errors as $error) {
            echo '<li>' . htmlspecialchars($error) . '</li>';
        }
        echo '</ul>';
        echo '<a href="index.php">Go back to login</a>';
    } else {
        // Check credentials in database
        if (!$conn) {
            echo '<h2>Database Connection Error</h2>';
            echo '<p>Could not connect to the database. Please check your db_connect.php settings.</p>';
            exit();
        }
            $stmt = $conn->prepare("SELECT user_id, password_hash, role, first_name, last_name FROM users WHERE LOWER(email) = LOWER(?)");
            if (!$stmt) {
                echo '<h2>Database Error</h2>';
                echo '<p>Prepare failed: ' . htmlspecialchars($conn->error) . '</p>';
                exit();
            }
            $stmt->bind_param("s", $email);
            $stmt->execute();
            $stmt->store_result();
            if ($stmt->num_rows > 0) {
                $stmt->bind_result($user_id, $hashedPassword, $role, $firstName, $lastName);
                $stmt->fetch();
                // Debug output
                echo '<pre style="color:blue;">';
                echo "DEBUG: user_id = ".$user_id."\n";
                echo "DEBUG: hashedPassword = ".$hashedPassword."\n";
                echo "DEBUG: role = ".$role."\n";
                echo "DEBUG: firstName = ".$firstName."\n";
                echo "DEBUG: lastName = ".$lastName."\n";
                echo "DEBUG: password_verify = ".(password_verify($password, $hashedPassword) ? 'true' : 'false')."\n";
                echo '</pre>';
                if (password_verify($password, $hashedPassword)) {
                    if ($role === 'admin') {
                        echo '<pre style="color:green;">DEBUG: Redirecting to admin_users.php</pre>';
                        header('Location: admin_users.php');
                        exit();
                    } else {
                        echo '<h2>Login Successful!</h2>';
                        echo '<p>Welcome, ' . htmlspecialchars($firstName) . ' ' . htmlspecialchars($lastName) . '!</p>';
                        echo '<a href="index.php">Log out</a>';
                    }
                } else {
                    echo '<h2>Login Error</h2>';
                    echo '<p>Incorrect password.</p>';
                    echo '<a href="index.php">Go back to login</a>';
                }
            } else {
                echo '<h2>Login Error</h2>';
                echo '<p>Email not found.</p>';
                echo '<a href="index.php">Go back to login</a>';
            }
            $stmt->close();
    }
    $conn->close();
} else {
    // If accessed directly, redirect to login form
    header('Location: index.php');
    exit();
}

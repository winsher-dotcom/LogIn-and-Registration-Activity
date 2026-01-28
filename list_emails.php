<?php
require 'db_connect.php';
$result = $conn->query("SELECT email FROM users");
echo '<h2>Registered Emails</h2><ul>';
while ($row = $result->fetch_assoc()) {
    echo '<li>' . htmlspecialchars($row['email']) . '</li>';
}
echo '</ul>';
$conn->close();
?>
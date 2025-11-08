<?php
require_once 'config/config.php';
require_once 'config/database.php';

echo "<h1>Setting up Notifications System</h1>";

$db = new Database();

// Create notifications table
$create_table_sql = "
CREATE TABLE IF NOT EXISTS notifications (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    type VARCHAR(50) NOT NULL,
    title VARCHAR(255) NOT NULL,
    message TEXT NOT NULL,
    link VARCHAR(255),
    is_read BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_user_unread (user_id, is_read),
    INDEX idx_created (created_at)
)";

try {
    $db->query($create_table_sql);
    echo "<p style='color:green;'>✓ Notifications table created successfully!</p>";
} catch (Exception $e) {
    echo "<p style='color:red;'>✗ Error creating table: " . $e->getMessage() . "</p>";
}

// Test: Create a sample notification
echo "<h2>Creating a test notification...</h2>";
$user_id = 1; // Adjust this to match an existing user ID

try {
    $db->query(
        "INSERT INTO notifications (user_id, type, title, message, link) VALUES (?, ?, ?, ?, ?)",
        [
            $user_id,
            'test',
            'Welcome to Notifications!',
            'This is a test notification. Your notification system is working correctly.',
            BASE_URL . '/applicant/notifications.php'
        ]
    );
    echo "<p style='color:green;'>✓ Test notification created!</p>";
} catch (Exception $e) {
    echo "<p style='color:orange;'>Note: " . $e->getMessage() . "</p>";
}

echo "<h2>Setup Complete!</h2>";
echo "<p>The notification system is now ready to use.</p>";
echo "<p><a href='applicant/notifications.php'>View Notifications Page</a></p>";
?>

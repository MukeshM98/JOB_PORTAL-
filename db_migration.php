<?php
require_once 'config.php';

try {
    // Add role to users table if it doesn't exist
    $pdo->exec("ALTER TABLE users ADD COLUMN role ENUM('employer', 'seeker') NOT NULL DEFAULT 'seeker'");
    echo "Added role column.\n";
} catch(PDOException $e) {
    echo "Role column might already exist: " . $e->getMessage() . "\n";
}

try {
    // Create applications table
    $pdo->exec("CREATE TABLE IF NOT EXISTS applications (
        id int(11) NOT NULL AUTO_INCREMENT,
        job_id int(11) NOT NULL,
        user_id int(11) NOT NULL,
        status ENUM('pending', 'reviewed', 'accepted', 'rejected') DEFAULT 'pending',
        applied_at timestamp DEFAULT CURRENT_TIMESTAMP,
        PRIMARY KEY (id),
        FOREIGN KEY (job_id) REFERENCES jobs(id) ON DELETE CASCADE,
        FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
    )");
    echo "Created applications table.\n";
} catch(PDOException $e) {
    echo "Error creating table: " . $e->getMessage() . "\n";
}
?>

<?php
function get_db_connection() {
    $db = new SQLite3(__DIR__ . '/users.db');

    // Create users table if it doesn't exist
    $db->exec('CREATE TABLE IF NOT EXISTS users (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        username TEXT NOT NULL UNIQUE,
        password TEXT NOT NULL
    )');

    // Check if admin user exists
    $result = $db->query("SELECT COUNT(*) as count FROM users WHERE username = 'admin'");
    $row = $result->fetchArray();
    if ($row['count'] == 0) {
        // Insert admin user with a hashed password
        $admin_user = 'admin';
        $admin_pass = password_hash('password', PASSWORD_DEFAULT);
        $stmt = $db->prepare('INSERT INTO users (username, password) VALUES (:user, :pass)');
        $stmt->bindValue(':user', $admin_user, SQLITE3_TEXT);
        $stmt->bindValue(':pass', $admin_pass, SQLITE3_TEXT);
        $stmt->execute();
    }

    return $db;
}
?>
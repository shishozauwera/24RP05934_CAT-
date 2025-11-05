<?php
// create_tables.php
// Run once to create DB and tables. Delete after use.

$root = 'root';           // xampp default
$pass = '';               // xampp default
$host = '127.0.0.1';
$dbname = 'rp_karongi_library';

try {
    $pdo = new PDO("mysql:host=$host", $root, $pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
    ]);

    // Create DB
    $pdo->exec("CREATE DATABASE IF NOT EXISTS `$dbname` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    echo "Database `$dbname` created or already exists.<br>";

    // Connect to new DB
    $pdo->exec("USE `$dbname`");

    // users table
    $pdo->exec("
    CREATE TABLE IF NOT EXISTS users (
        user_id INT AUTO_INCREMENT PRIMARY KEY,
        username VARCHAR(100) NOT NULL UNIQUE,
        email VARCHAR(150) NOT NULL UNIQUE,
        password VARCHAR(255) NOT NULL,
        student_id VARCHAR(50) DEFAULT NULL,
        role ENUM('student','admin') NOT NULL DEFAULT 'student',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB;
    ");
    echo "Table `users` created.<br>";

    // books table
    $pdo->exec("
    CREATE TABLE IF NOT EXISTS books (
        book_id INT AUTO_INCREMENT PRIMARY KEY,
        title VARCHAR(255) NOT NULL,
        author VARCHAR(255) NOT NULL,
        category VARCHAR(100) NOT NULL,
        availability ENUM('available','borrowed') NOT NULL DEFAULT 'available',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB;
    ");
    echo "Table `books` created.<br>";

    // borrowed_books table
    $pdo->exec("
    CREATE TABLE IF NOT EXISTS borrowed_books (
        id INT AUTO_INCREMENT PRIMARY KEY,
        user_id INT NOT NULL,
        book_id INT NOT NULL,
        borrow_date DATE NOT NULL,
        return_date DATE DEFAULT NULL,
        status ENUM('borrowed','returned') NOT NULL DEFAULT 'borrowed',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE,
        FOREIGN KEY (book_id) REFERENCES books(book_id) ON DELETE CASCADE
    ) ENGINE=InnoDB;
    ");
    echo "Table `borrowed_books` created.<br>";

    // seed an admin user (password: Admin@123) - hashed
    $adminUsername = 'admin';
    $adminEmail = 'admin@rpkarongi.edu.rw';
    $adminPasswordPlain = 'Admin@123';
    $hash = password_hash($adminPasswordPlain, PASSWORD_DEFAULT);

    // check if admin exists
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM users WHERE username = ?");
    $stmt->execute([$adminUsername]);
    if ($stmt->fetchColumn() == 0) {
        $ins = $pdo->prepare("INSERT INTO users (username, email, password, role) VALUES (?, ?, ?, 'admin')");
        $ins->execute([$adminUsername, $adminEmail, $hash]);
        echo "Default admin created. Username: admin, Password: Admin@123<br>";
    } else {
        echo "Admin already exists, skipping creation.<br>";
    }

    echo "<br>All done. Delete this file after running for security.";
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}

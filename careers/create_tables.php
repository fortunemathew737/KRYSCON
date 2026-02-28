<?php
// Run once to create the database tables. Access this script via CLI or browser.
require __DIR__ . '/db.php';

try {
    // admins
    $pdo->exec("CREATE TABLE IF NOT EXISTS admins (
        id INT AUTO_INCREMENT PRIMARY KEY,
        username VARCHAR(100) NOT NULL UNIQUE,
        password VARCHAR(255) NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;");

    // jobs
    $pdo->exec("CREATE TABLE IF NOT EXISTS jobs (
        id INT AUTO_INCREMENT PRIMARY KEY,
        title VARCHAR(255) NOT NULL,
        location VARCHAR(255) DEFAULT NULL,
        type VARCHAR(100) DEFAULT NULL,
        description TEXT,
        requirements TEXT,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;");

    // applications
    $pdo->exec("CREATE TABLE IF NOT EXISTS applications (
        id INT AUTO_INCREMENT PRIMARY KEY,
        job_id INT NOT NULL,
        name VARCHAR(255) NOT NULL,
        email VARCHAR(255) NOT NULL,
        phone VARCHAR(50) DEFAULT NULL,
        message TEXT,
        resume_path VARCHAR(255) DEFAULT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (job_id) REFERENCES jobs(id) ON DELETE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;");

    // notifications (simple in-app notifications for admin)
    $pdo->exec("CREATE TABLE IF NOT EXISTS notifications (
        id INT AUTO_INCREMENT PRIMARY KEY,
        type VARCHAR(50),
        message TEXT,
        read_flag TINYINT(1) DEFAULT 0,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;");

    // Insert default admin if none exist
    $stmt = $pdo->query("SELECT COUNT(*) AS c FROM admins");
    $row = $stmt->fetch();
    if ($row && $row['c'] == 0) {
        $defaultUser = 'admin';
        $defaultPass = password_hash('ChangeMe123!', PASSWORD_DEFAULT);
        $ins = $pdo->prepare("INSERT INTO admins (username, password) VALUES (:u, :p)");
        $ins->execute([':u' => $defaultUser, ':p' => $defaultPass]);
        echo "Inserted default admin user 'admin' with password 'ChangeMe123!'. Please change it immediately.<br>";
    }

    echo "Tables created successfully.";
} catch (Exception $e) {
    echo 'Error creating tables: ' . htmlspecialchars($e->getMessage());
}

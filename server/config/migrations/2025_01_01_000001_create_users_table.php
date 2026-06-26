<?php

return [
    'up' => function($db) {
        $sql = "CREATE TABLE IF NOT EXISTS users (
            id CHAR(36) PRIMARY KEY,
            login VARCHAR(50) UNIQUE NOT NULL,
            password VARCHAR(255) NOT NULL,
            first_name VARCHAR(50) NOT NULL,
            last_name VARCHAR(50) NOT NULL,
            gender ENUM('male', 'female', 'other') NOT NULL,
            birth_date DATE,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
        
        $db->execute($sql);
        echo "✅ Created users table\n";
    },
    'down' => function($db) {
        $db->execute("DROP TABLE IF EXISTS users");
        echo "❌ Dropped users table\n";
    }
];
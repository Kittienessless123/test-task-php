<?php

return [
    'up' => function($db) {
        $sql = "CREATE TABLE IF NOT EXISTS migrations (
            id INT AUTO_INCREMENT PRIMARY KEY,
            migration VARCHAR(255) NOT NULL,
            batch INT NOT NULL,
            executed_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
        
        $db->execute($sql);
        echo "✅ Created migrations table\n";
    },
    'down' => function($db) {
        $db->execute("DROP TABLE IF EXISTS migrations");
        echo "❌ Dropped migrations table\n";
    }
];
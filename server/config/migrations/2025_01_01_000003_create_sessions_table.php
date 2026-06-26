<?php

return [
    'up' => function($db) {
        $sql = "CREATE TABLE IF NOT EXISTS sessions (
            id VARCHAR(255) PRIMARY KEY,
            user_id CHAR(36),
            payload TEXT NOT NULL,
            last_activity INT NOT NULL,
            FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
        
        $db->execute($sql);
        echo "✅ Created sessions table\n";
    },
    'down' => function($db) {
        $db->execute("DROP TABLE IF EXISTS sessions");
        echo "❌ Dropped sessions table\n";
    }
];
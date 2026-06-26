<?php

require_once __DIR__ . '/../../vendor/autoload.php';

use Server\Config\DatabaseManager;
use Server\Config\Database as DatabaseConfig;

if (file_exists(__DIR__ . '/../../.env')) {
    $env = parse_ini_file(__DIR__ . '/../../.env');
    foreach ($env as $key => $value) {
        $_ENV[$key] = $value;
    }
}

$command = $argv[1] ?? 'help';
$args = array_slice($argv, 2);

switch ($command) {
    case 'migrate':
        $db = DatabaseManager::getInstance();
        runMigrations($db);
        break;
        
    case 'migrate:rollback':
        $db = DatabaseManager::getInstance();
        rollbackMigrations($db);
        break;
        
    case 'migrate:refresh':
        $db = DatabaseManager::getInstance();
        rollbackMigrations($db);
        runMigrations($db);
        break;
        
    case 'seed':
        $db = DatabaseManager::getInstance();
        runSeeds($db);
        break;
        
    case 'db:create':
        createDatabase();
        break;
        
    case 'db:drop':
        dropDatabase();
        break;
        
    case 'db:reset':
        dropDatabase();
        createDatabase();
        $db = DatabaseManager::getInstance();
        runMigrations($db);
        runSeeds($db);
        break;
        
    default:
        showHelp();
}

function runMigrations($db): void
{
    $db->execute("CREATE TABLE IF NOT EXISTS migrations (
        id INT AUTO_INCREMENT PRIMARY KEY,
        migration VARCHAR(255) NOT NULL,
        batch INT NOT NULL,
        executed_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");
    
    $executed = $db->query("SELECT migration FROM migrations");
    $executed = array_column($executed, 'migration');
    
    $migrationFiles = glob(__DIR__ . '/../config/migrations/*.php');
    sort($migrationFiles);
    
    $batch = 1;
    
    foreach ($migrationFiles as $file) {
        $migrationName = basename($file, '.php');
        
        if (in_array($migrationName, $executed)) {
            echo "⏭️  Skipping {$migrationName} (already executed)\n";
            continue;
        }
        
        echo "🔄 Running {$migrationName}...\n";
        
        $migration = require $file;
        $migration['up']($db);
        
        $db->execute(
            "INSERT INTO migrations (migration, batch) VALUES (:migration, :batch)",
            ['migration' => $migrationName, 'batch' => $batch]
        );
        
        echo "✅ Completed {$migrationName}\n";
    }
    
    echo "\n🎉 All migrations completed!\n";
}

function rollbackMigrations($db): void
{
    $lastBatch = $db->query("SELECT MAX(batch) as max_batch FROM migrations");
    $lastBatch = $lastBatch[0]['max_batch'] ?? 0;
    
    if ($lastBatch === 0) {
        echo "❌ No migrations to rollback\n";
        return;
    }
    
    $migrations = $db->query(
        "SELECT migration FROM migrations WHERE batch = :batch ORDER BY id DESC",
        ['batch' => $lastBatch]
    );
    
    foreach ($migrations as $migration) {
        $migrationName = $migration['migration'];
        echo "🔄 Rolling back {$migrationName}...\n";
        
        $file = __DIR__ . "/../config/migrations/{$migrationName}.php";
        if (file_exists($file)) {
            $migrationFile = require $file;
            $migrationFile['down']($db);
        }
        
        $db->execute(
            "DELETE FROM migrations WHERE migration = :migration",
            ['migration' => $migrationName]
        );
        
        echo "✅ Rolled back {$migrationName}\n";
    }
    
    echo "\n🎉 Rollback completed!\n";
}

function runSeeds($db): void
{
    $seederFiles = glob(__DIR__ . '/../config/seeders/*.php');
    
    foreach ($seederFiles as $file) {
        $seederName = basename($file, '.php');
        echo "🌱 Running {$seederName}...\n";
        
        require_once $file;
        $className = "Server\\Config\\Seeders\\{$seederName}";
        $seeder = new $className();
        $seeder->run($db);
        
        echo "✅ Completed {$seederName}\n";
    }
    
    echo "\n🎉 All seeds completed!\n";
}

function createDatabase(): void
{
    $config = DatabaseConfig::getConfig();
    $dbName = $config['database'];
    
    $tempConfig = $config;
    $tempConfig['database'] = null;
    
    $dsn = sprintf(
        "%s:host=%s;port=%s;charset=%s",
        $tempConfig['driver'],
        $tempConfig['host'],
        $tempConfig['port'],
        $tempConfig['charset']
    );
    
    try {
        $pdo = new \PDO(
            $dsn,
            $tempConfig['username'],
            $tempConfig['password'],
            $tempConfig['options']
        );
        $pdo->exec("CREATE DATABASE IF NOT EXISTS `{$dbName}`");
        echo "✅ Database '{$dbName}' created\n";
    } catch (\PDOException $e) {
        echo "❌ Failed to create database: " . $e->getMessage() . "\n";
    }
}

function dropDatabase(): void
{
    $config = DatabaseConfig::getConfig();
    $dbName = $config['database'];
    
    $tempConfig = $config;
    $tempConfig['database'] = null;
    
    $dsn = sprintf(
        "%s:host=%s;port=%s;charset=%s",
        $tempConfig['driver'],
        $tempConfig['host'],
        $tempConfig['port'],
        $tempConfig['charset']
    );
    
    try {
        $pdo = new \PDO(
            $dsn,
            $tempConfig['username'],
            $tempConfig['password'],
            $tempConfig['options']
        );
        $pdo->exec("DROP DATABASE IF EXISTS `{$dbName}`");
        echo "❌ Database '{$dbName}' dropped\n";
    } catch (\PDOException $e) {
        echo "❌ Failed to drop database: " . $e->getMessage() . "\n";
    }
}

function showHelp(): void
{
    echo <<<HELP
Usage: php server/bin/console.php [command]

Commands:
  migrate              Run all pending migrations
  migrate:rollback     Rollback the last migration batch
  migrate:refresh      Rollback and then run all migrations
  
  seed                 Run all seeders
  
  db:create            Create the database
  db:drop              Drop the database
  db:reset             Drop, create, migrate and seed database

HELP;
}
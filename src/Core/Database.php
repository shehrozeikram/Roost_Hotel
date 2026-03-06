<?php

namespace App\Core;

use PDO;
use PDOException;

class Database
{
    private static ?PDO $pdo = null;

    public static function init(array $config): void
    {
        if (self::$pdo !== null) {
            return;
        }

        $dsn = sprintf(
            'mysql:host=%s;port=%d;dbname=%s;charset=%s',
            $config['host'] ?? '127.0.0.1',
            $config['port'] ?? 3306,
            $config['database'] ?? '',
            $config['charset'] ?? 'utf8mb4'
        );

        try {
            self::$pdo = new PDO(
                $dsn,
                $config['username'] ?? '',
                $config['password'] ?? '',
                $config['options'] ?? []
            );
        } catch (PDOException $e) {
            // If the database does not exist, attempt to create it once, then retry.
            if (str_contains($e->getMessage(), 'Unknown database') && !empty($config['database'])) {
                self::createDatabaseIfMissing($config);
                // retry with the intended database
                self::$pdo = new PDO(
                    $dsn,
                    $config['username'] ?? '',
                    $config['password'] ?? '',
                    $config['options'] ?? []
                );
                return;
            }

            $debug = Config::get('app.debug', false);
            http_response_code(500);
            if ($debug) {
                echo 'Database connection failed: ' . htmlspecialchars($e->getMessage());
            } else {
                echo 'Database connection failed.';
            }
            error_log($e->getMessage());
            exit;
        }
    }

    public static function pdo(): PDO
    {
        if (self::$pdo === null) {
            throw new \RuntimeException('Database not initialized.');
        }

        return self::$pdo;
    }

    /**
     * Attempt to create the configured database if it is missing.
     */
    private static function createDatabaseIfMissing(array $config): void
    {
        $host = $config['host'] ?? '127.0.0.1';
        $port = $config['port'] ?? 3306;
        $charset = $config['charset'] ?? 'utf8mb4';
        $dbname = $config['database'] ?? '';
        if ($dbname === '') {
            return;
        }

        $dsnNoDb = sprintf('mysql:host=%s;port=%d;charset=%s', $host, $port, $charset);

        try {
            $pdo = new PDO(
                $dsnNoDb,
                $config['username'] ?? '',
                $config['password'] ?? '',
                $config['options'] ?? []
            );

            $pdo->exec(
                sprintf(
                    'CREATE DATABASE IF NOT EXISTS `%s` CHARACTER SET %s COLLATE %s_unicode_ci',
                    str_replace('`', '', $dbname),
                    $charset,
                    $charset
                )
            );
        } catch (PDOException $e) {
            // Log but don't throw - let the main connection attempt show the error
            error_log("Failed to auto-create database: " . $e->getMessage());
        }
    }
}

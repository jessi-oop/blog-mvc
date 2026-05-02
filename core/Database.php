<?php

namespace core;

use PDO;
use PDOException;
use exceptions\DatabaseExceptions;
use services\Logger;

class Database {
    private static ?PDO $instance = null;
    private static Logger $logger;

    public static function setLogger(Logger $logger) : void {
        self::$logger = $logger;
    }

    public static function getInstance() : PDO {
        if($instance === null) {
            $config = require_once __DIR__ . '/../config/config.php';
            $db = $config['db'];

            try {
                self::$instance = new PDO(
                    "mysql:host={$db['host']};dbname={$db['name']};charset=utf8mb4",
                    $db['user'],
                    $db['pass'],
                    [
                        PDO::ATTR_MODE => PDO::ERRMODE_EXCEPTION,
                        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    ]
                );

                if(isset($logger)){
                    self::$logger->info("Database connected successfully.");
                }
            } catch (PDOException $e) {
                if(isset($logger)){
                    self::$logger->critical("Database connection failed", [
                        'error' => $e->getMessage()
                    ]);
                }
                throw new DatabaseException("Connection failed: " . $e->getMessage());
            }
        }

        return self::$instance;
    }
}
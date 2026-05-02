<?php

namespace services;

use DateTime;

class Logger {
    private $logFile = __DIR__ . '/../logs/app.log';
    private $logLevel;

    const DEBUG = 'DEBUG';
    const INFO = 'INFO';
    const WARINING = 'WARNING';
    const ERROR = 'ERROR';
    const CRITICAL = 'CRITICAL';

    private array $levels = [
        self::DEBUG => 0,
        self::INFO => 1,
        self::WARNING => 2,
        self::ERROR => 3,
        self::CRITICAL => 4
    ];

    public function __construct(){
        $config = require_once __DIR__ . '/../config/config.php';
        $this->logLevel = $config['app']['log_level'] ?? self::INFO;

        $dir = dirname($this->logFile);
        if(!is_dir($dir)){
            mkdir($dir, 0755, true);
        }
    }

    private function log(string $level, string $message, array $context = []) : void {
        if($this->levels[$level] < $this->levels[$this->logLevel]){
            return;
        }

        $timeStamp = (new DateTime()) -> format('Y-m-d H:i:s');
        $contextStr = !empty($context) ? json_encode($context) : '';

        $logEntry = sprintf(
            "[%s] [%s] %s %s\n",
            $timeStamp, 
            $level, 
            $message, 
            $contextStr
        );

        file_put_contents($this->logFile, $logEntry, FILE_APPEND);
    }

    public function debug(string $message, array $context = []) : void {
        $this->log(self::DEBUG, $message, $context);
    }

    public function info(string $message, array $context = []) : void {
        $this->log(self::INFO, $message, $context);
    }

    public function warning(string $message, array $context = []){
        $this->log(self::WARNING, $message, $context);
    }

    public function error(string $message, array $context = []){
        $this->log(self::ERROR, $message, $context);
    }

    public function critical(string $message, array $context = []){
        $this->log(self::CRITICAL, $message, $context);
    }
    
}
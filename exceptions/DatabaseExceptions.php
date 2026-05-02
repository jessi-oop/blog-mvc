<?php

namespace exception;

use Exception;

class DatabaseException extends Exception {
    public function __construct(string $message, int $code = 500){
        parent::__construct("Database Error: {$message}", $code);
    }
}
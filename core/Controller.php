<?php

namespace core;

use services\Logger;

class Controller
{
    protected Logger $logger;

    public function __construct(Logger $logger)
    {
        $this->logger = $logger;
    }

    protected function view(string $view, array $data = []): void
    {
        extract($data);

        $viewPath = __DIR__ . "/../app/views/{$view}.php";

        if (!file_exists($viewPath)) {
            $this->logger->error("View not found", ['view' => $view]);
            throw new \Exception("View {$view} not found");
        }

        require_once __DIR__ . '/../app/views/layouts/header.php';
        require_once $viewPath;
        require_once __DIR__ . '/../app/views/layouts/footer.php';
    }

    protected function redirect(string $path): void
    {
        $config = require_once __DIR__ . '/../config/config.php';
        $baseUrl = $config['app']['url'];
        header("Location: {$baseUrl}{$path}");
        exit;
    }

    protected function json(array $data, int $statusCode = 200)
    {
        http_response_code($statusCode);
        header('Content-Type: application/json');
        echo json_encode($data);
        exit;
    }
}

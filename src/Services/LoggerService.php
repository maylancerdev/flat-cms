<?php

namespace App\Services;

use Monolog\Logger;
use Monolog\Handler\StreamHandler;
use Monolog\Level;

class LoggerService
{
    private Logger $logger;

    public function __construct(string $logPath)
    {
        $this->logger = new Logger('app');
        $this->logger->pushHandler(new StreamHandler($logPath, Level::Debug));
    }

    public function getLogger(): Logger
    {
        return $this->logger;
    }
}

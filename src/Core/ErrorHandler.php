<?php

namespace App\Core;

use App\Services\LoggerService;
use Throwable;

class ErrorHandler
{
    private LoggerService $loggerService;

    public function __construct(LoggerService $loggerService)
    {
        $this->loggerService = $loggerService;
    }

    public function register(): void
    {
        set_error_handler([$this, 'handleError']);
        set_exception_handler([$this, 'handleException']);
    }

    public function handleError(int $level, string $message, string $file, int $line): void
    {
        if (error_reporting() & $level) {
            throw new \ErrorException($message, 0, $level, $file, $line);
        }
    }

    public function handleException(Throwable $exception): void
    {
        $this->loggerService->getLogger()->error($exception->getMessage(), [
            'exception' => $exception,
            'trace' => $exception->getTraceAsString(),
        ]);

        http_response_code(500);
        
        if (getenv('APP_ENV') === 'local') {
            echo "<h1>Error</h1>";
            echo "<p>" . $exception->getMessage() . "</p>";
            echo "<pre>" . $exception->getTraceAsString() . "</pre>";
        } else {
            echo "<h1>Oops!</h1>";
            echo "<p>Something went wrong. Please check the logs.</p>";
        }
    }
}

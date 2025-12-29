<?php

declare(strict_types=1);

namespace Piotr\Updatestatus;

class Log
{
    private string $logFile;

    public function __construct(string $logFile)
    {
        $this->logFile = $logFile;
    }

    public function set(string $message): void
    {
        $now = date("Y-m-d H:i:s");
        $content = $now . " - " . $message ."\n";
        file_put_contents(
            $this->logFile, 
            $content, 
            FILE_APPEND
        );
    }
}
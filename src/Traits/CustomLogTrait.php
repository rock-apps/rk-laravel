<?php

namespace Rockapps\RkLaravel\Traits;


use Bramus\Monolog\Formatter\ColoredLineFormatter;
use Monolog\Handler\StreamHandler;
use Monolog\Logger;

trait CustomLogTrait
{
    public bool $log_echo = false;
    public string $log_name = 'CUSTOM';
    public string $log_file = '';
    public Logger $log;

    /**
     * @throws \Exception
     */
    public function initLog()
    {
        if (!$this->log_file)
            $this->log_file = storage_path('/logs/' . now()->format('Ymd_His') . '.log');

        $this->log = new Logger($this->log_name);
        $this->log->pushHandler(new StreamHandler($this->log_file));

        if ($this->log_echo) {
            $streamHandler = new StreamHandler('php://stdout', Logger::DEBUG);
            $streamHandler->setFormatter(new ColoredLineFormatter());
            $this->log->pushHandler($streamHandler);
        }
    }
}

<?php

declare(strict_types = 1);

namespace Raketa\BackendTestTask\Infrastructure;

use Redis;
use RedisException;

class ConnectorFacade
{
    public string $host;
    public int $port = 6379;
    public ?string $password = null;
    public ?int $dbindex = null;

    public $connector;

    public function __construct($host, $port, $password, $dbindex)
    {
        $this->host = $host;
        $this->port = $port;
        $this->password = $password;
        $this->dbindex = $dbindex;
    }

    protected function build(): void
    {
        $redis = new Redis();

        try {
            $isConnected = $redis->connect($this->host, $this->port);
            
            if ($isConnected) {
                if ($this->password !== null) {
                    $redis->auth($this->password);
                }
                
                if ($this->dbindex !== null) {
                    $redis->select($this->dbindex);
                }
                
                // Test connection with ping
                $redis->ping();
                $this->connector = new Connector($redis);
            }
        } catch (RedisException $e) {
            throw new ConnectorException('Failed to connect to Redis: ' . $e->getMessage(), $e->getCode(), $e);
        }
    }
}

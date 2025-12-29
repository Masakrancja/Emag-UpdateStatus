<?php
declare(strict_types=1);

namespace Piotr\Updatestatus;

class DB
{
    private string $host = '';
    private string $name = '';
    private string $user = '';
    private string $pass = '';
    private ?\PDO $conn = null;

    public function __construct(array $config)
    {
        $this->host = $config['host'];
        $this->name = $config['name'];
        $this->user = $config['user'];
        $this->pass = $config['pass'];
        if ($this->conn === null) {
            $this->connect();
        }
    }

    public function getConn(): \PDO
    {
        return $this->conn;
    }

    private function connect()
    {
        $dns = 'mysql:dbname=' . $this->name . ';host=' . $this->host;
        try {
            $this->conn = new \PDO(
                $dns,
                $this->user,
                $this->pass,
                [
                    \PDO::ATTR_ERRMODE => \PDO::ERRMODE_EXCEPTION,
                    \PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8"
                ]
            );
        } catch (\PDOException $e) {
            echo $e->getMessage();
            exit();
        }
    }
}
<?php

class Database
{
    private $db_host = 'localhost';
    private $db_name = 'ngrok';
    private $db_user = 'root';
    private $db_password = '';
    private $db_port = 3306;
    private $connection;

    public function getConnection()
    {
        $this->connection = null;

        try {
            $dsn = "mysql:host=" . $this->db_host .
                   ";port=" . $this->db_port .
                   ";dbname=" . $this->db_name;

            $this->connection = new PDO(
                $dsn,
                $this->db_user,
                $this->db_password
            );

            $this->connection->setAttribute(
                PDO::ATTR_ERRMODE,
                PDO::ERRMODE_EXCEPTION
            );

        } catch (PDOException $exception) {
            echo "Connection failed: " . $exception->getMessage();
        }

        return $this->connection;
    }
}
?>
<?php
class Database
{
    private string $host;
    private string $username;
    private string $password;
    private int $port;
    private string $dbname;
    private string $charset;

    public function __construct($host, $username, $password, $port, $dbname, $charset)
    {
        $this->host     = $host;
        $this->username = $username;
        $this->password = $password;
        $this->port     = $port;
        $this->dbname   = $dbname;
        $this->charset  = $charset;
    }

    public function getConnection(): PDO
    {
        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ];
        try {
            $dsn = "mysql:host=" . $this->host . ";port=" . $this->port . ";dbname=" . $this->dbname . ";charset=" . $this->charset;
            $pdo = new PDO($dsn, $this->username, $this->password, $options);
            return $pdo;
        } catch (PDOException $e) {
            die("Error : " . $e->getMessage());
        }
    }
}

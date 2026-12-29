
<?php
class Database {
    private $host = "localhost";
    private $dbname = "eduhub";
    private $username = "root";
    private $password = "";

    public function connect() {
        $conn = new PDO(
            "mysql:host=$this->host;dbname=$this->dbname;charset=utf8mb4",
            $this->username,
            $this->password
        );

        $conn->setAttribute(
            PDO::ATTR_ERRMODE,
            PDO::ERRMODE_EXCEPTION
        );

        return $conn;
    }
}
?>

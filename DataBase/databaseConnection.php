<?php

/* 
 * Author@Navjodh Singh Kundan, T00731715
 * This file contains code that is used to connect with datatbase.
 */

class databaseConnection {
    private $host = "localhost";
    private $user = "root";
    private $password = "";
    private $dbname = "event_management";
    private $connection = "";
    
    public function connect() {
        $this->connection = null;
        try {
            $this->connection = new PDO(
                    "mysql:host=" . $this->host . ";dbname=" . $this->dbname, $this->user, $this->password
            );
            $this->connection->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch (PDOException $ex) {
            header("Location: connectionError.php");
            exit();
        }
        return $this->connection;
    }
}

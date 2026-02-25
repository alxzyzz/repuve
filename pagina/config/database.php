<?php

class Database {

    private $host = "localhost";
    private $db   = "consulta_ciudadana";
    private $user = "root";
    private $pass = "";

    public function connect() {
        $mysqli = new mysqli(
            $this->host,
            $this->user,
            $this->pass,
            $this->db
        );

        if ($mysqli->connect_error) {
            die("Error de conexión a la base de datos: " . $mysqli->connect_error);
        }

        $mysqli->set_charset("utf8mb4");

        return $mysqli;
    }
}
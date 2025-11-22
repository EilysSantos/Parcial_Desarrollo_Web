<?php
class Database {
    public static function conectar() {
        $conn = new mysqli("localhost", "root", "", "biblioteca");
        $conn->set_charset("utf8");
        return $conn;
    }
}
?>

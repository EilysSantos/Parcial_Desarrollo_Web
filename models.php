<?php
require_once "config/database.php";

class Usuario {
    private $db;

    public function __construct() {
        $this->db = Database::conectar();
    }

    public function registrar($nombre, $cedula, $fecha, $sexo, $tipo) {
        $check = $this->db->query("SELECT * FROM usuarios WHERE cedula = '$cedula'");
        if ($check->num_rows > 0) return false;

        return $this->db->query(
            "INSERT INTO usuarios(nombre, cedula, fecha_nac, sexo, tipo, activo)
            VALUES('$nombre','$cedula','$fecha','$sexo','$tipo',0)"
        );
    }

    public function listarInactivos() {
        return $this->db->query("SELECT * FROM usuarios WHERE activo = 0");
    }

    public function activar($id) {
        return $this->db->query("UPDATE usuarios SET activo = 1 WHERE id=$id");
    }

    public function listar() {
        return $this->db->query("
            SELECT u.*, 
            (SELECT COUNT(*) FROM prestamos p WHERE p.usuario_id = u.id AND p.devuelto = 0) AS libros_prestados
            FROM usuarios u
        ");
    }
}
?>

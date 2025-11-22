<?php
require_once "models/Usuario.php";

class UsuarioController {

    public function inicio() {
        require "views/registrar_usuario.php";
    }

    public function registrar() {
        $u = new Usuario();

        $ok = $u->registrar(
            $_POST["nombre"],
            $_POST["cedula"],
            $_POST["fecha"],
            $_POST["sexo"],
            $_POST["tipo"]
        );

        if ($ok) echo "Usuario registrado. Espera activación.";
        else echo "La cédula ya existe.";

        require "views/registrar_usuario.php";
    }

    public function listarInactivos() {
        $u = new Usuario();
        $usuarios = $u->listarInactivos();
        require "views/activar_usuarios.php";
    }
}
?>

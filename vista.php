<?php require "views/header.php"; ?>

<h2>Registro de Estudiantes y Profesores</h2>

<form action="index.php?controller=Usuario&action=registrar" method="POST">
    <input type="text" name="nombre" placeholder="Nombre" required>
    <input type="text" name="cedula" placeholder="Cédula" required>
    <input type="date" name="fecha" required>
    
    <select name="sexo">
        <option value="M">Masculino</option>
        <option value="F">Femenino</option>
    </select>

    <select name="tipo">
        <option value="estudiante">Estudiante</option>
        <option value="profesor">Profesor</option>
    </select>

    <button type="submit">Registrar</button>
</form>

<?php require "views/footer.php"; ?>

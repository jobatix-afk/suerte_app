<?php
session_start();
if (!isset($_SESSION["id_usuario"])) {
    header("Location: ../login.php");
    exit;
}

require_once "../config/conexion.php";

$mensaje = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = trim($_POST["nombre"] ?? "");
    $telefono = trim($_POST["telefono"] ?? "");
    $direccion = trim($_POST["direccion"] ?? "");
    $fecha_nacimiento = trim($_POST["fecha_nacimiento"] ?? "");

    if ($nombre === "") {
        $mensaje = "El nombre es obligatorio.";
    } else {
        $sql = "INSERT INTO Cliente (nombre, telefono, direccion, fecha_nacimiento)
                VALUES (?, ?, ?, ?)";
        $stmt = $conexion->prepare($sql);
        $stmt->bind_param("ssss", $nombre, $telefono, $direccion, $fecha_nacimiento);
        if ($stmt->execute()) {
            $mensaje = "Cliente registrado correctamente.";
        } else {
            $mensaje = "Error al registrar el cliente.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Nuevo Cliente - La Suerte</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f5f5f5; }
        .contenedor {
            width: 420px;
            margin: 40px auto;
            background: #ffffff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        h2 { text-align: center; margin-bottom: 15px; }
        label { display: block; margin-top: 10px; }
        input[type="text"], input[type="date"] {
            width: 100%;
            padding: 7px;
            margin-top: 4px;
            box-sizing: border-box;
        }
        .btn {
            margin-top: 15px;
            padding: 8px 15px;
            background: #007bff;
            color: #fff;
            border: none;
            cursor: pointer;
        }
        .btn:hover { background: #0056b3; }
        .mensaje { margin-top: 10px; color: green; }
        .error { color: red; }
        a { text-decoration: none; color: #007bff; }
        a:hover { text-decoration: underline; }
    </style>
</head>
<body>
<div class="contenedor">
    <h2>Nuevo Cliente</h2>
    <form method="post" action="nuevo_cliente.php">
        <label>Nombre:</label>
        <input type="text" name="nombre" required>

        <label>Teléfono:</label>
        <input type="text" name="telefono">

        <label>Dirección:</label>
        <input type="text" name="direccion">

        <label>Fecha de nacimiento:</label>
        <input type="date" name="fecha_nacimiento">

        <button type="submit" class="btn">Guardar</button>
        <a href="lista_clientes.php" class="btn" style="background:#6c757d;">Regresar</a>

        <?php if ($mensaje != ""): ?>
            <div class="mensaje"><?php echo $mensaje; ?></div>
        <?php endif; ?>
    </form>
</div>
</body>
</html>

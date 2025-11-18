<?php
session_start();
require_once "config/conexion.php";

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $usuario = trim($_POST["usuario"] ?? "");
    $clave   = trim($_POST["clave"] ?? "");

    if ($usuario === "" || $clave === "") {
        $error = "Por favor ingrese usuario y contraseña.";
    } else {
        $sql = "SELECT * FROM Usuario WHERE nombre_usuario = ? AND clave = ?";
        $stmt = $conexion->prepare($sql);
        $stmt->bind_param("ss", $usuario, $clave);
        $stmt->execute();
        $resultado = $stmt->get_result();

        if ($resultado && $resultado->num_rows == 1) {
            $row = $resultado->fetch_assoc();

            $_SESSION["id_usuario"] = $row["id_usuario"];
            $_SESSION["nombre_usuario"] = $row["nombre_usuario"];
            $_SESSION["rol"] = $row["rol"];

            header("Location: menu.php");
            exit;
        } else {
            $error = "Usuario o contraseña incorrectos.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Login - Tienda La Suerte</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f5f5f5;
        }
        .contenedor {
            width: 320px;
            margin: 100px auto;
            background: #ffffff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        h2 {
            text-align: center;
            margin-bottom: 20px;
        }
        label {
            display: block;
            margin-top: 10px;
        }
        input[type="text"],
        input[type="password"] {
            width: 100%;
            padding: 8px;
            margin-top: 5px;
            box-sizing: border-box;
        }
        .btn {
            margin-top: 15px;
            width: 100%;
            padding: 10px;
            background: #007bff;
            color: #fff;
            border: none;
            cursor: pointer;
        }
        .btn:hover {
            background: #0056b3;
        }
        .error {
            color: red;
            margin-top: 10px;
            text-align: center;
        }
    </style>
</head>
<body>
<div class="contenedor">
    <h2>Login - La Suerte</h2>
    <form method="post" action="login.php">
        <label>Usuario:</label>
        <input type="text" name="usuario">

        <label>Contraseña:</label>
        <input type="password" name="clave">

        <button type="submit" class="btn">Ingresar</button>

        <?php if ($error != ""): ?>
            <div class="error"><?php echo $error; ?></div>
        <?php endif; ?>
    </form>
</div>
</body>
</html>

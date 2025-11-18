<?php
session_start();

if (!isset($_SESSION["id_usuario"])) {
    header("Location: login.php");
    exit;
}

$nombre_usuario = $_SESSION["nombre_usuario"] ?? "";
$rol = $_SESSION["rol"] ?? "";
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Menú Principal - La Suerte</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f5f5f5;
        }
        .contenedor {
            width: 500px;
            margin: 60px auto;
            background: #ffffff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        h2 {
            text-align: center;
        }
        .usuario {
            text-align: right;
            font-size: 0.9em;
            margin-bottom: 15px;
        }
        ul {
            list-style: none;
            padding-left: 0;
        }
        li {
            margin: 8px 0;
        }
        a {
            text-decoration: none;
            color: #007bff;
        }
        a:hover {
            text-decoration: underline;
        }
        .logout {
            margin-top: 15px;
            text-align: center;
        }
    </style>
</head>
<body>
<div class="contenedor">
    <div class="usuario">
        Usuario: <strong><?php echo htmlspecialchars($nombre_usuario); ?></strong>
        (<?php echo htmlspecialchars($rol); ?>)
    </div>

    <h2>Menú Principal</h2>

    <ul>
        <li><a href="clientes/lista_clientes.php">Gestión de Clientes</a></li>
        <li><a href="apuestas/lista_apuestas.php">Gestión de Apuestas</a></li>
        <li><a href="resultados/registrar_resultado.php">Registro de Resultados</a></li>
        <li><a href="cobros/cobrar_premio.php">Cobro de Premios</a></li>
        <li><a href="reportes/reporte_recaudacion.php">Reportes de Recaudación</a></li>
    </ul>

    <div class="logout">
        <a href="logout.php">Cerrar sesión</a>
    </div>
</div>
</body>
</html>

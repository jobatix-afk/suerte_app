<?php
session_start();
if (!isset($_SESSION["id_usuario"])) {
    header("Location: ../login.php");
    exit;
}

require_once "../config/conexion.php";

$sql = "SELECT id_cliente, nombre, telefono, direccion, fecha_nacimiento
        FROM Cliente
        ORDER BY nombre ASC";
$resultado = $conexion->query($sql);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Lista de Clientes - La Suerte</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f5f5f5; }
        .contenedor {
            width: 800px;
            margin: 40px auto;
            background: #ffffff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        h2 { text-align: center; margin-bottom: 15px; }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        th, td {
            border: 1px solid #dddddd;
            padding: 8px;
            text-align: left;
        }
        th { background: #f0f0f0; }
        .acciones {
            margin-bottom: 10px;
            text-align: right;
        }
        .btn {
            display: inline-block;
            padding: 7px 12px;
            background: #007bff;
            color: #fff;
            text-decoration: none;
            border-radius: 4px;
        }
        .btn:hover { background: #0056b3; }
        .volver {
            margin-top: 10px;
            display: inline-block;
            background: #6c757d;
        }
    </style>
</head>
<body>
<div class="contenedor">
    <h2>Clientes</h2>

    <div class="acciones">
        <a href="nuevo_cliente.php" class="btn">+ Nuevo Cliente</a>
    </div>

    <table>
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Teléfono</th>
            <th>Dirección</th>
            <th>Fecha nacimiento</th>
        </tr>
        <?php if ($resultado && $resultado->num_rows > 0): ?>
            <?php while ($row = $resultado->fetch_assoc()): ?>
                <tr>
                    <td><?php echo htmlspecialchars($row["id_cliente"]); ?></td>
                    <td><?php echo htmlspecialchars($row["nombre"]); ?></td>
                    <td><?php echo htmlspecialchars($row["telefono"]); ?></td>
                    <td><?php echo htmlspecialchars($row["direccion"]); ?></td>
                    <td><?php echo htmlspecialchars($row["fecha_nacimiento"]); ?></td>
                </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr>
                <td colspan="5">No hay clientes registrados.</td>
            </tr>
        <?php endif; ?>
    </table>

    <a href="../menu.php" class="btn volver">Volver al menú</a>
</div>
</body>
</html>

<?php
session_start();
if (!isset($_SESSION["id_usuario"])) {
    header("Location: ../login.php");
    exit;
}

require_once "../config/conexion.php";

$sql = "
SELECT A.id_apuesta, C.nombre AS cliente, S.fecha_sorteo, 
       S.numero_sorteo_dia, A.numero_jugado, A.monto, A.fecha_hora
FROM Apuesta A
JOIN Cliente C ON A.id_cliente = C.id_cliente
JOIN Sorteo S ON A.id_sorteo = S.id_sorteo
ORDER BY A.fecha_hora DESC";
$apuestas = $conexion->query($sql);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Apuestas - La Suerte</title>
    <style>
        body { font-family: Arial, sans-serif; background:#f5f5f5; }
        .contenedor {
            width: 950px;
            margin: 40px auto;
            background:#ffffff;
            padding: 20px;
            border-radius:8px;
            box-shadow:0 0 10px rgba(0,0,0,0.1);
        }
        table { width:100%; border-collapse:collapse; margin-top:15px; }
        th, td {
            border:1px solid #ccc;
            padding:8px;
            text-align:left;
        }
        th { background:#f0f0f0; }
        .btn {
            padding:8px 12px;
            background:#007bff;
            color:#fff;
            text-decoration:none;
            border-radius:4px;
        }
        .btn:hover { background:#0056b3; }
    </style>
</head>
<body>
<div class="contenedor">
    <h2>Lista de Apuestas</h2>
    <a href="nueva_apuesta.php" class="btn">+ Nueva Apuesta</a>

    <table>
        <tr>
            <th>ID</th>
            <th>Cliente</th>
            <th>Fecha del sorteo</th>
            <th># Sorteo</th>
            <th>Número jugado</th>
            <th>Monto</th>
            <th>Fecha y hora</th>
        </tr>
        <?php while ($row = $apuestas->fetch_assoc()): ?>
        <tr>
            <td><?php echo $row['id_apuesta']; ?></td>
            <td><?php echo $row['cliente']; ?></td>
            <td><?php echo $row['fecha_sorteo']; ?></td>
            <td><?php echo $row['numero_sorteo_dia']; ?></td>
            <td><?php echo $row['numero_jugado']; ?></td>
            <td>Q<?php echo number_format($row['monto'],2); ?></td>
            <td><?php echo $row['fecha_hora']; ?></td>
        </tr>
        <?php endwhile; ?>
    </table>

    <a href="../menu.php" class="btn" style="background:#6c757d;">Volver al menú</a>
</div>
</body>
</html>

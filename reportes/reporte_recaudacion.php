<?php
session_start();
if (!isset($_SESSION["id_usuario"])) {
    header("Location: ../login.php");
    exit;
}

require_once "../config/conexion.php";

$fecha_inicio = $_POST["fecha_inicio"] ?? "";
$fecha_fin    = $_POST["fecha_fin"] ?? "";

$condicion = "";
$tipos = "";
$params = [];

if ($fecha_inicio != "" && $fecha_fin != "") {
    $condicion = "WHERE S.fecha_sorteo BETWEEN ? AND ?";
    $params[] = $fecha_inicio;
    $params[] = $fecha_fin;
    $tipos = "ss";
}

$sql = "
SELECT 
    S.fecha_sorteo,
    TS.nombre AS tipo_sorteo,
    COALESCE(SUM(A.monto), 0) AS total_recaudado,
    COALESCE(SUM(CP.monto_pagado), 0) AS total_pagado
FROM Sorteo S
JOIN TipoSorteo TS ON S.id_tipo_sorteo = TS.id_tipo_sorteo
LEFT JOIN Apuesta A ON A.id_sorteo = S.id_sorteo
LEFT JOIN CobroPremio CP ON CP.id_apuesta = A.id_apuesta
";

if ($condicion != "") {
    $sql .= " " . $condicion;
}

$sql .= "
GROUP BY S.fecha_sorteo, TS.nombre
ORDER BY S.fecha_sorteo DESC, TS.nombre ASC
";

$stmt = $conexion->prepare($sql);

if ($condicion != "" && $stmt) {
    $stmt->bind_param($tipos, ...$params);
    $stmt->execute();
    $resultado = $stmt->get_result();
} else {
    $resultado = $conexion->query($sql);
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Reporte de Recaudación - La Suerte</title>
<style>
    body { font-family: Arial; background:#f5f5f5; }
    .contenedor { width:900px; margin:40px auto; background:white; padding:20px; border-radius:8px; }
    h2 { text-align:center; }
    form { text-align:center; margin-bottom:15px; }
    table { width:100%; border-collapse: collapse; }
    th, td { border:1px solid #ccc; padding:8px; font-size:0.9em; }
    th { background:#e6e6e6; }
    .btn {
        padding:7px 15px;
        background:#007bff; color:white; border:none; cursor:pointer; margin-left:5px;
    }
    .btn:hover { background:#0056b3; }
    .volver { display:inline-block; margin-top:10px; background:#6c757d; color:white; padding:8px 12px; text-decoration:none; }
    .volver:hover { background:#545b62; }
</style>
</head>
<body>
<div class="contenedor">
<h2>Reporte de Recaudación</h2>

<form method="post">
    <label>Fecha inicio:</label>
    <input type="date" name="fecha_inicio" value="<?php echo $fecha_inicio; ?>">
    <label>Fecha fin:</label>
    <input type="date" name="fecha_fin" value="<?php echo $fecha_fin; ?>">
    <button type="submit" class="btn">Filtrar</button>
</form>

<table>
<tr>
    <th>Fecha del sorteo</th>
    <th>Tipo de sorteo</th>
    <th>Total recaudado</th>
    <th>Total pagado</th>
    <th>Diferencia</th>
</tr>

<?php if ($resultado && $resultado->num_rows > 0): ?>
    <?php while ($row = $resultado->fetch_assoc()): ?>
        <?php
            $recaudado = $row["total_recaudado"] ?: 0;
            $pagado    = $row["total_pagado"] ?: 0;
            $diferencia = $recaudado - $pagado;
        ?>
        <tr>
            <td><?php echo $row["fecha_sorteo"]; ?></td>
            <td><?php echo $row["tipo_sorteo"]; ?></td>
            <td>Q<?php echo number_format($recaudado, 2); ?></td>
            <td>Q<?php echo number_format($pagado, 2); ?></td>
            <td>Q<?php echo number_format($diferencia, 2); ?></td>
        </tr>
    <?php endwhile; ?>
<?php else: ?>
<tr>
    <td colspan="5" style="text-align:center;">No hay datos para mostrar.</td>
</tr>
<?php endif; ?>
</table>

<a href="../menu.php" class="volver">Volver al menú</a>
</div>
</body>
</html>

<?php
session_start();
if (!isset($_SESSION["id_usuario"])) {
    header("Location: ../login.php");
    exit;
}

require_once "../config/conexion.php";

$mensaje = "";

// Obtener lista de sorteos (los más recientes primero)
$sql = "
SELECT S.id_sorteo, S.fecha_sorteo, S.numero_sorteo_dia, 
       TS.nombre AS tipo_sorteo, S.numero_ganador, S.estado
FROM Sorteo S
JOIN TipoSorteo TS ON S.id_tipo_sorteo = TS.id_tipo_sorteo
ORDER BY S.fecha_sorteo DESC, TS.nombre ASC, S.numero_sorteo_dia ASC
";
$sorteos = $conexion->query($sql);

// Procesar registro de número ganador
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id_sorteo = $_POST["id_sorteo"] ?? "";
    $numero_ganador = $_POST["numero_ganador"] ?? "";

    if ($id_sorteo === "" || $numero_ganador === "") {
        $mensaje = "Debe seleccionar un sorteo e ingresar el número ganador.";
    } else if ($numero_ganador < 0 || $numero_ganador > 99) {
        $mensaje = "El número ganador debe estar entre 0 y 99.";
    } else {
        $sqlUpdate = "UPDATE Sorteo 
                      SET numero_ganador = ?, estado = 'realizado'
                      WHERE id_sorteo = ?";
        $stmt = $conexion->prepare($sqlUpdate);
        $stmt->bind_param("ii", $numero_ganador, $id_sorteo);

        if ($stmt->execute()) {
            $mensaje = "Número ganador registrado correctamente.";
        } else {
            $mensaje = "Error al registrar el número ganador.";
        }
    }

    // Recargar la lista de sorteos actualizada
    $sorteos = $conexion->query($sql);
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registro de Resultados - La Suerte</title>
    <style>
        body { font-family: Arial, sans-serif; background:#f5f5f5; }
        .contenedor {
            width: 900px;
            margin: 40px auto;
            background:#ffffff;
            padding:20px;
            border-radius:8px;
            box-shadow:0 0 10px rgba(0,0,0,0.1);
        }
        h2 { text-align:center; margin-bottom:15px; }
        label { display:block; margin-top:10px; }
        select, input[type="number"] {
            width:100%;
            padding:7px;
            margin-top:4px;
            box-sizing:border-box;
        }
        .btn {
            margin-top:15px;
            padding:8px 15px;
            background:#007bff;
            color:#fff;
            border:none;
            cursor:pointer;
        }
        .btn:hover { background:#0056b3; }
        .mensaje { margin-top:10px; text-align:center; color:green; }
        .error { color:red; }
        table { width:100%; border-collapse:collapse; margin-top:20px; }
        th, td {
            border:1px solid #ccc;
            padding:6px;
            font-size:0.9em;
        }
        th { background:#f0f0f0; }
        .volver {
            margin-top:10px;
            display:inline-block;
            background:#6c757d;
            color:#fff;
            text-decoration:none;
            padding:7px 12px;
            border-radius:4px;
        }
        .volver:hover { background:#545b62; }
    </style>
</head>
<body>
<div class="contenedor">
    <h2>Registro de Números Ganadores</h2>

    <form method="post">
        <label>Sorteo:</label>
        <select name="id_sorteo">
            <option value="">Seleccione un sorteo</option>
            <?php if ($sorteos && $sorteos->num_rows > 0): ?>
                <?php 
                // Volvemos al inicio del result set para llenar el combo y la tabla
                $sorteos->data_seek(0);
                while ($s = $sorteos->fetch_assoc()): ?>
                    <option value="<?php echo $s['id_sorteo']; ?>">
                        <?php
                        echo $s['fecha_sorteo'] . " - " . $s['tipo_sorteo'] . 
                             " (Sorteo #" . $s['numero_sorteo_dia'] . ")";
                        if (!is_null($s["numero_ganador"])) {
                            echo " - Ganador: " . $s["numero_ganador"];
                        }
                        ?>
                    </option>
                <?php endwhile; ?>
            <?php endif; ?>
        </select>

        <label>Número ganador (00–99):</label>
        <input type="number" name="numero_ganador" min="0" max="99">

        <button type="submit" class="btn">Guardar resultado</button>
        <a href="../menu.php" class="volver">Volver al menú</a>

        <?php if ($mensaje != ""): ?>
            <div class="mensaje"><?php echo $mensaje; ?></div>
        <?php endif; ?>
    </form>

    <h3>Listado de sorteos</h3>
    <?php
    // Volvemos a ejecutar para la tabla (porque ya usamos el puntero arriba)
    $sorteosTabla = $conexion->query($sql);
    ?>
    <table>
        <tr>
            <th>ID</th>
            <th>Fecha</th>
            <th>Tipo</th>
            <th># Sorteo</th>
            <th>Número ganador</th>
            <th>Estado</th>
        </tr>
        <?php if ($sorteosTabla && $sorteosTabla->num_rows > 0): ?>
            <?php while ($row = $sorteosTabla->fetch_assoc()): ?>
                <tr>
                    <td><?php echo $row["id_sorteo"]; ?></td>
                    <td><?php echo $row["fecha_sorteo"]; ?></td>
                    <td><?php echo $row["tipo_sorteo"]; ?></td>
                    <td><?php echo $row["numero_sorteo_dia"]; ?></td>
                    <td><?php echo is_null($row["numero_ganador"]) ? "-" : $row["numero_ganador"]; ?></td>
                    <td><?php echo $row["estado"]; ?></td>
                </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr><td colspan="6">No hay sorteos registrados.</td></tr>
        <?php endif; ?>
    </table>
</div>
</body>
</html>

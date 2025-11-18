<?php
session_start();
if (!isset($_SESSION["id_usuario"])) {
    header("Location: ../login.php");
    exit;
}

require_once "../config/conexion.php";

$mensaje = "";

// Obtener clientes
$clientes = $conexion->query("SELECT id_cliente, nombre FROM Cliente ORDER BY nombre ASC");

// Obtener tipos de sorteo
$tipos = $conexion->query("SELECT id_tipo_sorteo, nombre FROM TipoSorteo");

// Registro de apuesta
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $id_cliente = $_POST["id_cliente"] ?? "";
    $id_sorteo = $_POST["id_sorteo"] ?? "";
    $numero_jugado = $_POST["numero_jugado"] ?? "";
    $monto = $_POST["monto"] ?? "";
    $id_usuario = $_SESSION["id_usuario"];

    if ($id_cliente == "" || $id_sorteo == "" || $numero_jugado === "" || $monto === "") {
        $mensaje = "Todos los campos son obligatorios.";
    } else {
        $sql = "INSERT INTO Apuesta (id_cliente, id_sorteo, id_usuario_registro, numero_jugado, monto, fecha_hora)
                VALUES (?, ?, ?, ?, ?, NOW())";
        $stmt = $conexion->prepare($sql);
        $stmt->bind_param("iiisd", $id_cliente, $id_sorteo, $id_usuario, $numero_jugado, $monto);

        if ($stmt->execute()) {
            $mensaje = "Apuesta registrada correctamente.";
        } else {
            $mensaje = "Error al registrar la apuesta.";
        }
    }
}

// Obtener sorteos del día (para cargar en combo)
$sorteos = $conexion->query("SELECT id_sorteo, fecha_sorteo, numero_sorteo_dia FROM Sorteo ORDER BY fecha_sorteo DESC, numero_sorteo_dia ASC");
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Nueva Apuesta - La Suerte</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f5f5f5; }
        .contenedor {
            width: 480px;
            margin: 40px auto;
            background: #ffffff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        h2 { text-align: center; }
        label { display:block; margin-top: 10px; }
        select, input[type="number"] {
            width: 100%;
            padding: 7px;
            margin-top: 4px;
        }
        .btn {
            margin-top: 15px;
            padding: 9px 15px;
            background: #007bff;
            color: #fff;
            border: none;
            cursor: pointer;
        }
        .btn:hover { background: #0056b3; }
        .mensaje { margin-top: 10px; text-align:center; color: green; }
        .error { color: red; }
        a { text-decoration:none; color:#007bff; }
    </style>
</head>
<body>
<div class="contenedor">
    <h2>Nueva Apuesta</h2>

    <form method="post">
        <label>Cliente:</label>
        <select name="id_cliente">
            <option value="">Seleccione</option>
            <?php while ($c = $clientes->fetch_assoc()): ?>
                <option value="<?php echo $c['id_cliente']; ?>">
                    <?php echo $c['nombre']; ?>
                </option>
            <?php endwhile; ?>
        </select>

        <label>Sorteo del día:</label>
        <select name="id_sorteo">
            <option value="">Seleccione</option>
            <?php while ($s = $sorteos->fetch_assoc()): ?>
                <option value="<?php echo $s['id_sorteo']; ?>">
                    Fecha: <?php echo $s['fecha_sorteo']; ?> — Sorteo #<?php echo $s['numero_sorteo_dia']; ?>
                </option>
            <?php endwhile; ?>
        </select>

        <label>Número jugado (00–99):</label>
        <input type="number" name="numero_jugado" min="0" max="99">

        <label>Monto apostado (Q):</label>
        <input type="number" name="monto" step="0.01" min="0">

        <button type="submit" class="btn">Guardar Apuesta</button>
        <a href="lista_apuestas.php" class="btn" style="background:#6c757d;">Regresar</a>

        <?php if ($mensaje != ""): ?>
            <p class="mensaje"><?php echo $mensaje; ?></p>
        <?php endif; ?>
    </form>
</div>
</body>
</html>

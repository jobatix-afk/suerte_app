<?php
session_start();
if (!isset($_SESSION["id_usuario"])) {
    header("Location: ../login.php");
    exit;
}

require_once "../config/conexion.php";

$mensaje = "";
$detalle = null;
$monto_total = 0;
$puede_cobrar = false;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $accion = $_POST["accion"] ?? "";
    $id_apuesta = intval($_POST["id_apuesta"] ?? 0);

    if ($id_apuesta <= 0) {
        $mensaje = "Ingrese un ID de apuesta válido.";
    } else {
        // Consultar datos de la apuesta y sorteo
        $sql = "
        SELECT 
            A.id_apuesta,
            A.numero_jugado,
            A.monto,
            A.fecha_hora,
            C.nombre AS cliente,
            C.fecha_nacimiento,
            S.fecha_sorteo,
            S.numero_sorteo_dia,
            S.numero_ganador,
            TS.nombre AS tipo_sorteo,
            TS.tasa_pago,
            DATEDIFF(CURDATE(), S.fecha_sorteo) AS dias_transcurridos,
            CP.id_cobro,
            CP.estado_cobro
        FROM Apuesta A
        JOIN Cliente C ON A.id_cliente = C.id_cliente
        JOIN Sorteo S ON A.id_sorteo = S.id_sorteo
        JOIN TipoSorteo TS ON S.id_tipo_sorteo = TS.id_tipo_sorteo
        LEFT JOIN CobroPremio CP ON CP.id_apuesta = A.id_apuesta
        WHERE A.id_apuesta = ?
        ";


        $stmt = $conexion->prepare($sql);
        $stmt->bind_param("i", $id_apuesta);
        $stmt->execute();
        $res = $stmt->get_result();

        if ($res && $res->num_rows == 1) {
            $detalle = $res->fetch_assoc();

            // Calcular si es ganadora
            $es_ganadora = (!is_null($detalle["numero_ganador"]) 
                            && $detalle["numero_jugado"] == $detalle["numero_ganador"]);

            // Verificar si ya se cobró
            $ya_cobrado = (!is_null($detalle["id_cobro"]) 
                           && $detalle["estado_cobro"] === "cobrado");

            // Verificar vencimiento (5 días)
            $vencido = ($detalle["dias_transcurridos"] > 5);

            // Verificar cumpleaños (mismo día y mes)
            $es_cumple = false;
            if (!empty($detalle["fecha_nacimiento"]) && !empty($detalle["fecha_sorteo"])) {
                $fn = substr($detalle["fecha_nacimiento"], 5, 5); // mm-dd
                $fs = substr($detalle["fecha_sorteo"], 5, 5);     // mm-dd
                $es_cumple = ($fn === $fs);
            }

            $premio_base = 0;
            $bono = 0;
            $monto_total = 0;
            $puede_cobrar = false;

            if ($es_ganadora && !$vencido && !$ya_cobrado) {
                $premio_base = $detalle["monto"] * $detalle["tasa_pago"];
                if ($es_cumple) {
                    $bono = $premio_base * 0.10;
                }
                $monto_total = $premio_base + $bono;
                $puede_cobrar = true;
            }

            // Si la acción es COBRAR y se puede cobrar
            if ($accion === "cobrar" && $puede_cobrar) {
                $id_usuario = $_SESSION["id_usuario"];
                $sqlCobro = "
                    INSERT INTO CobroPremio (id_apuesta, id_usuario_cobro, fecha_cobro, monto_pagado, estado_cobro)
                    VALUES (?, ?, NOW(), ?, 'cobrado')
                ";
                $stmt2 = $conexion->prepare($sqlCobro);
                $stmt2->bind_param("iid", $id_apuesta, $id_usuario, $monto_total);

                if ($stmt2->execute()) {
                    $mensaje = "Premio cobrado y registrado correctamente.";
                    $puede_cobrar = false; // ya se cobró
                    $detalle["id_cobro"] = $stmt2->insert_id;
                    $detalle["estado_cobro"] = "cobrado";
                } else {
                    $mensaje = "Error al registrar el cobro del premio.";
                }
            } else {
                if ($accion === "cobrar" && !$puede_cobrar && $mensaje == "") {
                    $mensaje = "La apuesta no cumple las condiciones para el cobro.";
                }
            }

            // Guardar banderas adicionales en el arreglo para mostrar en la vista
            $detalle["es_ganadora"] = $es_ganadora;
            $detalle["vencido"] = $vencido;
            $detalle["es_cumple"] = $es_cumple;
            $detalle["premio_base"] = $premio_base;
            $detalle["bono"] = $bono;
            $detalle["monto_total"] = $monto_total;
            $detalle["ya_cobrado"] = $ya_cobrado;

        } else {
            $mensaje = "No se encontró la apuesta con ese ID.";
            $detalle = null;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Cobro de Premios - La Suerte</title>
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
        h2 { text-align:center; }
        label { display:block; margin-top:10px; }
        input[type="number"] {
            padding:7px;
            width:200px;
        }
        .btn {
            padding:7px 15px;
            background:#007bff;
            color:#fff;
            border:none;
            cursor:pointer;
            margin-top:10px;
        }
        .btn:hover { background:#0056b3; }
        .mensaje { margin-top:10px; text-align:center; color:green; }
        .alerta { color:red; text-align:center; margin-top:10px; }
        table {
            width:100%;
            border-collapse:collapse;
            margin-top:15px;
        }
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
    <h2>Cobro de Premios</h2>

    <form method="post" style="text-align:center;">
        <label>ID de Apuesta:</label>
        <input type="number" name="id_apuesta" min="1" required>
        <br>
        <button type="submit" name="accion" value="buscar" class="btn">Buscar</button>
    </form>

    <?php if ($mensaje != ""): ?>
        <div class="mensaje"><?php echo $mensaje; ?></div>
    <?php endif; ?>

    <?php if ($detalle): ?>
        <h3>Detalle de la Apuesta</h3>
        <table>
            <tr><th>ID Apuesta</th><td><?php echo $detalle["id_apuesta"]; ?></td></tr>
            <tr><th>Cliente</th><td><?php echo $detalle["cliente"]; ?></td></tr>
            <tr><th>Fecha nacimiento cliente</th><td><?php echo $detalle["fecha_nacimiento"]; ?></td></tr>
            <tr><th>Tipo de sorteo</th><td><?php echo $detalle["tipo_sorteo"]; ?></td></tr>
            <tr><th>Fecha del sorteo</th><td><?php echo $detalle["fecha_sorteo"]; ?></td></tr>
            <tr><th>Número del sorteo</th><td><?php echo $detalle["numero_sorteo_dia"]; ?></td></tr>
            <tr><th>Número jugado</th><td><?php echo $detalle["numero_jugado"]; ?></td></tr>
            <tr><th>Número ganador</th><td><?php echo is_null($detalle["numero_ganador"]) ? "-" : $detalle["numero_ganador"]; ?></td></tr>
            <tr><th>Monto apostado</th><td>Q<?php echo number_format($detalle["monto"], 2); ?></td></tr>
            <tr><th>Tasa de pago</th><td><?php echo $detalle["tasa_pago"]; ?></td></tr>
            <tr><th>Días transcurridos</th><td><?php echo $detalle["dias_transcurridos"]; ?></td></tr>
            <tr><th>¿Es ganadora?</th><td><?php echo $detalle["es_ganadora"] ? "Sí" : "No"; ?></td></tr>
            <tr><th>¿Premio vencido?</th><td><?php echo $detalle["vencido"] ? "Sí" : "No"; ?></td></tr>
            <tr><th>¿Cumpleaños del cliente?</th><td><?php echo $detalle["es_cumple"] ? "Sí" : "No"; ?></td></tr>
            <tr><th>Premio base</th><td>Q<?php echo number_format($detalle["premio_base"], 2); ?></td></tr>
            <tr><th>Bono 10% cumpleaños</th><td>Q<?php echo number_format($detalle["bono"], 2); ?></td></tr>
            <tr><th>Monto total a pagar</th><td>Q<?php echo number_format($detalle["monto_total"], 2); ?></td></tr>
            <tr><th>Estado de cobro</th><td><?php echo $detalle["ya_cobrado"] ? "Cobrado" : "No cobrado"; ?></td></tr>
        </table>

        <?php if ($detalle["es_ganadora"] && !$detalle["vencido"] && !$detalle["ya_cobrado"] && $detalle["monto_total"] > 0): ?>
            <form method="post" style="margin-top:15px; text-align:center;">
                <input type="hidden" name="id_apuesta" value="<?php echo $detalle["id_apuesta"]; ?>">
                <button type="submit" name="accion" value="cobrar" class="btn">
                    Confirmar pago de Q<?php echo number_format($detalle["monto_total"], 2); ?>
                </button>
            </form>
        <?php else: ?>
            <div class="alerta">
                No se puede realizar el cobro. Verifique si la apuesta no es ganadora, está vencida o ya fue cobrada.
            </div>
        <?php endif; ?>
    <?php endif; ?>

    <a href="../menu.php" class="volver">Volver al menú</a>
</div>
</body>
</html>

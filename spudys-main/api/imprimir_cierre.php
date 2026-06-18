<?php
require_once '../includes/config.php';
$id = $_GET['id'];
//Dato del cierre de caja
$stmt = $pdo->prepare("
    SELECT *
    FROM cierres_caja
    WHERE ID_cierre = ?
");


$stmt->execute([$id]);

$cierre = $stmt->fetch(PDO::FETCH_ASSOC);

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../assets/css/estilo_cierre_de_caja.css">
    <title>Cierre de Caja N° <?= $cierre['ID_cierre'] ?></title>
</head>
<body>
    
    <div class="Noimprimir">
        <button onclick="window.print()" style="margin-bottom: 20px; text-align: center;">Imprimir Factura</button>
        </div>

    <div class="cierre-box">

        <div class="header-reporte">
            <h1>SPUDY'S</h1>
            <h2>ARQUEO / CIERRE DE CAJA</h2>
        </div>

        <div class="meta-info">
            <p><strong>N° Cierre:</strong> #<?= htmlspecialchars($cierre['ID_cierre']) ?></p>
            <p><strong>Fecha/Hora:</strong> <?= htmlspecialchars($cierre['Hora_cierre']) ?></p>

        <table class="tabla-desglose">
            <thead>
                </thead>
            <tbody>
                <tr>
                    <td>📦 Cant. Pedidos:</td>
                    <td class="monto"><?= htmlspecialchars($cierre['Cantidad_pedidos']) ?> u.</td>
                </tr>
                <tr>
                    <td>💵 Efectivo:</td>
                    <td class="monto">Bs <?= number_format($cierre['Efectivo'] ?? 0, 2) ?></td>
                </tr>
                <tr>
                    <td>💳 Tarjeta:</td>
                    <td class="monto">Bs <?= number_format($cierre['Tarjeta'] ?? 0, 2) ?></td>
                </tr>
                <tr>
                    <td>📱 Transferencia QR:</td>
                    <td class="monto">Bs <?= number_format($cierre['QR'] ?? 0, 2) ?></td>
                </tr>
                
                <tr class="total-row">
                    <td>TOTAL VENTAS:</td>
                    <td class="monto">Bs <?= number_format($cierre['Total_ventas'] ?? 0, 2) ?></td>
                </tr>
            </tbody>
        </table>

        <div class="firma-area">
            <br><br>
            <p>-----------------------------------</p>
            <p>Firma del Cajero / Auditor</p>
        </div>
    </div>

</body>
</html>
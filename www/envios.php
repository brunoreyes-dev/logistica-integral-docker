<?php
ini_set('display_errors', '0');
ini_set('log_errors', '1');

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

$dbHost = getenv('DB_HOST') ?: 'mysql';
$dbName = getenv('DB_NAME') ?: 'logistica_db';
$dbUser = getenv('DB_USER') ?: 'developer';
$dbPass = getenv('DB_PASSWORD') ?: '';

try {
    @$conexion = new mysqli($dbHost, $dbUser, $dbPass, $dbName);
    $conexion->set_charset('utf8mb4');

    $resultado = $conexion->query(
        "SELECT id, codigo, cliente, origen, destino, peso, costo, estado, fecha_envio
         FROM envios ORDER BY id ASC"
    );

    $envios = $resultado->fetch_all(MYSQLI_ASSOC);

    $total = count($envios);
    $entregados = 0;
    $transito = 0;
    $pendientes = 0;

    foreach ($envios as $envio) {
        if ($envio['estado'] === 'Entregado') $entregados++;
        elseif ($envio['estado'] === 'En tránsito') $transito++;
        elseif ($envio['estado'] === 'Pendiente') $pendientes++;
    }

} catch (Throwable $e) {
    error_log('[Logistica Integral Peru] Error al consultar envios: ' . $e->getMessage());
    http_response_code(500);
    exit('No fue posible cargar la información de envíos. Inténtelo nuevamente más tarde.');
}

function h($valor) {
    return htmlspecialchars((string)$valor, ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Control de envíos | Logística Integral Perú</title>
<style>
*{box-sizing:border-box}
body{margin:0;background:#f1f5f9;color:#172033;font-family:Arial,sans-serif}
header{background:#10243e;color:white;padding:25px 5%}
header h1{margin:0;font-size:25px}
header p{color:#cbd5e1;margin-bottom:0}
main{max-width:1250px;margin:35px auto;padding:0 20px}
a{color:#1763a6;text-decoration:none}
.cards{display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:16px;margin:22px 0}
.card,.tablebox{background:white;padding:22px;border-radius:10px;box-shadow:0 3px 14px #0f172a0d}
.card span{color:#64748b;font-size:14px}
.card strong{display:block;font-size:30px;margin-top:10px}
.tablebox{overflow-x:auto}
table{width:100%;border-collapse:collapse;min-width:900px}
th,td{text-align:left;padding:13px;border-bottom:1px solid #e2e8f0;font-size:13px}
th{background:#f8fafc;color:#475569}
.status{font-weight:bold}
footer{text-align:center;padding:30px;color:#64748b}
</style>
</head>
<body>
<header>
<h1>LOGÍSTICA INTEGRAL PERÚ</h1>
<p>Panel de control | Seguimiento de envíos</p>
</header>
<main>
<p><a href="index.html">← Volver al inicio</a></p>
<h2>Resumen de operaciones</h2>
<div class="cards">
<div class="card"><span>Total de envíos</span><strong><?= $total ?></strong></div>
<div class="card"><span>Entregados</span><strong><?= $entregados ?></strong></div>
<div class="card"><span>En tránsito</span><strong><?= $transito ?></strong></div>
<div class="card"><span>Pendientes</span><strong><?= $pendientes ?></strong></div>
</div>
<section class="tablebox">
<h2>Registro de envíos</h2>
<table>
<thead>
<tr>
<th>ID</th><th>Código</th><th>Cliente</th><th>Origen</th>
<th>Destino</th><th>Peso (kg)</th><th>Costo (S/)</th>
<th>Estado</th><th>Fecha</th>
</tr>
</thead>
<tbody>
<?php foreach ($envios as $envio): ?>
<tr>
<td><?= h($envio['id']) ?></td>
<td><?= h($envio['codigo']) ?></td>
<td><?= h($envio['cliente']) ?></td>
<td><?= h($envio['origen']) ?></td>
<td><?= h($envio['destino']) ?></td>
<td><?= h($envio['peso']) ?></td>
<td><?= h($envio['costo']) ?></td>
<td class="status"><?= h($envio['estado']) ?></td>
<td><?= h($envio['fecha_envio']) ?></td>
</tr>
<?php endforeach; ?>
</tbody>
</table>
</section>
</main>
<footer>Logística Integral Perú | PHP 8.4 · MySQL 8.4 · Docker</footer>
</body>
</html>
<?php $conexion->close(); ?>


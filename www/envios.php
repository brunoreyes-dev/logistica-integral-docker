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
        if ($envio['estado'] === 'Entregado') {
            $entregados++;
        } elseif ($envio['estado'] === 'En tránsito') {
            $transito++;
        } elseif ($envio['estado'] === 'Pendiente') {
            $pendientes++;
        }
    }
} catch (Throwable $e) {
    error_log('[Logistica Integral Peru] Error al consultar envios: ' . $e->getMessage());
    http_response_code(500);
    exit('No fue posible cargar la información de envíos. Inténtelo nuevamente más tarde.');
}

function h($valor) {
    return htmlspecialchars((string) $valor, ENT_QUOTES, 'UTF-8');
}

function claseEstado($estado) {
    if ($estado === 'Entregado') return 'delivered';
    if ($estado === 'En tránsito') return 'transit';
    if ($estado === 'Pendiente') return 'pending';
    return 'unknown';
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="theme-color" content="#10243e">
<meta name="description" content="Panel de consulta y seguimiento de envíos de Logística Integral Perú.">
<title>Control de envíos | Logística Integral Perú</title>
<style>
:root{--navy:#10243e;--navy-2:#17385b;--blue:#2563eb;--cyan:#16b8a6;--ink:#172033;--muted:#64748b;--line:#e5eaf1;--bg:#f4f7fb;--white:#fff;--shadow:0 12px 32px rgba(15,35,60,.06)}
*{box-sizing:border-box}
body{margin:0;background:var(--bg);color:var(--ink);font-family:Inter,ui-sans-serif,system-ui,-apple-system,"Segoe UI",sans-serif;line-height:1.5}
a{color:inherit;text-decoration:none}
.topbar{background:var(--navy);color:white}
.nav{max-width:1280px;margin:auto;padding:17px 26px;display:flex;align-items:center;justify-content:space-between;gap:20px}
.brand{display:flex;align-items:center;gap:12px;font-weight:800;letter-spacing:.02em}
.brand-mark{width:37px;height:37px;border-radius:12px;background:linear-gradient(135deg,#2d74d9,#16b8a6);display:grid;place-items:center;font-size:18px}
.brand small{display:block;color:#a9bdd2;font-size:10px;font-weight:600;letter-spacing:.17em}
.nav-link{font-size:13px;color:#d4e0eb;border:1px solid #ffffff30;padding:8px 13px;border-radius:9px}
main{max-width:1280px;margin:auto;padding:38px 26px 65px}
.breadcrumb{font-size:12px;color:var(--muted);margin-bottom:22px}
.breadcrumb a{color:#245fba;font-weight:700}
.heading{display:flex;justify-content:space-between;align-items:flex-end;gap:20px;margin-bottom:26px}
.eyebrow{color:#16817f;font-size:11px;font-weight:800;letter-spacing:.15em;text-transform:uppercase}
h1{font-size:clamp(27px,3vw,36px);letter-spacing:-.035em;color:var(--navy);margin:7px 0 5px}
.subtitle{margin:0;color:var(--muted);font-size:14px}
.live-tag{display:inline-flex;align-items:center;gap:8px;background:#e8f8f4;color:#147b67;border:1px solid #c9eee3;padding:8px 12px;border-radius:999px;font-size:11px;font-weight:800;white-space:nowrap}
.live-dot{width:7px;height:7px;border-radius:50%;background:#13a783;box-shadow:0 0 0 4px #13a78320}
.stats{display:grid;grid-template-columns:repeat(4,1fr);gap:15px;margin-bottom:24px}
.stat{background:var(--white);border:1px solid var(--line);border-radius:15px;padding:19px 20px;box-shadow:var(--shadow);position:relative;overflow:hidden}
.stat:after{content:"";position:absolute;right:-18px;top:-23px;width:75px;height:75px;border-radius:50%;background:#eff5ff}
.stat-label{position:relative;z-index:1;color:var(--muted);font-size:12px;font-weight:650}
.stat-value{position:relative;z-index:1;display:block;margin-top:9px;font-size:31px;line-height:1;font-weight:800;letter-spacing:-.04em;color:var(--navy)}
.stat-foot{position:relative;z-index:1;color:#8a98a9;font-size:11px;margin-top:8px}
.stat.total .stat-value{color:#245fba}.stat.delivered .stat-value{color:#168264}.stat.transit .stat-value{color:#b7791f}.stat.pending .stat-value{color:#64748b}
.panel{background:var(--white);border:1px solid var(--line);border-radius:17px;box-shadow:var(--shadow);overflow:hidden}
.panel-head{padding:21px 23px;border-bottom:1px solid var(--line);display:flex;align-items:center;justify-content:space-between;gap:18px}
.panel-title{margin:0;color:var(--navy);font-size:16px;font-weight:800}
.panel-caption{margin:4px 0 0;color:var(--muted);font-size:12px}
.tools{display:flex;gap:10px;align-items:center}
.search{width:min(250px,36vw);border:1px solid #dce4ed;border-radius:9px;padding:10px 12px;font:inherit;font-size:12px;outline:none;background:#fbfcfe}
.search:focus{border-color:#6c9be7;box-shadow:0 0 0 3px #2563eb18}
.select{border:1px solid #dce4ed;border-radius:9px;padding:10px 11px;background:#fff;color:#526176;font:inherit;font-size:12px;outline:none}
.table-wrap{overflow-x:auto}
table{width:100%;border-collapse:collapse;min-width:920px}
thead{background:#f8fafd}
th{padding:13px 15px;text-align:left;color:#718096;font-size:10px;text-transform:uppercase;letter-spacing:.08em;font-weight:800;white-space:nowrap}
td{padding:15px;text-align:left;border-top:1px solid #edf1f5;font-size:12px;color:#405066;white-space:nowrap}
tbody tr{transition:background .15s}
tbody tr:hover{background:#f8fbff}
.code{font-weight:800;color:#245fba;letter-spacing:.02em}
.client{font-weight:700;color:#24364b}
.route{display:flex;align-items:center;gap:7px}
.route-arrow{color:#9aabba;font-size:12px}
.amount{font-variant-numeric:tabular-nums;font-weight:700;color:#26384d}
.status{display:inline-flex;align-items:center;gap:6px;padding:5px 9px;border-radius:999px;font-size:10px;font-weight:800}
.status:before{content:"";width:6px;height:6px;border-radius:50%;background:currentColor}
.delivered{color:#13795b;background:#e8f7f0}
.transit{color:#a56a12;background:#fff5df}
.pending{color:#64748b;background:#eef2f6}
.unknown{color:#6b4fa1;background:#f1ebfb}
.empty{padding:35px;text-align:center;color:var(--muted);font-size:13px}
.panel-foot{padding:13px 22px;border-top:1px solid var(--line);display:flex;justify-content:space-between;gap:15px;color:#8492a3;font-size:11px}
footer{text-align:center;color:#8492a3;font-size:11px;padding:25px}
@media(max-width:850px){.stats{grid-template-columns:repeat(2,1fr)}.heading{align-items:flex-start;flex-direction:column}.panel-head{align-items:flex-start;flex-direction:column}.tools{width:100%}.search{width:100%;flex:1}}
@media(max-width:520px){.nav{padding:14px 18px}main{padding:28px 15px 45px}.stats{gap:10px}.stat{padding:15px}.stat-value{font-size:27px}.tools{flex-direction:column;align-items:stretch}.search{width:100%}.select{width:100%}.panel-foot{flex-direction:column;gap:4px}}
</style>
</head>
<body>
<header class="topbar">
  <nav class="nav" aria-label="Navegación principal">
    <a class="brand" href="index.html">
      <span class="brand-mark" aria-hidden="true">↗</span>
      <span>LOGÍSTICA INTEGRAL<small>PERÚ · OPERACIONES</small></span>
    </a>
    <a class="nav-link" href="index.html">← Volver al inicio</a>
  </nav>
</header>

<main>
  <div class="breadcrumb"><a href="index.html">Inicio</a> / Control de envíos</div>

  <section class="heading">
    <div>
      <span class="eyebrow">Panel de operaciones</span>
      <h1>Seguimiento de envíos</h1>
      <p class="subtitle">Consulta el estado y los detalles de las operaciones registradas.</p>
    </div>
    <span class="live-tag"><span class="live-dot"></span> Datos conectados a MySQL</span>
  </section>

  <section class="stats" aria-label="Resumen de envíos">
    <article class="stat total">
      <span class="stat-label">Total de envíos</span>
      <strong class="stat-value"><?= $total ?></strong>
      <div class="stat-foot">Registros en la base de datos</div>
    </article>
    <article class="stat delivered">
      <span class="stat-label">Entregados</span>
      <strong class="stat-value"><?= $entregados ?></strong>
      <div class="stat-foot">Operaciones completadas</div>
    </article>
    <article class="stat transit">
      <span class="stat-label">En tránsito</span>
      <strong class="stat-value"><?= $transito ?></strong>
      <div class="stat-foot">En proceso de traslado</div>
    </article>
    <article class="stat pending">
      <span class="stat-label">Pendientes</span>
      <strong class="stat-value"><?= $pendientes ?></strong>
      <div class="stat-foot">Por iniciar o procesar</div>
    </article>
  </section>

  <section class="panel" aria-labelledby="table-title">
    <div class="panel-head">
      <div>
        <h2 class="panel-title" id="table-title">Registro de envíos</h2>
        <p class="panel-caption">Detalle de clientes, rutas, costos y estado actual.</p>
      </div>
      <div class="tools">
        <input class="search" id="searchInput" type="search" placeholder="Buscar código, cliente o ciudad..." aria-label="Buscar envíos">
        <select class="select" id="statusFilter" aria-label="Filtrar por estado">
          <option value="">Todos los estados</option>
          <option value="Entregado">Entregado</option>
          <option value="En tránsito">En tránsito</option>
          <option value="Pendiente">Pendiente</option>
        </select>
      </div>
    </div>

    <div class="table-wrap">
      <table>
        <thead>
          <tr>
            <th>Código</th>
            <th>Cliente</th>
            <th>Ruta</th>
            <th>Peso</th>
            <th>Costo</th>
            <th>Estado</th>
            <th>Fecha de envío</th>
          </tr>
        </thead>
        <tbody id="shipmentsBody">
          <?php foreach ($envios as $envio): ?>
          <tr data-status="<?= h($envio['estado']) ?>">
            <td class="code"><?= h($envio['codigo']) ?></td>
            <td class="client"><?= h($envio['cliente']) ?></td>
            <td><span class="route"><?= h($envio['origen']) ?><span class="route-arrow" aria-hidden="true">→</span><?= h($envio['destino']) ?></span></td>
            <td><?= h($envio['peso']) ?> kg</td>
            <td class="amount">S/ <?= h(number_format((float) $envio['costo'], 2)) ?></td>
            <td><span class="status <?= h(claseEstado($envio['estado'])) ?>"><?= h($envio['estado']) ?></span></td>
            <td><?= h($envio['fecha_envio']) ?></td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
      <div class="empty" id="emptyState" hidden>No se encontraron envíos con esos criterios.</div>
    </div>
    <div class="panel-foot">
      <span id="resultCount">Mostrando <?= $total ?> registros</span>
      <span>Fuente: base de datos logistica_db</span>
    </div>
  </section>
</main>

<footer>© 2026 Logística Integral Perú · Apache · PHP 8.4 · MySQL 8.4 · Docker</footer>

<script>
(() => {
  const search = document.getElementById('searchInput');
  const filter = document.getElementById('statusFilter');
  const rows = Array.from(document.querySelectorAll('#shipmentsBody tr'));
  const empty = document.getElementById('emptyState');
  const count = document.getElementById('resultCount');

  function applyFilters() {
    const term = search.value.trim().toLocaleLowerCase('es');
    const status = filter.value;
    let visible = 0;

    rows.forEach((row) => {
      const matchesText = row.textContent.toLocaleLowerCase('es').includes(term);
      const matchesStatus = !status || row.dataset.status === status;
      const show = matchesText && matchesStatus;
      row.hidden = !show;
      if (show) visible++;
    });

    empty.hidden = visible !== 0;
    count.textContent = 'Mostrando ' + visible + ' de ' + rows.length + ' registros';
  }

  search.addEventListener('input', applyFilters);
  filter.addEventListener('change', applyFilters);
})();
</script>
</body>
</html>
<?php $conexion->close(); ?>

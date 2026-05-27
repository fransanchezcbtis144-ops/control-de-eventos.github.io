<?php

session_start();

if(!isset($_SESSION['id_usuario'])){   // ✅ CORREGIDO: era $_SESSION['usuario']
    header("Location: ../login.html");
    exit();
}

require '../conexion.php';

// USUARIO ACTUAL
$id_usuario = intval($_SESSION['id_usuario']);

// SOLO EVENTOS DEL USUARIO
$sql = "SELECT eventos.*, usuarios.nombre
        FROM eventos
        INNER JOIN usuarios
        ON eventos.id_usuario = usuarios.id_usuario
        WHERE usuarios.id_usuario = '$id_usuario'";

$resultado = mysqli_query($conexion, $sql);

?>

<!DOCTYPE html>
<html lang="es">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Mis Reportes</title>

<link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">

<style>

:root{
    --bg:#0b0f1a;
    --card:#161d2e;
    --border:#1e2d47;

    --cyan:#00b4d8;
    --cyan2:#0077b6;

    --verde:#22c55e;
    --vino:#7f1d1d;
    --amarillo:#f59e0b;

    --text:#e2e8f0;
    --muted:#64748b;
}

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
}

body{
    font-family:'DM Sans',sans-serif;
    background:var(--bg);
    color:var(--text);
    min-height:100vh;
}

.wrapper{
    max-width:1300px;
    margin:auto;
    padding:40px 25px 60px;
}

.header{
    display:flex;
    justify-content:space-between;
    align-items:flex-end;
    flex-wrap:wrap;
    gap:20px;
    margin-bottom:35px;
}

.eyebrow{
    color:var(--cyan);
    text-transform:uppercase;
    letter-spacing:.15em;
    font-size:11px;
    font-weight:700;
    margin-bottom:10px;
}

.title{
    font-family:'Bebas Neue',sans-serif;
    font-size:4rem;
    color:white;
    letter-spacing:.05em;
}

.title span{
    color:var(--cyan);
}

.subtitle{
    color:var(--muted);
    margin-top:5px;
}

.counter{
    background:var(--card);
    border:1px solid var(--border);
    padding:10px 18px;
    border-radius:99px;
    color:var(--muted);
}

.counter strong{
    color:var(--cyan);
    font-size:20px;
}

.actions{
    display:flex;
    flex-wrap:wrap;
    gap:12px;
    margin-bottom:30px;
}

.btn{
    text-decoration:none;
    color:white;
    padding:12px 20px;
    border-radius:10px;
    font-weight:600;
    font-size:14px;
    transition:.2s;
    display:inline-flex;
    align-items:center;
    gap:8px;
    border:none;
    cursor:pointer;
}

.btn:hover{
    transform:translateY(-2px);
    opacity:.92;
}

.btn-panel{
    background:linear-gradient(135deg,#334155,#1e293b);
}

.btn-print{
    background:#1f2937;
}

.btn-excel{
    background:linear-gradient(135deg,#22c55e,#15803d);
}

.btn-pdf{
    background:linear-gradient(135deg,#7f1d1d,#991b1b);
}

.btn-correo{
    background:linear-gradient(135deg,#f59e0b,#d97706);
    color:black;
}

.btn-reporte{
    background:linear-gradient(135deg,var(--cyan),var(--cyan2));
    padding:8px 15px;
    font-size:12px;
}

.card{
    background:var(--card);
    border:1px solid var(--border);
    border-radius:18px;
    overflow:hidden;
}

.card-header{
    padding:20px 25px;
    border-bottom:1px solid var(--border);
    display:flex;
    justify-content:space-between;
    align-items:center;
}

.badge{
    background:rgba(0,180,216,.1);
    border:1px solid rgba(0,180,216,.3);
    color:var(--cyan);
    padding:5px 12px;
    border-radius:99px;
    font-size:12px;
}

table{
    width:100%;
    border-collapse:collapse;
}

thead{
    background:rgba(255,255,255,.03);
}

th{
    padding:15px 20px;
    text-align:left;
    color:var(--muted);
    text-transform:uppercase;
    font-size:11px;
    letter-spacing:.12em;
}

td{
    padding:18px 20px;
    border-bottom:1px solid rgba(30,45,71,.6);
}

tbody tr:hover{
    background:rgba(0,180,216,.04);
}

.avatar{
    width:36px;
    height:36px;
    border-radius:50%;
    background:linear-gradient(135deg,var(--cyan),#48cae4);
    display:flex;
    justify-content:center;
    align-items:center;
    color:white;
    font-weight:700;
}

.user{
    display:flex;
    align-items:center;
    gap:12px;
}

.event{
    font-weight:600;
    color:white;
}

.date{
    background:rgba(34,197,94,.1);
    border:1px solid rgba(34,197,94,.2);
    color:var(--verde);
    padding:5px 10px;
    border-radius:8px;
    font-size:13px;
}

.descripcion{
    max-width:250px;
    color:#cbd5e1;
    line-height:1.4;
    font-size:13px;
}

.footer{
    margin-top:30px;
    text-align:center;
    color:var(--muted);
    font-size:12px;
}

@media(max-width:900px){
    table{ min-width:1000px; }
    .card{ overflow:auto; }
}

@media print{
    .actions{ display:none; }
    body{ background:white; color:black; }
}

</style>

</head>

<body>

<div class="wrapper">

<div class="header">

<div>
<div class="eyebrow">Sistema de Gestion de Eventos</div>
<h1 class="title">Mis <span>Reportes</span></h1>
<p class="subtitle">Aquí puedes visualizar únicamente tus eventos registrados</p>
</div>

<div class="counter">
<strong id="total">0</strong> eventos
</div>

</div>

<!-- BOTONES -->
<div class="actions">

<a class="btn btn-panel" href="../panel.php">⬅ Volver al panel</a>

<button class="btn btn-print" onclick="window.print()">🖨 Imprimir</button>

<a class="btn btn-excel" href="exportar_excel_usuario.php">📗 Excel</a>

<a class="btn btn-pdf" href="exportar_pdf_usuario.php">📕 PDF</a>

<a class="btn btn-correo" href="enviar_correo_usuario.php">✉ Correo</a>

</div>

<!-- TABLA -->
<div class="card">

<div class="card-header">
<h2>Mis Eventos</h2>
<span class="badge">Registros personales</span>
</div>

<table>

<thead>
<tr>
<th>Alumno</th>
<th>Evento</th>
<th>Fecha</th>
<th>Lugar</th>
<th>Descripción</th>
<th>Acción</th>
</tr>
</thead>

<tbody>

<?php

$count = 0;

while($fila = mysqli_fetch_assoc($resultado)):

$count++;
$inicial = strtoupper(substr($fila['nombre'],0,1));

?>

<tr>

<td>
<div class="user">
<div class="avatar"><?php echo $inicial; ?></div>
<span><?php echo htmlspecialchars($fila['nombre']); ?></span>
</div>
</td>

<td><span class="event"><?php echo htmlspecialchars($fila['nombre_evento']); ?></span></td>

<td><span class="date"><?php echo htmlspecialchars($fila['fecha']); ?></span></td>

<td><?php echo htmlspecialchars($fila['lugar']); ?></td>

<td class="descripcion"><?php echo htmlspecialchars($fila['descripcion']); ?></td>

<td>
<a class="btn btn-reporte"
href="../usuario/imprimir_evento_individual.php?id=<?php echo $fila['id_evento']; ?>">
Ver Reporte
</a>
</td>

</tr>

<?php endwhile; ?>

<?php if($count == 0): ?>
<tr>
<td colspan="6" style="text-align:center;padding:40px;">
No tienes eventos registrados
</td>
</tr>
<?php endif; ?>

</tbody>

</table>

</div>

<div class="footer">
Sistema de Gestión de Eventos · <?php echo date('d/m/Y'); ?>
</div>

</div>

<script>
document.getElementById('total').textContent = <?php echo $count; ?>;
</script>

</body>
</html>
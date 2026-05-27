<?php
if(session_status() === PHP_SESSION_NONE){
    session_start();
}
// 🔐 Proteger acceso sin login
if(!isset($_SESSION['id_usuario'])){
    header("Location: ../login.html");
    exit();
}

require '../conexion.php';

// ✅ intval para evitar SQL injection en el ID
$id = intval($_GET['id']);

$sql = "SELECT eventos.*, usuarios.nombre 
        FROM eventos
        INNER JOIN usuarios 
        ON eventos.id_usuario = usuarios.id_usuario
        WHERE eventos.id_evento = '$id'";

$resultado = mysqli_query($conexion, $sql);
$fila = mysqli_fetch_assoc($resultado);

if(!$fila){
    die("Evento no encontrado");
}

$inicial = strtoupper(substr($fila['nombre'], 0, 1));
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <title>Reporte Individual – <?php echo htmlspecialchars($fila['nombre_evento']); ?></title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">

    <style>
        :root {
            --bg:      #0b0f1a;
            --surface: #111827;
            --card:    #161d2e;
            --border:  #1e2d47;
            --accent:  #3b82f6;
            --accent2: #06b6d4;
            --gold:    #f59e0b;
            --text:    #e2e8f0;
            --muted:   #64748b;
            --radius:  14px;
        }

        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'DM Sans', sans-serif;
            background: var(--bg);
            color: var(--text);
            min-height: 100vh;
            padding: 48px 20px 72px;
            overflow-x: hidden;
        }

        body::before {
            content: '';
            position: fixed;
            inset: 0;
            background-image:
                linear-gradient(rgba(59,130,246,.04) 1px, transparent 1px),
                linear-gradient(90deg, rgba(59,130,246,.04) 1px, transparent 1px);
            background-size: 48px 48px;
            pointer-events: none;
            z-index: 0;
        }

        body::after {
            content: '';
            position: fixed;
            inset: 0;
            background:
                radial-gradient(ellipse 70% 50% at 50% 0%, rgba(59,130,246,.13) 0%, transparent 60%),
                radial-gradient(ellipse 50% 40% at 80% 100%, rgba(6,182,212,.09) 0%, transparent 55%);
            pointer-events: none;
            z-index: 0;
        }

        .wrapper {
            position: relative;
            z-index: 1;
            max-width: 720px;
            margin: 0 auto;
        }

        .back-link {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: 13px;
            color: var(--muted);
            text-decoration: none;
            margin-bottom: 32px;
            transition: color .15s;
        }

        .back-link:hover { color: var(--accent); }

        .ticket {
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 20px 60px rgba(0,0,0,.5);
        }

        .ticket-banner {
            position: relative;
            background: linear-gradient(135deg, #0f172a 0%, #1e3a5f 50%, #0f2744 100%);
            padding: 40px 40px 48px;
            overflow: hidden;
        }

        .ticket-banner::before {
            content: '';
            position: absolute;
            top: -60px; right: -60px;
            width: 260px; height: 260px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(59,130,246,.2) 0%, transparent 70%);
        }

        .ticket-banner::after {
            content: '';
            position: absolute;
            bottom: -40px; left: 30%;
            width: 180px; height: 180px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(6,182,212,.12) 0%, transparent 70%);
        }

        .banner-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 28px;
            position: relative;
            z-index: 1;
        }

        .system-label {
            font-size: 11px;
            font-weight: 600;
            letter-spacing: .18em;
            text-transform: uppercase;
            color: rgba(255,255,255,.45);
        }

        .event-id-badge {
            background: rgba(255,255,255,.08);
            border: 1px solid rgba(255,255,255,.12);
            border-radius: 99px;
            padding: 5px 14px;
            font-size: 12px;
            color: rgba(255,255,255,.5);
            font-weight: 500;
        }

        .banner-body { position: relative; z-index: 1; }

        .event-title {
            font-family: 'Bebas Neue', sans-serif;
            font-size: clamp(2rem, 6vw, 3.2rem);
            line-height: 1.05;
            letter-spacing: .04em;
            color: #fff;
            margin-bottom: 16px;
        }

        .event-meta-row { display: flex; gap: 20px; flex-wrap: wrap; }

        .meta-chip {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            font-size: 13px;
            font-weight: 500;
        }

        .meta-chip svg    { flex-shrink: 0; }
        .meta-chip.date  { color: var(--accent2); }
        .meta-chip.place { color: rgba(255,255,255,.55); }

        .ticket-perforation {
            display: flex;
            align-items: center;
        }

        .perf-circle {
            width: 28px; height: 28px;
            border-radius: 50%;
            background: var(--bg);
            flex-shrink: 0;
            border: 1px solid var(--border);
        }

        .perf-line {
            flex: 1;
            border-top: 2px dashed var(--border);
        }

        .ticket-body { padding: 36px 40px; }

        .section-label {
            font-size: 10px;
            font-weight: 700;
            letter-spacing: .16em;
            text-transform: uppercase;
            color: var(--muted);
            margin-bottom: 14px;
        }

        .student-row {
            display: flex;
            align-items: center;
            gap: 16px;
            margin-bottom: 36px;
        }

        .avatar-lg {
            width: 54px; height: 54px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--accent), var(--accent2));
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
            font-weight: 700;
            color: #fff;
            flex-shrink: 0;
            text-transform: uppercase;
            box-shadow: 0 4px 16px rgba(59,130,246,.35);
        }

        .student-name {
            font-size: 18px;
            font-weight: 600;
            color: #fff;
            margin-bottom: 2px;
        }

        .student-sub { font-size: 13px; color: var(--muted); }

        .details-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
            margin-bottom: 28px;
        }

        .detail-block {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            padding: 16px 18px;
        }

        .detail-block.full { grid-column: 1 / -1; }

        .detail-key {
            font-size: 10px;
            font-weight: 700;
            letter-spacing: .14em;
            text-transform: uppercase;
            color: var(--muted);
            margin-bottom: 6px;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .detail-key svg { color: var(--accent); }

        .detail-val {
            font-size: 15px;
            font-weight: 500;
            color: var(--text);
            line-height: 1.5;
        }

        .ticket-footer {
            border-top: 1px solid var(--border);
            padding: 20px 40px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
        }

        .report-date {
            font-size: 12px;
            color: var(--muted);
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .report-date svg { color: var(--accent2); }

        .btn-print {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 22px;
            background: linear-gradient(135deg, var(--accent), #2563eb);
            color: #fff;
            border: none;
            border-radius: var(--radius);
            font-family: 'DM Sans', sans-serif;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            box-shadow: 0 4px 18px rgba(59,130,246,.35);
            transition: transform .15s, box-shadow .15s;
        }

        .btn-print:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 24px rgba(59,130,246,.4);
        }

        @media print {
            body { background: #fff; padding: 20px; }
            body::before, body::after { display: none; }
            .back-link, .btn-print { display: none !important; }
            .ticket { border: 1px solid #e5e7eb; box-shadow: none; border-radius: 12px; }
            .ticket-banner {
                background: #1e3a5f !important;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
            .detail-block  { background: #f9fafb; border-color: #e5e7eb; }
            .ticket-footer { border-color: #e5e7eb; }
            .detail-val    { color: #111; }
            .student-name  { color: #111; }
        }

        @media (max-width: 600px) {
            .ticket-banner { padding: 28px 24px 36px; }
            .ticket-body   { padding: 28px 24px; }
            .ticket-footer { padding: 18px 24px; }
            .details-grid  { grid-template-columns: 1fr; }
            .detail-block.full { grid-column: 1; }
        }
    </style>
</head>

<body>

<div class="wrapper">

    <a href="javascript:history.back()" class="back-link">
        <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <polyline points="15 18 9 12 15 6"/>
        </svg>
        Volver al módulo
    </a>

    <div class="ticket">

        <!-- Banner -->
        <div class="ticket-banner">
            <div class="banner-top">
                <span class="system-label">Sistema de Gestión de Eventos</span>
                <span class="event-id-badge"># <?php echo str_pad($fila['id_evento'], 4, '0', STR_PAD_LEFT); ?></span>
            </div>
            <div class="banner-body">
                <div class="event-title"><?php echo htmlspecialchars($fila['nombre_evento']); ?></div>
                <div class="event-meta-row">
                    <span class="meta-chip date">
                        <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/>
                        </svg>
                        <?php echo htmlspecialchars($fila['fecha']); ?>
                    </span>
                    <span class="meta-chip place">
                        <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/>
                            <circle cx="12" cy="10" r="3"/>
                        </svg>
                        <?php echo htmlspecialchars($fila['lugar']); ?>
                    </span>
                </div>
            </div>
        </div>

        <!-- Perforación -->
        <div class="ticket-perforation">
            <div class="perf-circle" style="margin-left:-14px;"></div>
            <div class="perf-line"></div>
            <div class="perf-circle" style="margin-right:-14px;"></div>
        </div>

        <!-- Cuerpo -->
        <div class="ticket-body">

            <p class="section-label">Alumno registrado</p>
            <div class="student-row">
                <div class="avatar-lg"><?php echo $inicial; ?></div>
                <div class="student-info">
                    <div class="student-name"><?php echo htmlspecialchars($fila['nombre']); ?></div>
                    <div class="student-sub">Participante del evento</div>
                </div>
            </div>

            <p class="section-label">Detalles del evento</p>
            <div class="details-grid">

                <div class="detail-block">
                    <div class="detail-key">
                        <svg width="12" height="12" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/>
                        </svg>
                        Fecha
                    </div>
                    <div class="detail-val"><?php echo htmlspecialchars($fila['fecha']); ?></div>
                </div>

                <div class="detail-block">
                    <div class="detail-key">
                        <svg width="12" height="12" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/>
                            <circle cx="12" cy="10" r="3"/>
                        </svg>
                        Lugar
                    </div>
                    <div class="detail-val"><?php echo htmlspecialchars($fila['lugar']); ?></div>
                </div>

                <div class="detail-block full">
                    <div class="detail-key">
                        <svg width="12" height="12" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/>
                        </svg>
                        Descripción
                    </div>
                    <div class="detail-val"><?php echo htmlspecialchars($fila['descripcion']); ?></div>
                </div>

            </div>
        </div>

        <!-- Footer -->
        <div class="ticket-footer">
            <span class="report-date">
                <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/>
                </svg>
                Reporte generado el <?php echo date('d/m/Y \a \l\a\s H:i'); ?>
            </span>
            <button class="btn-print" onclick="window.print()">
                <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path d="M6 9V2h12v7M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/>
                    <rect x="6" y="14" width="12" height="8"/>
                </svg>
                Imprimir
            </button>
        </div>

    </div>

</div>

</body>
</html>
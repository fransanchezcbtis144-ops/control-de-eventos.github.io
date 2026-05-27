<?php
if(session_status() === PHP_SESSION_NONE){
    session_start();
}
// 🔐 Bloquear acceso sin login
if(!isset($_SESSION['id_usuario'])){
    header("Location: login.html");
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Crear Evento</title>
<style>
:root {
    --primary: #0f4c75;
    --primary-light: #3282b8;
    --primary-dark: #0a2e4a;
    --accent: #fb6376;
    --accent-light: #ff8fab;
    --danger: #d63031;
    --text-dark: #1a1a2e;
    --text-light: #6c757d;
    --bg-light: #f8f9fa;
    --border-color: #e5e7eb;
    --shadow-sm: 0 2px 8px rgba(15, 76, 117, 0.08);
    --shadow-md: 0 4px 16px rgba(15, 76, 117, 0.12);
    --shadow-lg: 0 12px 32px rgba(15, 76, 117, 0.15);
}

* {
    box-sizing: border-box;
}

body {
    font-family: 'Segoe UI', 'Roboto', -apple-system, BlinkMacSystemFont, sans-serif;
    background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
    background-attachment: fixed;
    margin: 0;
    color: var(--text-dark);
    line-height: 1.6;
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
}

.container {
    width: 90%;
    max-width: 500px;
    background: white;
    padding: 40px;
    border-radius: 16px;
    box-shadow: var(--shadow-lg);
    animation: slideUp 0.4s ease-out;
}

@keyframes slideUp {
    from { opacity: 0; transform: translateY(20px); }
    to   { opacity: 1; transform: translateY(0); }
}

h2 {
    text-align: center;
    font-size: 26px;
    font-weight: 600;
    color: var(--primary);
    margin-bottom: 8px;
    margin-top: 0;
    letter-spacing: -0.5px;
}

.usuario {
    text-align: center;
    margin-bottom: 28px;
    padding: 12px;
    background: var(--bg-light);
    border-radius: 8px;
    border-left: 4px solid var(--primary);
    font-size: 14px;
    color: var(--text-light);
}

.usuario strong {
    color: var(--primary);
    display: block;
    margin-top: 4px;
    font-size: 15px;
}

.top {
    text-align: center;
    margin-bottom: 32px;
    display: flex;
    flex-direction: column;
    gap: 10px;
}

form {
    display: flex;
    flex-direction: column;
    gap: 16px;
}

input, label {
    font-family: inherit;
    color: var(--text-dark);
}

label {
    font-weight: 500;
    font-size: 13px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    color: var(--primary);
    margin-bottom: 6px;
    display: block;
}

input {
    width: 100%;
    padding: 12px 14px;
    border: 1.5px solid var(--border-color);
    border-radius: 8px;
    font-size: 14px;
    transition: all 0.3s ease;
    background: var(--bg-light);
}

input:focus {
    outline: none;
    border-color: var(--primary);
    background: white;
    box-shadow: 0 0 0 3px rgba(15, 76, 117, 0.1);
}

input::placeholder { color: #aaa; }
input[type="date"] { background-image: none; }
input[type="date"]:focus { background: white; }

button {
    background: var(--primary);
    color: white;
    padding: 12px 16px;
    border: none;
    border-radius: 8px;
    font-weight: 600;
    font-size: 14px;
    width: 100%;
    cursor: pointer;
    transition: all 0.3s ease;
    box-shadow: 0 2px 8px rgba(15, 76, 117, 0.2);
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

button:hover {
    background: var(--primary-light);
    box-shadow: 0 4px 16px rgba(15, 76, 117, 0.3);
    transform: translateY(-2px);
}

button:active { transform: translateY(0); }

.btn {
    display: block;
    padding: 11px 16px;
    text-decoration: none;
    border-radius: 8px;
    color: white;
    background: var(--primary);
    text-align: center;
    font-weight: 500;
    font-size: 13px;
    transition: all 0.3s ease;
    box-shadow: 0 2px 6px rgba(15, 76, 117, 0.2);
    border: none;
    cursor: pointer;
}

.btn:hover {
    background: var(--primary-light);
    box-shadow: 0 4px 12px rgba(15, 76, 117, 0.3);
    transform: translateY(-1px);
}

.btn:active { transform: translateY(0); }

.btn-danger {
    background: var(--danger);
    box-shadow: 0 2px 6px rgba(214, 48, 49, 0.2);
}

.btn-danger:hover {
    background: #c92a2a;
    box-shadow: 0 4px 12px rgba(214, 48, 49, 0.3);
}

@media (max-width: 600px) {
    .container { width: 95%; padding: 30px 20px; }
    h2 { font-size: 22px; }
    .top { flex-direction: row; gap: 8px; }
    .btn { padding: 10px 12px; font-size: 12px; }
}
</style>
</head>
<body>

<div class="container">

<h2>Crear Evento</h2>

<div class="usuario">
    Usuario: <?php echo htmlspecialchars($_SESSION['nombre']); ?>
</div>

<div class="top">
    <a class="btn" href="panel.php">Panel</a>
    <a class="btn" href="ver_eventos.php">Mis eventos</a>
    <a class="btn btn-danger" href="logout.php">Cerrar sesión</a>
</div>

<form action="guardar_evento.php" method="POST">

    <div>
        <label for="nombre">Nombre del evento</label>
        <input type="text" id="nombre" name="nombre_evento" placeholder="Ej: Conferencia de Tecnología" required>
    </div>

    <div>
        <label for="fecha">Fecha del evento</label>
        <input type="date" id="fecha" name="fecha" required>
    </div>

    <div>
        <label for="lugar">Nombre del lugar</label>
        <input type="text" id="lugar" name="lugar" placeholder="Ej: Auditorio Central" required>
    </div>

    <div>
        <label for="descripcion">Descripción</label>
        <input type="text" id="descripcion" name="descripcion" placeholder="Ej: Evento de tecnología e innovación" required>
    </div>

    <div>
        <label for="ubicacion">Ubicación exacta</label>
        <input type="text" id="ubicacion" name="ubicacion" placeholder="Ej: Av. Reforma 100, CDMX" required>
    </div>

    <button type="submit">Guardar evento</button>

</form>

</div>

</body>
</html>
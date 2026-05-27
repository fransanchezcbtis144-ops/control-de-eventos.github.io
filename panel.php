<?php
session_start();
// ✅ CORREGIDO: era $_SESSION['usuario'], ahora usa $_SESSION['id_usuario']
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
<title>Panel</title>
<style>
:root {
    --primary: #0f4c75;
    --primary-light: #3282b8;
    --primary-dark: #0a2e4a;
    --accent: #fb6376;
    --accent-light: #ff8fab;
    --success: #06a77d;
    --danger: #d63031;
    --text-dark: #1a1a2e;
    --text-light: #6c757d;
    --bg-light: #f8f9fa;
    --border-color: #e5e7eb;
    --shadow-sm: 0 2px 8px rgba(15, 76, 117, 0.08);
    --shadow-md: 0 4px 16px rgba(15, 76, 117, 0.12);
    --shadow-lg: 0 12px 32px rgba(15, 76, 117, 0.15);
    --shadow-xl: 0 20px 48px rgba(15, 76, 117, 0.2);
}

* {
    box-sizing: border-box;
}

body {
    font-family: 'Segoe UI', 'Roboto', -apple-system, BlinkMacSystemFont, sans-serif;
    background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
    background-attachment: fixed;
    margin: 0;
    padding: 20px;
    display: flex;
    align-items: center;
    justify-content: center;
    min-height: 100vh;
    color: var(--text-dark);
}

.container {
    width: 100%;
    max-width: 480px;
    background: white;
    padding: 50px 40px;
    border-radius: 16px;
    text-align: center;
    box-shadow: var(--shadow-xl);
    animation: fadeInScale 0.5s ease-out;
}

@keyframes fadeInScale {
    from {
        opacity: 0;
        transform: scale(0.95);
    }
    to {
        opacity: 1;
        transform: scale(1);
    }
}

h2 {
    color: var(--primary);
    font-size: 26px;
    font-weight: 700;
    margin-bottom: 32px;
    margin-top: 0;
    letter-spacing: -0.5px;
    animation: slideDown 0.6s ease-out 0.1s both;
}

@keyframes slideDown {
    from {
        opacity: 0;
        transform: translateY(-20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

h2 strong {
    color: var(--primary-light);
    display: block;
    font-size: 28px;
    margin-top: 4px;
}

.btn {
    display: block;
    margin: 12px auto;
    padding: 14px 20px;
    width: 85%;
    text-decoration: none;
    border-radius: 10px;
    color: white;
    background: var(--primary);
    font-weight: 600;
    font-size: 15px;
    transition: all 0.3s ease;
    box-shadow: 0 4px 12px rgba(15, 76, 117, 0.2);
    text-transform: uppercase;
    letter-spacing: 0.5px;
    animation: slideDown 0.6s ease-out both;
    border: none;
    cursor: pointer;
}

.btn:nth-of-type(1) { animation-delay: 0.2s; }
.btn:nth-of-type(2) { animation-delay: 0.3s; }
.btn:nth-of-type(3) { animation-delay: 0.4s; }

.btn:hover {
    background: var(--primary-light);
    box-shadow: 0 6px 20px rgba(15, 76, 117, 0.3);
    transform: translateY(-2px);
}

.btn:active {
    transform: translateY(0);
}

.btn-reportes {
    background: linear-gradient(135deg, #00b4d8, #0077b6);
    box-shadow: 0 4px 12px rgba(0, 180, 216, 0.28);
}

.btn-reportes:hover {
    background: linear-gradient(135deg, #48cae4, #0096c7);
    box-shadow: 0 6px 20px rgba(0, 180, 216, 0.4);
}

.btn-danger {
    background: var(--danger);
    box-shadow: 0 4px 12px rgba(214, 48, 49, 0.2);
}

.btn-danger:hover {
    background: #c92a2a;
    box-shadow: 0 6px 20px rgba(214, 48, 49, 0.3);
}

@media (max-width: 480px) {
    .container {
        padding: 40px 25px;
        border-radius: 16px;
    }

    h2 { font-size: 22px; }
    h2 strong { font-size: 24px; }

    .btn {
        padding: 12px 16px;
        font-size: 14px;
        width: 90%;
    }
}
</style>
</head>
<body>

<div class="container">

<h2>Bienvenido
<strong><?php echo htmlspecialchars($_SESSION['nombre']); ?></strong>
</h2>

<a class="btn" href="evento.php">Crear evento</a>

<a class="btn" href="ver_eventos.php">Ver mis eventos</a>

<a class="btn btn-reportes" href="usuario/mis_reportes.php">Mis reportes</a>

<a class="btn btn-danger" href="logout.php">Cerrar sesión</a>

</div>

</body>
</html>
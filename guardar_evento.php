<?php
session_start();
include("conexion.php");

// 🔐 Verificar sesión
if(!isset($_SESSION['id_usuario'])){   // ✅ CORREGIDO: era $_SESSION['usuario']
    header("Location: login.html");
    exit();
}

// 🔹 Obtener ID del usuario logueado
$id_usuario = $_SESSION['id_usuario'];   // ✅ CORREGIDO: era $_SESSION['usuario']

// 🔹 Datos del evento
$nombre_evento = mysqli_real_escape_string($conexion, $_POST['nombre_evento']);
$fecha         = mysqli_real_escape_string($conexion, $_POST['fecha']);
$lugar         = mysqli_real_escape_string($conexion, $_POST['lugar']);
$descripcion   = mysqli_real_escape_string($conexion, $_POST['descripcion']);
$ubicacion     = mysqli_real_escape_string($conexion, $_POST['ubicacion']);
$id_usuario    = intval($id_usuario);

// 🔥 Insertar evento con usuario
$sql = "INSERT INTO eventos (nombre_evento, fecha, lugar, descripcion, ubicacion, id_usuario)
VALUES ('$nombre_evento', '$fecha', '$lugar', '$descripcion', '$ubicacion', '$id_usuario')";

$resultado = mysqli_query($conexion, $sql);
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Resultado</title>
<style>
body {
    font-family: Arial;
    background: linear-gradient(to right, #1e3c72, #2a5298);
}
.container {
    width: 400px;
    margin: 100px auto;
    background: white;
    padding: 30px;
    border-radius: 10px;
    text-align: center;
}
.btn {
    display: block;
    margin: 10px auto;
    padding: 10px;
    width: 80%;
    text-decoration: none;
    border-radius: 5px;
    color: white;
    background: #2a5298;
}
.btn-danger {
    background: #e74c3c;
}
</style>
</head>
<body>

<div class="container">

<h2>Event Control</h2>

<?php if($resultado){ ?>
    <p>✅ Evento guardado correctamente</p>
<?php } else { ?>
    <p>❌ Error al guardar evento</p>
<?php } ?>

<a class="btn" href="evento.php">Crear otro evento</a>
<a class="btn" href="ver_eventos.php">Ver mis eventos</a>
<a class="btn btn-danger" href="logout.php">Cerrar sesión</a>

</div>

</body>
</html>
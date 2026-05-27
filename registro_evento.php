<?php
include("conexion.php");

// 🔹 DATOS DEL USUARIO
$nombre_usuario = mysqli_real_escape_string($conexion, $_POST['nombre_usuario']);
$correo         = mysqli_real_escape_string($conexion, $_POST['correo']);
$contraseña     = $_POST['contraseña'];

// 🔹 DATOS DEL EVENTO
$nombre_evento = mysqli_real_escape_string($conexion, $_POST['nombre_evento']);
$fecha         = mysqli_real_escape_string($conexion, $_POST['fecha']);
$lugar         = mysqli_real_escape_string($conexion, $_POST['lugar']);
$descripcion   = mysqli_real_escape_string($conexion, $_POST['descripcion']);
$ubicacion     = mysqli_real_escape_string($conexion, $_POST['ubicacion']);

// 🔴 1. VERIFICAR SI EL USUARIO YA EXISTE
$verificar = mysqli_query($conexion, "SELECT * FROM usuarios WHERE correo='$correo'");

if(mysqli_num_rows($verificar) > 0){
    // Usuario existe → obtener su ID
    $usuario    = mysqli_fetch_assoc($verificar);
    $id_usuario = $usuario['id_usuario'];

} else {
    // Usuario no existe → crear usuario
    // ✅ SEGURO: el rol siempre se fija como 'usuario', nunca como 'admin'
    $hash = password_hash($contraseña, PASSWORD_DEFAULT);

    $sql_usuario = "INSERT INTO usuarios (nombre, correo, contraseña, rol)
                    VALUES ('$nombre_usuario', '$correo', '$hash', 'usuario')";

    $result_usuario = mysqli_query($conexion, $sql_usuario);

    if(!$result_usuario){
        die("Error al registrar usuario");
    }

    $id_usuario = mysqli_insert_id($conexion);
}

// 🔹 2. CREAR EL EVENTO
$sql = "INSERT INTO eventos (nombre_evento, fecha, lugar, descripcion, ubicacion, id_usuario)
        VALUES ('$nombre_evento', '$fecha', '$lugar', '$descripcion', '$ubicacion', '$id_usuario')";

$result_evento = mysqli_query($conexion, $sql);
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Registro de evento</title>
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
</style>
</head>
<body>
<div class="container">

<h2>Event Control</h2>

<?php if($result_evento){ ?>
    <p>✅ Evento registrado correctamente</p>
    <p>Usuario: <?php echo htmlspecialchars($correo); ?></p>
<?php } else { ?>
    <p>❌ Error al registrar el evento</p>
<?php } ?>

<a class="btn" href="login.html">Iniciar sesión</a>
<a class="btn" href="crear_cuenta_evento.html">Crear otro evento / cuenta</a>

</div>
</body>
</html>
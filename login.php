<?php
session_start();
include("conexion.php");

$correo = trim($_POST['correo']);
$contraseña = trim($_POST['contraseña']);

$sql = "SELECT * FROM usuarios WHERE correo = ?";
$stmt = mysqli_prepare($conexion, $sql);
mysqli_stmt_bind_param($stmt, "s", $correo);
mysqli_stmt_execute($stmt);
$resultado = mysqli_stmt_get_result($stmt);

if ($usuario = mysqli_fetch_assoc($resultado)) {

    if (password_verify($contraseña, $usuario['contraseña'])) {

        $_SESSION['id_usuario'] = $usuario['id_usuario'];
        $_SESSION['nombre']     = $usuario['nombre'];
        $_SESSION['rol']        = $usuario['rol'];

        // ✅ CORREGIDO: todos los usuarios van al panel de usuario
        // Se eliminó la redirección al panel de administrador
        header("Location: panel.php");
        exit();

    } else {
        echo "❌ Contraseña incorrecta";
    }

} else {
    echo "❌ Usuario no encontrado";
}
?>
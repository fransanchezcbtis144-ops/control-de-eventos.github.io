<?php
session_start();
include("conexion.php");

// Validar que el usuario está logueado
if(!isset($_SESSION['id_usuario'])){   // ✅ CORREGIDO: era $_SESSION['usuario']
    header("Location: login.html");
    exit();
}

// Obtener datos del formulario
$id = $_POST['id'];
$nombre = $_POST['nombre'];
$fecha = $_POST['fecha'];
$lugar = $_POST['lugar'];
$descripcion = $_POST['descripcion'];

// Validar que no estén vacíos
if(empty($id) || empty($nombre) || empty($fecha) || empty($lugar) || empty($descripcion)){
    header("Location: editar_evento.php?id=$id&error=1");
    exit();
}

// Escapar datos para evitar inyecciones SQL
$nombre = mysqli_real_escape_string($conexion, $nombre);
$fecha = mysqli_real_escape_string($conexion, $fecha);
$lugar = mysqli_real_escape_string($conexion, $lugar);
$descripcion = mysqli_real_escape_string($conexion, $descripcion);
$id = intval($id);   // ✅ CORREGIDO: usar intval en lugar de escape para IDs numéricos

// Actualizar evento
$sql = "UPDATE eventos 
SET nombre_evento='$nombre', fecha='$fecha', lugar='$lugar', descripcion='$descripcion'
WHERE id_evento='$id'";

if(mysqli_query($conexion, $sql)){
    header("Location: ver_eventos.php?actualizado=1");
    exit();
} else {
    header("Location: editar_evento.php?id=$id&error=2");
    exit();
}
?>
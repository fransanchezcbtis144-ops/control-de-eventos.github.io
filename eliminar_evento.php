<?php
session_start();
include("conexion.php");

// 🔐 Verificar sesión
if(!isset($_SESSION['id_usuario'])){
    header("Location: login.html");
    exit();
}

// ✅ CORREGIDO: usar intval para evitar SQL Injection en IDs numéricos
$id = intval($_GET['id']);

$sql = "DELETE FROM eventos WHERE id_evento = '$id'";
mysqli_query($conexion, $sql);

header("Location: ver_eventos.php");
?>
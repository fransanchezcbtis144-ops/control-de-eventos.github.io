<?php

session_start();

if(!isset($_SESSION['id_usuario'])){
    header("Location: ../login.html");
    exit();
}

require '../conexion.php';

/* USUARIO ACTUAL */

$id_usuario = $_SESSION['id_usuario'];

/* CONSULTA */

$sql = "SELECT eventos.*, usuarios.nombre
        FROM eventos
        INNER JOIN usuarios
        ON eventos.id_usuario = usuarios.id_usuario
        WHERE usuarios.id_usuario = '$id_usuario'";

$resultado = mysqli_query($conexion, $sql);

/* HEADERS EXCEL */

header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=mis_eventos.xls");

?>

<table border="1">

<tr>

<th>Alumno</th>
<th>Evento</th>
<th>Fecha</th>
<th>Lugar</th>
<th>Descripcion</th>

</tr>

<?php while($fila = mysqli_fetch_assoc($resultado)): ?>

<tr>

<td><?php echo $fila['nombre']; ?></td>

<td><?php echo $fila['nombre_evento']; ?></td>

<td><?php echo $fila['fecha']; ?></td>

<td><?php echo $fila['lugar']; ?></td>

<td><?php echo $fila['descripcion']; ?></td>

</tr>

<?php endwhile; ?>

</table>
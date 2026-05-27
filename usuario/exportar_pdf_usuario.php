<?php

session_start();

if(!isset($_SESSION['id_usuario'])){
    header("Location: ../login.html");
    exit();
}

require '../conexion.php';

require '../dompdf/autoload.inc.php';

use Dompdf\Dompdf;

/* USUARIO */

$id_usuario = $_SESSION['id_usuario'];

/* CONSULTA */

$sql = "SELECT eventos.*, usuarios.nombre
        FROM eventos
        INNER JOIN usuarios
        ON eventos.id_usuario = usuarios.id_usuario
        WHERE usuarios.id_usuario = '$id_usuario'";

$resultado = mysqli_query($conexion, $sql);

/* HTML PDF */

$html = '

<style>

body{
    font-family: Arial, sans-serif;
}

h1{
    text-align:center;
    color:#0077b6;
}

table{
    width:100%;
    border-collapse:collapse;
    margin-top:20px;
}

th{
    background:#0077b6;
    color:white;
    padding:10px;
    border:1px solid #ccc;
}

td{
    padding:10px;
    border:1px solid #ccc;
    font-size:13px;
}

</style>

<h1>Mis Reportes de Eventos</h1>

<table>

<tr>

<th>Alumno</th>
<th>Evento</th>
<th>Fecha</th>
<th>Lugar</th>
<th>Descripción</th>

</tr>

';

/* RECORRER */

while($fila = mysqli_fetch_assoc($resultado)){

$html .= '

<tr>

<td>'.$fila['nombre'].'</td>

<td>'.$fila['nombre_evento'].'</td>

<td>'.$fila['fecha'].'</td>

<td>'.$fila['lugar'].'</td>

<td>'.$fila['descripcion'].'</td>

</tr>

';

}

$html .= '</table>';

/* DOMPDF */

$dompdf = new Dompdf();

$dompdf->loadHtml($html);

$dompdf->setPaper('A4', 'landscape');

$dompdf->render();

$dompdf->stream("mis_reportes.pdf", array("Attachment" => true));

?>
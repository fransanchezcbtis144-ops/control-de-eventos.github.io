<?php

session_start();

if(!isset($_SESSION['id_usuario'])){
    header("Location: ../login.html");
    exit();
}

$mensaje = "";

if($_SERVER["REQUEST_METHOD"] == "POST"){

    $destinatario = $_POST['destinatario'];
    $asunto = $_POST['asunto'];
    $contenido = $_POST['contenido'];

    /* SIMULACION */

    $mensaje = "✅ Correo enviado correctamente a: ".$destinatario;
}

?>

<!DOCTYPE html>
<html lang="es">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Enviar Correo</title>

<style>

body{
    font-family: Arial, sans-serif;
    background:#0b0f1a;
    color:white;
    display:flex;
    justify-content:center;
    align-items:center;
    min-height:100vh;
    margin:0;
}

.container{
    width:100%;
    max-width:600px;
    background:#161d2e;
    padding:35px;
    border-radius:18px;
    border:1px solid #1e2d47;
}

h1{
    margin-top:0;
    color:#f59e0b;
    text-align:center;
}

p{
    color:#94a3b8;
    text-align:center;
    margin-bottom:25px;
}

input,
textarea{
    width:100%;
    padding:14px;
    margin-bottom:18px;
    border:none;
    border-radius:10px;
    background:#0f172a;
    color:white;
    font-size:14px;
}

textarea{
    min-height:140px;
    resize:vertical;
}

button{
    width:100%;
    padding:14px;
    border:none;
    border-radius:10px;
    background:linear-gradient(135deg,#f59e0b,#d97706);
    color:black;
    font-weight:700;
    cursor:pointer;
    font-size:15px;
}

button:hover{
    opacity:.9;
}

.msg{
    margin-top:20px;
    background:rgba(34,197,94,.1);
    border:1px solid rgba(34,197,94,.3);
    color:#22c55e;
    padding:14px;
    border-radius:10px;
    text-align:center;
}

.back{
    display:block;
    margin-top:18px;
    text-align:center;
    color:#94a3b8;
    text-decoration:none;
}

</style>

</head>

<body>

<div class="container">

<h1>Enviar Reporte</h1>

<p>
Módulo de envío de correos del sistema
</p>

<form method="POST">

<input type="email"
name="destinatario"
placeholder="Correo destinatario"
required>

<input type="text"
name="asunto"
placeholder="Asunto del correo"
required>

<textarea
name="contenido"
placeholder="Escribe el contenido del correo..."
required></textarea>

<button type="submit">
Enviar correo
</button>

</form>

<?php if($mensaje != ""): ?>

<div class="msg">

<?php echo $mensaje; ?>

</div>

<?php endif; ?>

<a class="back" href="mis_reportes.php">

⬅ Volver a mis reportes

</a>

</div>

</body>
</html>
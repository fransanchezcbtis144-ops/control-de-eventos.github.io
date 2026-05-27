<?php
if(session_status() === PHP_SESSION_NONE){
    session_start();
}
include("conexion.php");

// ✅ CORREGIDO: era $_SESSION['usuario']
if(!isset($_SESSION['id_usuario'])){
    header("Location: login.html");
    exit();
}

// ✅ CORREGIDO: era $_SESSION['usuario']
$id_usuario = $_SESSION['id_usuario'];
$resultado = mysqli_query($conexion, 
"SELECT * FROM eventos WHERE id_usuario='$id_usuario'");

$evento_actualizado = isset($_GET['actualizado']) && $_GET['actualizado'] == 1;
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Eventos</title>

<style>
:root {
    --primary: #0f4c75;
    --primary-light: #3282b8;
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
}

* { box-sizing: border-box; }

body {
    font-family: 'Segoe UI', 'Roboto', -apple-system, BlinkMacSystemFont, sans-serif;
    background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
    background-attachment: fixed;
    margin: 0;
    color: var(--text-dark);
    line-height: 1.6;
}

.container {
    width: 95%;
    max-width: 1280px;
    margin: 40px auto;
    background: white;
    padding: 40px;
    border-radius: 16px;
    box-shadow: var(--shadow-lg);
}

h2 {
    text-align: center;
    font-size: 28px;
    font-weight: 600;
    margin-bottom: 8px;
    color: var(--primary);
    letter-spacing: -0.5px;
}

.usuario {
    text-align: center;
    margin-bottom: 30px;
    font-weight: 500;
    color: var(--text-light);
    font-size: 14px;
    padding: 12px;
    background: var(--bg-light);
    border-radius: 8px;
    border-left: 4px solid var(--primary);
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
    justify-content: center;
    gap: 12px;
    flex-wrap: wrap;
}

/* TOAST */
.toast {
    position: fixed;
    top: 20px;
    right: 20px;
    background: var(--success);
    color: white;
    padding: 16px 24px;
    border-radius: 8px;
    box-shadow: 0 4px 12px rgba(6, 168, 125, 0.3);
    display: flex;
    align-items: center;
    gap: 12px;
    font-weight: 500;
    z-index: 1000;
    animation: slideInToast 0.4s ease-out;
    max-width: 350px;
}

.toast.show { display: flex; }

.toast.hide { animation: slideOutToast 0.4s ease-out forwards; }

@keyframes slideInToast {
    from { opacity: 0; transform: translateX(400px); }
    to   { opacity: 1; transform: translateX(0); }
}

@keyframes slideOutToast {
    from { opacity: 1; transform: translateX(0); }
    to   { opacity: 0; transform: translateX(400px); }
}

.toast-icon { font-size: 20px; flex-shrink: 0; }

.toast-content { display: flex; flex-direction: column; }

.toast-title   { font-weight: 600; font-size: 14px; }
.toast-message { font-size: 12px; opacity: 0.9; }

.toast-close {
    margin-left: auto;
    background: none;
    border: none;
    color: white;
    cursor: pointer;
    font-size: 18px;
    padding: 0;
    opacity: 0.7;
    transition: opacity 0.3s;
}

.toast-close:hover { opacity: 1; }

/* CARRUSEL */
.carousel-container {
    position: relative;
    width: 100%;
    height: 350px;
    margin-bottom: 40px;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: var(--shadow-md);
    background: var(--bg-light);
}

.carousel-wrapper { position: relative; width: 100%; height: 100%; }

.carousel-slide {
    position: absolute;
    width: 100%;
    height: 100%;
    opacity: 0;
    transition: opacity 0.6s ease-in-out;
}

.carousel-slide.active { opacity: 1; }

.carousel-slide img { width: 100%; height: 100%; object-fit: cover; }

.carousel-overlay {
    position: absolute;
    bottom: 0; left: 0; right: 0;
    background: linear-gradient(180deg, transparent 0%, rgba(15, 76, 117, 0.9) 100%);
    color: white;
    padding: 30px 20px;
    z-index: 2;
}

.carousel-overlay h3 { margin: 0 0 5px 0; font-size: 22px; font-weight: 600; }
.carousel-overlay p  { margin: 0; font-size: 14px; opacity: 0.9; }

.carousel-controls {
    position: absolute;
    bottom: 20px; right: 20px;
    display: flex;
    gap: 10px;
    z-index: 3;
}

.carousel-btn {
    background: rgba(255,255,255,0.3);
    color: white;
    border: none;
    width: 40px; height: 40px;
    border-radius: 50%;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 18px;
    transition: all 0.3s ease;
    backdrop-filter: blur(5px);
}

.carousel-btn:hover { background: rgba(255,255,255,0.5); transform: scale(1.1); }

.carousel-dots {
    position: absolute;
    bottom: 20px; left: 50%;
    transform: translateX(-50%);
    display: flex;
    gap: 8px;
    z-index: 3;
}

.dot {
    width: 10px; height: 10px;
    border-radius: 50%;
    background: rgba(255,255,255,0.5);
    cursor: pointer;
    transition: all 0.3s ease;
    border: 2px solid transparent;
}

.dot.active { background: white; width: 30px; border-radius: 5px; }
.dot:hover  { background: rgba(255,255,255,0.8); }

/* TABLA */
table {
    width: 100%;
    border-collapse: separate;
    border-spacing: 0;
    margin-top: 24px;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: var(--shadow-sm);
}

th {
    background: var(--primary);
    color: white;
    padding: 16px 12px;
    font-weight: 600;
    font-size: 13px;
    letter-spacing: 0.5px;
    text-transform: uppercase;
    text-align: center;
}

td {
    padding: 14px 12px;
    border-bottom: 1px solid var(--border-color);
    text-align: center;
    vertical-align: middle;
    font-size: 14px;
}

tr:last-child td { border-bottom: none; }

tbody tr { transition: all 0.2s ease; }

tbody tr:hover {
    background: var(--bg-light);
    box-shadow: inset 0 0 0 1px var(--border-color);
}

tbody tr:hover td { color: var(--primary); }

/* BOTONES */
.btn {
    display: inline-block;
    margin: 4px;
    padding: 10px 14px;
    text-decoration: none;
    border-radius: 8px;
    color: white;
    background: var(--primary);
    font-weight: 500;
    font-size: 13px;
    border: none;
    cursor: pointer;
    transition: all 0.3s ease;
    box-shadow: 0 2px 6px rgba(15, 76, 117, 0.2);
    white-space: nowrap;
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

small {
    display: block;
    color: var(--text-light);
    font-size: 12px;
    margin-top: 4px;
    font-style: italic;
}

.mapa-grande {
    margin-top: 40px;
    padding-top: 40px;
    border-top: 2px solid var(--border-color);
}

iframe {
    width: 100%;
    height: 420px;
    border: none;
    border-radius: 12px;
    box-shadow: var(--shadow-md);
}

@media (max-width: 768px) {
    .carousel-container { height: 250px; }
    .carousel-overlay   { padding: 20px 15px; }
    .carousel-overlay h3{ font-size: 18px; }
    iframe              { height: 300px; }
    .toast              { right: 10px; left: 10px; max-width: none; }
}

@media (max-width: 480px) {
    .carousel-container { height: 200px; }
    .carousel-overlay p { font-size: 12px; }
    .toast              { top: 10px; right: 10px; left: 10px; max-width: none; }
}
</style>

<script>
let currentSlide = 0;
const carouselImages = [
    { image: 'https://images.unsplash.com/photo-1492684223066-81342ee5ff30?w=1200&h=400&fit=crop', title: 'Eventos Profesionales',   description: 'Conferencias y encuentros de negocios' },
    { image: 'https://images.unsplash.com/photo-1540575467063-178a50c2df87?w=1200&h=400&fit=crop', title: 'Celebraciones Especiales', description: 'Fiestas, bodas y momentos inolvidables' },
    { image: 'https://images.unsplash.com/photo-1511632765486-a01980e01a18?w=1200&h=400&fit=crop', title: 'Eventos Culturales',       description: 'Conciertos, exposiciones y artes' },
    { image: 'https://images.unsplash.com/photo-1531482615713-2afd69097998?w=1200&h=400&fit=crop', title: 'Encuentros y Networking',  description: 'Conexiones significativas y oportunidades' },
    { image: 'publicidad.png',                                                                       title: 'Gestiona Tus Eventos',    description: 'Con Event Control de forma fácil y rápida' }
];

function initCarousel() {
    renderCarousel();
    setInterval(autoSlide, 5000);
}

function renderCarousel() {
    const container = document.querySelector('.carousel-wrapper');
    container.innerHTML = '';

    carouselImages.forEach((img, index) => {
        const slide = document.createElement('div');
        slide.className = `carousel-slide ${index === currentSlide ? 'active' : ''}`;
        slide.innerHTML = `
            <img src="${img.image}" alt="${img.title}">
            <div class="carousel-overlay">
                <h3>${img.title}</h3>
                <p>${img.description}</p>
            </div>`;
        container.appendChild(slide);
    });

    const dotsContainer = document.querySelector('.carousel-dots');
    dotsContainer.innerHTML = '';
    carouselImages.forEach((_, index) => {
        const dot = document.createElement('div');
        dot.className = `dot ${index === currentSlide ? 'active' : ''}`;
        dot.onclick = () => goToSlide(index);
        dotsContainer.appendChild(dot);
    });
}

function autoSlide()        { currentSlide = (currentSlide + 1) % carouselImages.length; renderCarousel(); }
function goToSlide(index)   { currentSlide = index; renderCarousel(); }
function nextSlide()        { currentSlide = (currentSlide + 1) % carouselImages.length; renderCarousel(); }
function prevSlide()        { currentSlide = (currentSlide - 1 + carouselImages.length) % carouselImages.length; renderCarousel(); }

function showToast() {
    const toast = document.getElementById('successToast');
    toast.classList.add('show');
    setTimeout(() => {
        toast.classList.remove('show');
        toast.classList.add('hide');
    }, 4000);
}

function closeToast() {
    const toast = document.getElementById('successToast');
    toast.classList.remove('show');
    toast.classList.add('hide');
}

document.addEventListener('DOMContentLoaded', function() {
    initCarousel();
    <?php if($evento_actualizado): ?>
        showToast();
    <?php endif; ?>
});
</script>

</head>
<body>

<?php if($evento_actualizado): ?>
<div class="toast show" id="successToast">
    <div class="toast-icon">✓</div>
    <div class="toast-content">
        <div class="toast-title">¡Éxito!</div>
        <div class="toast-message">El evento se actualizó correctamente</div>
    </div>
    <button class="toast-close" onclick="closeToast()">✕</button>
</div>
<?php endif; ?>

<div class="container">

<h2>Lista de Eventos</h2>

<div class="usuario">
    Bienvenido: <?php echo htmlspecialchars($_SESSION['nombre']); ?>
</div>

<!-- CARRUSEL -->
<div class="carousel-container">
    <div class="carousel-wrapper"></div>
    <div class="carousel-dots"></div>
    <div class="carousel-controls">
        <button class="carousel-btn" onclick="prevSlide()">❮</button>
        <button class="carousel-btn" onclick="nextSlide()">❯</button>
    </div>
</div>

<div class="top">
    <a class="btn" href="evento.php">Crear evento</a>
    <a class="btn" href="panel.php">Panel</a>
    <a class="btn btn-danger" href="logout.php">Cerrar sesión</a>
</div>

<?php if(mysqli_num_rows($resultado) > 0){ ?>

<table>
<tr>
    <th>ID</th>
    <th>Nombre</th>
    <th>Fecha</th>
    <th>Lugar</th>
    <th>Descripción</th>
    <th>Mapa</th>
    <th>Acciones</th>
</tr>

<?php
$primeraUbicacion = "";
while($fila = mysqli_fetch_assoc($resultado)){
    if($primeraUbicacion == "" && !empty($fila['ubicacion'])){
        $primeraUbicacion = $fila['ubicacion'];
    }
?>

<tr>
    <td><?php echo $fila['id_evento']; ?></td>
    <td><?php echo htmlspecialchars($fila['nombre_evento']); ?></td>
    <td><?php echo htmlspecialchars($fila['fecha']); ?></td>
    <td>
        <strong><?php echo htmlspecialchars($fila['lugar']); ?></strong>
        <small><?php echo htmlspecialchars($fila['ubicacion']); ?></small>
    </td>
    <td><?php echo htmlspecialchars($fila['descripcion']); ?></td>
    <td>
        <button class="btn" onclick="cambiarMapa('<?php echo htmlspecialchars($fila['ubicacion']); ?>')">
            Ver mapa
        </button>
    </td>
    <td>
        <a class="btn" href="editar_evento.php?id=<?php echo $fila['id_evento']; ?>">Editar</a>
        <a class="btn btn-danger"
           href="eliminar_evento.php?id=<?php echo $fila['id_evento']; ?>"
           onclick="return confirm('¿Eliminar este evento?');">
            Eliminar
        </a>
    </td>
</tr>

<?php } ?>
</table>

<div class="mapa-grande">
    <iframe id="mapa"
        src="https://www.google.com/maps?q=<?php echo urlencode($primeraUbicacion); ?>&output=embed">
    </iframe>
</div>

<?php } else { ?>
<p style="text-align:center;">No tienes eventos registrados.</p>
<?php } ?>

</div>

<script>
function cambiarMapa(ubicacion){
    document.getElementById("mapa").src =
        "https://www.google.com/maps?q=" + encodeURIComponent(ubicacion) + "&output=embed";
}
</script>

</body>
</html>
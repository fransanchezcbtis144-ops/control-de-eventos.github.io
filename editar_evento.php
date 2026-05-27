<?php
include("conexion.php");
$id = $_GET['id'];
$sql = "SELECT * FROM eventos WHERE id_evento = '$id'";
$resultado = mysqli_query($conexion, $sql);
$evento = mysqli_fetch_assoc($resultado);
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Editar Evento</title>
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
    color: var(--text-dark);
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
}

.container {
    width: 100%;
    max-width: 500px;
    background: white;
    padding: 40px;
    border-radius: 16px;
    box-shadow: var(--shadow-lg);
    animation: slideUp 0.4s ease-out;
}

@keyframes slideUp {
    from {
        opacity: 0;
        transform: translateY(20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

h2 {
    text-align: center;
    font-size: 26px;
    font-weight: 600;
    color: var(--primary);
    margin-bottom: 8px;
    margin-top: 0;
    letter-spacing: -0.5px;
}

.subtitle {
    text-align: center;
    color: var(--text-light);
    font-size: 14px;
    margin-bottom: 28px;
}

/* FORMULARIO */
form {
    display: flex;
    flex-direction: column;
    gap: 16px;
}

input {
    font-family: inherit;
    width: 100%;
    padding: 12px 14px;
    border: 1.5px solid var(--border-color);
    border-radius: 8px;
    font-size: 14px;
    transition: all 0.3s ease;
    background: var(--bg-light);
    color: var(--text-dark);
    margin: 0;
}

input:focus {
    outline: none;
    border-color: var(--primary);
    background: white;
    box-shadow: 0 0 0 3px rgba(15, 76, 117, 0.1);
}

input::placeholder {
    color: #aaa;
}

input[type="date"] {
    background-image: none;
}

input[type="date"]:focus {
    background: white;
}

input[type="hidden"] {
    display: none;
}

/* BOTONES */
.form-buttons {
    display: flex;
    gap: 12px;
    margin-top: 8px;
}

button {
    flex: 1;
    padding: 12px 16px;
    border: none;
    border-radius: 8px;
    font-weight: 600;
    font-size: 14px;
    cursor: pointer;
    transition: all 0.3s ease;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

#submitBtn {
    background: var(--primary);
    color: white;
    box-shadow: 0 2px 8px rgba(15, 76, 117, 0.2);
}

#submitBtn:hover {
    background: var(--primary-light);
    box-shadow: 0 4px 16px rgba(15, 76, 117, 0.3);
    transform: translateY(-2px);
}

#submitBtn:active {
    transform: translateY(0);
}

.btn-cancel {
    background: var(--border-color);
    color: var(--text-dark);
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
}

.btn-cancel:hover {
    background: #d0d8e0;
    transform: translateY(-2px);
}

/* MODAL */
.modal-overlay {
    display: none;
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(0, 0, 0, 0.5);
    z-index: 999;
    animation: fadeIn 0.3s ease-out;
}

.modal-overlay.show {
    display: flex;
    align-items: center;
    justify-content: center;
}

@keyframes fadeIn {
    from {
        opacity: 0;
    }
    to {
        opacity: 1;
    }
}

.modal {
    background: white;
    padding: 40px;
    border-radius: 16px;
    max-width: 420px;
    width: 90%;
    box-shadow: var(--shadow-lg);
    animation: slideInModal 0.4s ease-out;
    text-align: center;
}

@keyframes slideInModal {
    from {
        opacity: 0;
        transform: scale(0.9);
    }
    to {
        opacity: 1;
        transform: scale(1);
    }
}

.modal-icon {
    font-size: 48px;
    margin-bottom: 16px;
    animation: bounce 0.6s ease-out;
}

@keyframes bounce {
    0%, 100% { transform: scale(1); }
    50% { transform: scale(1.1); }
}

.modal h3 {
    color: var(--primary);
    font-size: 22px;
    margin: 0 0 8px 0;
    font-weight: 600;
}

.modal p {
    color: var(--text-light);
    margin: 0 0 24px 0;
    line-height: 1.6;
}

.modal-buttons {
    display: flex;
    gap: 12px;
    margin-top: 24px;
}

.modal-buttons button {
    flex: 1;
    padding: 11px 16px;
    border: none;
    border-radius: 8px;
    font-weight: 600;
    font-size: 13px;
    cursor: pointer;
    transition: all 0.3s ease;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.btn-confirm {
    background: var(--primary);
    color: white;
    box-shadow: 0 2px 8px rgba(15, 76, 117, 0.2);
}

.btn-confirm:hover {
    background: var(--primary-light);
    box-shadow: 0 4px 16px rgba(15, 76, 117, 0.3);
    transform: translateY(-1px);
}

.btn-cancel-modal {
    background: var(--border-color);
    color: var(--text-dark);
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
}

.btn-cancel-modal:hover {
    background: #d0d8e0;
    transform: translateY(-1px);
}

/* Responsive */
@media (max-width: 600px) {
    .container {
        width: 95%;
        padding: 30px 20px;
    }

    h2 {
        font-size: 22px;
    }

    input {
        padding: 11px 12px;
        font-size: 16px;
    }

    .form-buttons {
        flex-direction: column;
    }

    .modal {
        padding: 30px 20px;
    }

    .modal-buttons {
        flex-direction: column;
    }
}
</style>
</head>
<body>

<div class="container">

<h2>Editar Evento</h2>
<p class="subtitle">Actualiza la información de tu evento</p>

<form id="editForm" action="actualizar_evento.php" method="POST">

<input type="hidden" name="id" value="<?php echo $evento['id_evento']; ?>">

<input type="text" name="nombre" value="<?php echo htmlspecialchars($evento['nombre_evento']); ?>" placeholder="Nombre del evento" required>

<input type="date" name="fecha" value="<?php echo $evento['fecha']; ?>" required>

<input type="text" name="lugar" value="<?php echo htmlspecialchars($evento['lugar']); ?>" placeholder="Nombre del lugar" required>

<input type="text" name="descripcion" value="<?php echo htmlspecialchars($evento['descripcion']); ?>" placeholder="Descripción del evento" required>

<div class="form-buttons">
<button type="button" id="submitBtn">Actualizar Evento</button>
<button type="button" class="btn-cancel" onclick="history.back()">Cancelar</button>
</div>

</form>

</div>

<!-- MODAL DE CONFIRMACIÓN -->
<div class="modal-overlay" id="confirmModal">
<div class="modal">
<div class="modal-icon">⚠️</div>
<h3>¿Actualizar evento?</h3>
<p>¿Estás seguro de que deseas actualizar la información de este evento? Esta acción se puede revertir editando nuevamente.</p>
<div class="modal-buttons">
<button type="button" class="btn-confirm" id="confirmBtn">Sí, actualizar</button>
<button type="button" class="btn-cancel-modal" id="cancelBtn">Cancelar</button>
</div>
</div>
</div>

<script>
const submitBtn = document.getElementById('submitBtn');
const confirmModal = document.getElementById('confirmModal');
const confirmBtn = document.getElementById('confirmBtn');
const cancelBtn = document.getElementById('cancelBtn');
const editForm = document.getElementById('editForm');

// Mostrar modal cuando se hace clic en actualizar
submitBtn.addEventListener('click', (e) => {
    e.preventDefault();
    confirmModal.classList.add('show');
});

// Confirmar actualización
confirmBtn.addEventListener('click', () => {
    editForm.submit();
});

// Cancelar modal
cancelBtn.addEventListener('click', () => {
    confirmModal.classList.remove('show');
});

// Cerrar modal si se hace clic fuera
confirmModal.addEventListener('click', (e) => {
    if (e.target === confirmModal) {
        confirmModal.classList.remove('show');
    }
});

// Cerrar modal con tecla Escape
document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape' && confirmModal.classList.contains('show')) {
        confirmModal.classList.remove('show');
    }
});
</script>

</body>
</html>
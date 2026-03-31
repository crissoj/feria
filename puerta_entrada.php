<?php
require_once 'config.php';
// Si ya está validado, no tiene sentido que esté aquí, lo mandamos al index
if (isset($_SESSION['user_validado']) && $_SESSION['user_validado'] === true) {
    header('Location: index.php');
    exit;
}
include 'includes/header.php';
?>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="glass-card p-5 animate__animated animate__fadeInUp shadow-lg text-center" style="background: rgba(255,255,255,0.9); border-radius: 2rem;">
                
                <div class="mb-4">
                    <span class="badge bg-success-soft text-success px-3 py-2 rounded-pill small fw-bold" style="background-color: #e8f5e9;">
                        <i class="fab fa-whatsapp"></i> ACCESO FERIAPRO
                    </span>
                </div>

                <div id="auth-container">
                    <h3 class="fw-bold mb-3">¿A nombre de quién reservamos?</h3>
                    <p class="text-muted small">Para ver precios reales y comprar, necesitamos tu nombre y validar tu WhatsApp.</p>

                    <form id="form-auth-feria">
                        <div class="mb-3 text-start">
                            <label class="small fw-bold ms-2">Tu Nombre y Apellido</label>
                            <input type="text" id="user_name" class="form-control rounded-pill py-3 border-2" placeholder="Ej: Juan Pérez" required>
                        </div>
                        <div class="mb-4 text-start">
                            <label class="small fw-bold ms-2">WhatsApp (Sin 0 ni 15)</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-0 rounded-start-pill">+54</span>
                                <input type="number" id="user_phone" class="form-control py-3 rounded-end-pill border-2" placeholder="2804123456" required>
                            </div>
                        </div>
                        <button type="button" onclick="iniciarValidacionWhatsApp()" class="btn btn-success w-100 rounded-pill py-3 fw-bold shadow">
                            VALIDAR CON WHATSAPP <i class="fab fa-whatsapp ms-2"></i>
                        </button>
                    </form>
                </div>

                <div id="section-waiting" class="d-none mt-4 py-4">
                    <div class="spinner-border text-success mb-3" style="width: 3rem; height: 3rem;" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                    <h5 class="fw-bold">Esperando validación...</h5>
                    <p class="text-muted small">Por favor, <strong>envía el mensaje</strong> que se abrió en tu WhatsApp.<br>Esta pantalla se actualizará sola apenas lo recibamos.</p>
                    <button onclick="location.reload()" class="btn btn-link btn-sm text-decoration-none">Intentar de nuevo</button>
                </div>

            </div>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
function iniciarValidacionWhatsApp() {
    const name = $('#user_name').val();
    const phone = $('#user_phone').val();

    if(!name || !phone) {
        alert("Por favor, completa tu nombre y tu número de WhatsApp.");
        return;
    }

    // 1. Guardamos los datos temporalmente en la sesión del servidor
    $.post('ajax/guardar_datos_temporales.php', { nombre: name, telefono: phone }, function(res) {
        
        // 2. Preparamos el mensaje de WhatsApp
        const sessionId = '<?= session_id() ?>';
        const numMeta = '15551402132'; // <-- REEMPLAZA CON TU NUMERO DE META
        const mensaje = `Hola! Soy ${name}. Validar mi identidad en FeriaPro ID:${sessionId}`;
        
        // 3. Abrimos WhatsApp
        window.open(`https://wa.me/${numMeta}?text=${encodeURIComponent(mensaje)}`, '_blank');

        // 4. Cambiamos la UI para mostrar que estamos esperando
        $('#auth-container').addClass('d-none');
        $('#section-waiting').removeClass('d-none');

        // 5. Iniciamos el chequeo constante al servidor
        chequearEstadoValidacion();
    });
}

function chequearEstadoValidacion() {
    const intervalo = setInterval(function() {
        $.get('ajax/check_status.php', function(data) {
            if (data.validado) {
                clearInterval(intervalo);
                // Si el webhook ya nos marcó como OK, vamos al index
                window.location.href = 'index.php';
            }
        }, 'json');
    }, 3000); // Revisa cada 3 segundos
}
</script>

<?php include 'includes/footer.php'; ?>
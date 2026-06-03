// SIHC — Scripts v2

// ── Auto-dismiss alerts ──────────────────────────────────────────────────────
document.querySelectorAll('.alert').forEach(alert => {
    setTimeout(() => {
        alert.style.opacity = '0';
        alert.style.transition = 'opacity .5s';
        setTimeout(() => alert.remove(), 500);
    }, 5000);
});

// ── Modal de confirmación (reemplaza confirm() nativo) ───────────────────────
function confirmarAccion(mensaje, url) {
    const existente = document.getElementById('modal-confirm-sihc');
    if (existente) existente.remove();

    const modal = document.createElement('div');
    modal.id = 'modal-confirm-sihc';
    modal.className = 'modal-overlay-js';
    modal.innerHTML = `
        <div class="modal-box-js">
            <div class="modal-icon-wrap">
                <div class="modal-icon-wrap">
                    <i class="fa-solid fa-triangle-exclamation"></i>
                </div>
                <span class="modal-title-js">¿Confirmar acción?</span>
            </div>
            <p class="modal-message-js">${mensaje}</p>
            <div style="display:flex;gap:10px;justify-content:flex-end;">
                <button onclick="document.getElementById('modal-confirm-sihc').remove()"
                        class="modal-btn-cancel-js">
                    Cancelar
                </button>
                <button onclick="window.location='${url}'"
                        class="modal-btn-confirm-js">
                    Confirmar
                </button>
            </div>
        </div>`;
    document.body.appendChild(modal);
    modal.addEventListener('click', e => { if (e.target === modal) modal.remove(); });
}

// Capturar todos los [data-confirm] y reemplazar el confirm() nativo
document.querySelectorAll('[data-confirm]').forEach(el => {
    el.addEventListener('click', e => {
        e.preventDefault();
        const href = el.getAttribute('href') || el.getAttribute('data-href') || '#';
        confirmarAccion(el.dataset.confirm, href);
    });
});

// ── IMC ──────────────────────────────────────────────────────────────────────
function calcularIMC() {
    const peso  = parseFloat(document.getElementById('ef_peso')?.value  || document.getElementById('peso')?.value  || 0);
    const talla = parseFloat(document.getElementById('ef_talla')?.value || document.getElementById('talla')?.value || 0);
    if (peso > 0 && talla > 0) {
        const tallaM = talla > 10 ? talla / 100 : talla;
        const imc = (peso / (tallaM * tallaM)).toFixed(2);
        const imcField = document.getElementById('ef_imc') || document.getElementById('imc');
        if (imcField) imcField.value = imc;
    }
}
document.getElementById('ef_peso')?.addEventListener('input', calcularIMC);
document.getElementById('ef_talla')?.addEventListener('input', calcularIMC);
document.getElementById('peso')?.addEventListener('input', calcularIMC);
document.getElementById('talla')?.addEventListener('input', calcularIMC);

// ── FPP (Regla de Naegele) ───────────────────────────────────────────────────
function calcularFPP() {
    const fum = document.getElementById('fum')?.value;
    if (fum) {
        const fecha = new Date(fum);
        fecha.setDate(fecha.getDate() + 280);
        const fppField = document.getElementById('fpp');
        if (fppField) fppField.value = fecha.toISOString().split('T')[0];
        const hoy = new Date();
        const sdg = Math.floor((hoy - new Date(fum)) / (1000 * 60 * 60 * 24 * 7));
        const sdgField = document.getElementById('sdg');
        if (sdgField && sdg > 0 && sdg < 45) sdgField.value = sdg;
    }
}
document.getElementById('fum')?.addEventListener('change', calcularFPP);

// ── Búsqueda en tabla ────────────────────────────────────────────────────────
const searchInput = document.getElementById('table-search');
if (searchInput) {
    searchInput.addEventListener('input', function() {
        const q = this.value.toLowerCase();
        document.querySelectorAll('.data-table tbody tr').forEach(row => {
            row.style.display = row.textContent.toLowerCase().includes(q) ? '' : 'none';
        });
    });
}

// ── Edad automática desde fecha de nacimiento ────────────────────────────────
const fnac = document.getElementById('fecha_nacimiento');
if (fnac) {
    fnac.addEventListener('change', function() {
        const hoy = new Date();
        const nac = new Date(this.value);
        let edad = hoy.getFullYear() - nac.getFullYear();
        const m = hoy.getMonth() - nac.getMonth();
        if (m < 0 || (m === 0 && hoy.getDate() < nac.getDate())) edad--;
        const edadField = document.getElementById('edad_actual');
        if (edadField) edadField.value = edad + ' años';
    });
}

// ── Sidebar toggle ───────────────────────────────────────────────────────────
function toggleSidebar() {
    document.getElementById('sidebar')?.classList.toggle('collapsed');
    document.getElementById('main-content')?.classList.toggle('expanded');
}

// ── Validación de campos solo letras / solo números en tiempo real ───────────
document.querySelectorAll('input[pattern]').forEach(input => {
    input.addEventListener('input', function() {
        if (this.value && !new RegExp('^' + this.pattern + '$').test(this.value)) {
            this.style.borderColor = '#ef4444';
        } else {
            this.style.borderColor = '';
        }
    });
});

function enviarCorreo(pacienteId, tipo, citaId, emailPaciente) {
    var contenedor = document.getElementById('correo-estado-' + pacienteId);
    if (contenedor) {
        contenedor.innerHTML = '<span style="color:var(--primary);font-size:12.5px;"><i class="fa-solid fa-spinner fa-spin"></i> Enviando a ' + emailPaciente + '...</span>';
    }
    fetch('../api/correo.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ tipo: tipo, paciente_id: parseInt(pacienteId), cita_id: parseInt(citaId || 0) })
    })
    .then(function(r){ return r.json(); })
    .then(function(data) {
        if (contenedor) {
            if (data.enviado) {
                contenedor.innerHTML = '<span style="color:var(--success);font-size:12.5px;"><i class="fa-solid fa-check-circle"></i> Enviado a <strong>' + emailPaciente + '</strong></span>';
            } else {
                contenedor.innerHTML = '<span style="color:var(--danger);font-size:12.5px;"><i class="fa-solid fa-circle-xmark"></i> Error al enviar. Verifica config SMTP del servidor.</span>';
            }
        }
    })
    .catch(function() {
        if (contenedor) {
            contenedor.innerHTML = '<span style="color:var(--danger);font-size:12.5px;"><i class="fa-solid fa-circle-xmark"></i> Error de conexión.</span>';
        }
    });
}

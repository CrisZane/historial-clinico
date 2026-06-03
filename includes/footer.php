        </div><!-- fin content-wrapper -->
    </main>
</div><!-- fin app-layout -->

<script src="<?= $base ?>estilo/scripts.js"></script>
<script>
    document.addEventListener("DOMContentLoaded", function() {
        try {
            let data = null;
            
            <?php if (!empty($_POST['pdf_data'])): ?>
            data = <?= $_POST['pdf_data'] ?>;
            <?php endif; ?>
            
            const sessionData = sessionStorage.getItem('sihc_prefill_data');
            if (sessionData) {
                data = JSON.parse(sessionData);
                sessionStorage.removeItem('sihc_prefill_data');
            }

            if (data) {
                for (const key in data) {
                    const field = document.querySelector(`[name="${key}"]`);
                    if (field) {
                        field.value = data[key];
                        field.style.backgroundColor = '#f0fdf4';
                        field.style.borderColor = '#22c55e';
                    }
                }
            }
        } catch(e) { console.error('Error procesando autofill PDF', e); }
    });
</script>
</body>
</html>

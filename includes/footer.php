</main><!-- /.main-content -->

<script>
// Fecha modais clicando no overlay ou no botao [data-close-modal]
document.querySelectorAll('.modal-overlay').forEach(function(ov) {
    ov.addEventListener('click', function(e) {
        if (e.target === ov) ov.classList.remove('open');
    });
});
document.querySelectorAll('[data-close-modal]').forEach(function(btn) {
    btn.addEventListener('click', function() {
        document.querySelectorAll('.modal-overlay').forEach(function(m) {
            m.classList.remove('open');
        });
    });
});
</script>
</body>
</html>

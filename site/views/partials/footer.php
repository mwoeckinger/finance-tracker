
<footer class="bg-dark text-light mt-5 border-top py-4">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-6 mb-3 mb-md-0">
                <span class="text-muted small">&copy; <?= date('Y') ?> FinanceTracker – Alle Rechte vorbehalten</span>
            </div>

        </div>
    </div>
</footer>

<!-- Bootstrap JS & Tooltip Init -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Tooltips aktivieren
    document.querySelectorAll('[data-bs-toggle="tooltip"]').forEach(el => {
        new bootstrap.Tooltip(el);
    });
</script>
<script src="assets/js/main.js"></script>

</body>
</html>
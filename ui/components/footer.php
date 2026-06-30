<?php require_once __DIR__ . '/../../config/config.php'; ?>
<hr class="border-warning opacity-50">

<footer class="bg-dark text-white py-4">
    <div class="container">

        <div class="row align-items-center">

            <div class="col-md-6 text-center text-md-start">
                <h5 class="text-warning fw-bold mb-2">Linus Torvalds</h5>
                <p class="mb-0 text-secondary">Web Developer • JavaScript • PHP • MySQL</p>
            </div>

            <div class="col-md-6 text-center text-md-end mt-3 mt-md-0">
                <a href="<?= BASE_URL ?>/" class="text-warning text-decoration-none me-3">Home</a>
                <a href="<?= BASE_URL ?>/" class="text-warning text-decoration-none me-3">Chi sono</a>
                <a href="<?= BASE_URL ?>/buyproject" class="text-warning text-decoration-none me-3">Prodotti</a>
                <a href="<?= BASE_URL ?>/" class="text-warning text-decoration-none">Contatti</a>
            </div>

        </div>

        <hr class="border-warning opacity-25 my-4">

        <div class="text-center">
            <p class="mb-0 text-secondary">
                © <?php echo date('Y'); ?> Linus Torvalds. Tutti i diritti riservati.
            </p>
        </div>

    </div>
</footer>

<?php require_once __DIR__ . '/modal_confirm.php'; ?>
<script src="<?= BASE_URL ?>/assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="<?= BASE_URL ?>/assets/js/main.js"></script>
<script src="<?= BASE_URL ?>/assets/js/forms.js"></script>
</body>
</html>

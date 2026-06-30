<?php declare(strict_types=1); ?>
<?php include __DIR__ . '/../../ui/components/header.php'; ?>

<main>
    <section class="bg_personal min-vh-100 d-flex align-items-center">
        <div class="container text-center">
            <h1 class="display-1 fw-bold text-warning">500</h1>
            <h2 class="text-white mb-3">Errore interno</h2>
            <p class="text-white-50 mb-4">
                Si è verificato un errore interno.<br>
                Riprova più tardi.
            </p>
            <a href="<?= BASE_URL ?>/" class="btn btn-outline-warning">
                <i class="fas fa-home"></i> Torna alla home
            </a>
        </div>
    </section>
</main>

<?php include __DIR__ . '/../../ui/components/footer.php'; ?>

<?php declare(strict_types=1); ?>
<?php include __DIR__ . '/../../ui/components/header.php'; ?>

<main>
    <section class="bg_personal min-vh-100 d-flex align-items-center">
        <div class="container text-center">
            <h1 class="display-1 fw-bold text-warning">403</h1>
            <h2 class="text-white mb-3">Accesso negato</h2>
            <p class="text-white-50 mb-4">
                Richiesta non valida o sessione scaduta.<br>
                Torna alla pagina precedente e riprova.
            </p>
            <a href="<?= BASE_URL ?>/" class="btn btn-outline-warning">
                <i class="fas fa-home"></i> Torna alla home
            </a>
        </div>
    </section>
</main>

<?php include __DIR__ . '/../../ui/components/footer.php'; ?>

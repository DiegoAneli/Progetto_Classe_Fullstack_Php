<?php declare(strict_types=1); ?>
<?php include __DIR__ . '/../../ui/components/header.php'; ?>

<main>
    <section class="bg_personal min-vh-100 d-flex align-items-center">
        <div class="container text-center">
            <h1 class="display-1 fw-bold text-warning">429</h1>
            <h2 class="text-white mb-3">Troppe richieste</h2>
            <p class="text-white-50 mb-4">
                Troppe richieste in poco tempo.<br>
                Riprova tra qualche minuto.
                <?php if (!empty($retryAfter)): ?>
                    <br><small>(Retry-After: <?= (int) $retryAfter ?> secondi)</small>
                <?php endif; ?>
            </p>
            <a href="<?= BASE_URL ?>/" class="btn btn-outline-warning">
                <i class="fas fa-home"></i> Torna alla home
            </a>
        </div>
    </section>
</main>

<?php include __DIR__ . '/../../ui/components/footer.php'; ?>

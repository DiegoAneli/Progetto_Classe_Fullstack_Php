<?php
declare(strict_types=1);

include __DIR__ . '/../../ui/components/header.php';
?>

<main>
    <section class="bg_personal min-vh-100 d-flex align-items-center">
        <div class="container text-center">
            <h1 class="display-1 fw-bold text-warning">404</h1>
            <h2 class="text-white mb-4">Pagina non trovata</h2>
            <p class="text-white-50 mb-4">La pagina che cerchi non esiste o è stata spostata.</p>
            <a href="<?= BASE_URL ?>/" class="btn btn-outline-warning btn-lg">
                <i class="fas fa-home"></i> Torna alla home
            </a>
        </div>
    </section>
</main>

<?php include __DIR__ . '/../../ui/components/footer.php'; ?>

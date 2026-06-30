<?php
declare(strict_types=1);

use App\Models\Product;
use App\Models\Purchase;

$errors  = [];
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'buy') {
    if (!\App\RateLimit::check('POST /buyproject', 10, 3600)) {
        $retryAfter = \App\RateLimit::retryAfter('POST /buyproject', 10, 3600);
        header('Retry-After: ' . $retryAfter);
        http_response_code(429);
        require __DIR__ . '/429.php';
        exit;
    }
    \App\RateLimit::record('POST /buyproject');

    if (!isset($_SESSION['user_id'])) {
        header('Location: ' . BASE_URL . '/login?redirect=' . urlencode(BASE_URL . '/buyproject'));
        exit;
    }

    $productId = (int) ($_POST['product_id'] ?? 0);
    $product   = Product::findById($productId);

    if (!$product) {
        $errors[] = "Prodotto non trovato.";
    } elseif (!$product['is_active']) {
        $errors[] = "Questo prodotto non è più disponibile.";
    } else {
        $newId = Purchase::simulatePurchase(
            (int) $_SESSION['user_id'],
            (int) $product['id'],
            (float) $product['price']
        );

        if ($newId) {
            $success = "Acquisto completato! Riferimento #{$newId}. Controlla la pagina acquisti.";
        } else {
            $errors[] = "Si è verificato un errore durante l'acquisto.";
        }
    }
}

$products = Product::findAllActive();

include __DIR__ . '/../../ui/components/header.php';
?>

<main class="mainProject">

    <section class="bg_personal min-vh-100 py-5" style="margin-top: 50px;">
        <div class="container">

            <h2 class="display-3 fw-bold text-warning text-center mb-3">
                I nostri prodotti
            </h2>

            <p class="text-white text-center mb-5">
                Scopri tutti i prodotti e le risorse disponibili.
            </p>

            <?php if ($success): ?>
                <div class="alert alert-success">
                    <i class="fas fa-check-circle"></i> <?= htmlspecialchars($success) ?>
                    <?php if (isset($_SESSION['user_id'])): ?>
                        <a href="<?= BASE_URL ?>/customer/purchases" class="alert-link ms-2">Visualizza i miei acquisti</a>
                    <?php endif; ?>
                </div>
            <?php endif; ?>

            <?php if (!empty($errors)): ?>
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        <?php foreach ($errors as $err): ?>
                            <li><?= htmlspecialchars($err) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <?php if (empty($products)): ?>

                <div class="text-center text-white-50 py-5">
                    Nessun prodotto disponibile al momento. Torna presto!
                </div>

            <?php else: ?>

                <div class="row g-4">

                    <?php foreach ($products as $p): ?>

                        <div class="col-lg-4 col-md-6">
                            <div class="card software-card bg-dark text-white h-100">

                                <?php
                                    $img = !empty($p['image_path'])
                                        ? $p['image_path']
                                        : 'software.png';
                                ?>
                                <img src="<?= BASE_URL ?>/assets/images/<?= htmlspecialchars($img) ?>"
                                     class="card-img-top"
                                     alt="<?= htmlspecialchars($p['name']) ?>">

                                <div class="card-body d-flex flex-column">

                                    <h5 class="card-title text-warning">
                                        <?= htmlspecialchars($p['name']) ?>
                                    </h5>

                                    <p class="card-text text-light">
                                        <?= htmlspecialchars($p['description']) ?>
                                    </p>

                                    <div class="mt-auto">

                                        <div class="d-flex justify-content-between align-items-center mb-2">
                                            <span class="software-price">
                                                €<?= number_format((float) $p['price'], 2, ',', '.') ?>
                                            </span>
                                            <a href="<?= BASE_URL ?>/product?id=<?= (int) $p['id'] ?>"
                                               class="btn btn-sm btn-outline-info">
                                                <i class="fas fa-info-circle"></i> Vedi dettagli
                                            </a>
                                        </div>

                                        <?php
                                        $isLoggedIn = isset($_SESSION['user_id']);
                                        $isAdmin    = isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin';
                                        ?>
                                        <?php if ($isLoggedIn && !$isAdmin): ?>
                                            <form id="form-buy-product-<?= (int) $p['id'] ?>" action="" method="post" class="d-inline m-0">
                                                <?= \App\Csrf::field() ?>
                                                <input type="hidden" name="action"     value="buy">
                                                <input type="hidden" name="product_id" value="<?= (int) $p['id'] ?>">
                                                <button type="button"
                                                        class="btn btn-outline-warning w-100"
                                                        data-confirm-target="form-buy-product-<?= (int) $p['id'] ?>"
                                                        data-confirm-title="Confermare l'acquisto?"
                                                        data-confirm-body="Acquistare <?= htmlspecialchars($p['name'], ENT_QUOTES) ?> per €<?= number_format((float) $p['price'], 2, ',', '.') ?>?"
                                                        data-confirm-btn="Acquista ora"
                                                        data-confirm-btn-class="btn-warning">
                                                    <i class="fas fa-shopping-cart"></i> Acquista ora
                                                </button>
                                            </form>
                                        <?php elseif (!$isLoggedIn): ?>
                                            <a href="<?= BASE_URL ?>/login?redirect=<?= urlencode(BASE_URL . '/buyproject') ?>"
                                               class="btn btn-outline-secondary w-100">
                                                <i class="fas fa-sign-in-alt"></i> Accedi per acquistare
                                            </a>
                                        <?php endif; ?>

                                    </div>

                                </div>
                            </div>
                        </div>

                    <?php endforeach; ?>

                </div>

            <?php endif; ?>

        </div>
    </section>

</main>

<?php include __DIR__ . '/../../ui/components/footer.php'; ?>

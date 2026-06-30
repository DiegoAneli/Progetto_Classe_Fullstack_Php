<?php
declare(strict_types=1);

use App\Models\Product;

$productId = (int) ($_GET['id'] ?? 0);

if ($productId <= 0) {
    header('Location: ' . BASE_URL . '/buyproject');
    exit;
}

$product = Product::findById($productId);

if (!$product || !$product['is_active']) {
    http_response_code(404);
    require __DIR__ . '/404.php';
    exit;
}

$isLoggedIn = isset($_SESSION['user_id']);
$isAdmin    = isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin';

include __DIR__ . '/../../ui/components/header.php';
?>

<main class="mainProject">

    <section class="bg_personal min-vh-100 py-5" style="margin-top: 70px;">
        <div class="container">

            <!-- Breadcrumb -->
            <nav aria-label="breadcrumb" class="mb-4">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item">
                        <a href="<?= BASE_URL ?>/" class="text-warning text-decoration-none">Home</a>
                    </li>
                    <li class="breadcrumb-item">
                        <a href="<?= BASE_URL ?>/buyproject" class="text-warning text-decoration-none">Prodotti</a>
                    </li>
                    <li class="breadcrumb-item active text-white-50" aria-current="page">
                        <?= htmlspecialchars($product['name']) ?>
                    </li>
                </ol>
            </nav>

            <div class="row g-5 align-items-start">

                <!-- Immagine prodotto -->
                <div class="col-lg-5">
                    <?php
                    $img = !empty($product['image_path'])
                        ? $product['image_path']
                        : 'software.png';
                    ?>
                    <img src="<?= BASE_URL ?>/assets/images/<?= htmlspecialchars($img) ?>"
                         class="img-fluid rounded shadow"
                         alt="<?= htmlspecialchars($product['name']) ?>">
                </div>

                <!-- Dettagli prodotto -->
                <div class="col-lg-7">

                    <h1 class="display-5 fw-bold text-warning mb-2">
                        <?= htmlspecialchars($product['name']) ?>
                    </h1>

                    <p class="fs-3 text-white fw-semibold mb-4">
                        €<?= number_format((float) $product['price'], 2, ',', '.') ?>
                    </p>

                    <div class="text-light mb-5" style="white-space: pre-wrap;">
                        <?= htmlspecialchars($product['description']) ?>
                    </div>

                    <?php if ($isAdmin): ?>
                        <a href="<?= BASE_URL ?>/admin/edit-product?id=<?= (int) $product['id'] ?>"
                           class="btn btn-outline-info btn-lg">
                            <i class="fas fa-edit"></i> Modifica prodotto
                        </a>
                    <?php elseif ($isLoggedIn): ?>
                        <form id="form-buy-detail-<?= (int) $product['id'] ?>" action="<?= BASE_URL ?>/buyproject" method="post" class="d-inline">
                            <?= \App\Csrf::field() ?>
                            <input type="hidden" name="action"     value="buy">
                            <input type="hidden" name="product_id" value="<?= (int) $product['id'] ?>">
                            <button type="button"
                                    class="btn btn-warning btn-lg"
                                    data-confirm-target="form-buy-detail-<?= (int) $product['id'] ?>"
                                    data-confirm-title="Confermare l'acquisto?"
                                    data-confirm-body="Acquistare <?= htmlspecialchars($product['name'], ENT_QUOTES) ?> per €<?= number_format((float) $product['price'], 2, ',', '.') ?>?"
                                    data-confirm-btn="Acquista ora"
                                    data-confirm-btn-class="btn-warning">
                                <i class="fas fa-shopping-cart"></i> Acquista ora
                            </button>
                        </form>
                    <?php else: ?>
                        <a href="<?= BASE_URL ?>/login?redirect=<?= urlencode(BASE_URL . '/product?id=' . (int) $product['id']) ?>"
                           class="btn btn-outline-warning btn-lg">
                            <i class="fas fa-sign-in-alt"></i> Accedi per acquistare
                        </a>
                    <?php endif; ?>

                    <a href="<?= BASE_URL ?>/buyproject" class="btn btn-outline-secondary btn-lg ms-2">
                        <i class="fas fa-arrow-left"></i> Torna al catalogo
                    </a>

                </div>
            </div>

        </div>
    </section>

</main>

<?php include __DIR__ . '/../../ui/components/footer.php'; ?>

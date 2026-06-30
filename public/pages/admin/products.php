<?php
declare(strict_types=1);

use App\Models\User;
use App\Models\Product;

requireAdmin();
$user = currentUser();

$v       = \App\Validator::make([], []);
$errors  = [];
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'create') {
    $v = \App\Validator::make($_POST, [
        'name'        => 'required|string|min:2|max:150',
        'description' => 'string|max:5000',
        'price'       => 'required|numeric|min:0|max:99999.99',
        'is_active'   => 'in:0,1',
    ]);

    if ($v->passes()) {
        $name        = trim($_POST['name'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $price       = $_POST['price'] ?? 0;

        $newId = Product::create($name, $description, $price);
        if ($newId === null) {
            $errors[] = 'This product is already registered!';
        } else {
            $success = "Product created successfully!";
            $_POST   = [];
            $v       = \App\Validator::make([], []);
        }
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'delete') {
    $tardgetId = (int) ($_POST['product_id'] ?? 0);
    if ($tardgetId === $user['id']) {
        $errors[] = "You can't delete yourself !";
    } elseif (Product::deleteProduct($tardgetId)) {
        $success = "Product deleted!";
    } else {
        $errors[] = "Failed delete product.";
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'toggle_active') {
    $targetId = (int) ($_POST['product_id'] ?? 0);
    $newState = ($_POST['new_state'] ?? '0') === '1';
    if (Product::setActive($targetId, $newState)) {
        $success = $newState ? "Product activated!" : "Product deactivated!";
    } else {
        $errors[] = "Failed to update product.";
    }
}

$products = Product::findAll();

include __DIR__ . '/../../../header_dashboard.php';
?>

<div class="dashboard-wrapper">

    <!-- SIDEBAR -->
    <aside class="sidebar" id="sidebar">
        <button class="toggle-btn" onclick="toggleSidebar()" aria-label="Toggle sidebar">
            <i class="fas fa-chevron-left"></i>
        </button>

        <div class="sidebar-brand p-4">
            <a href="<?= BASE_URL ?>/" class="text-decoration-none">
                <h4 class="logo-text fw-bold mb-0">
                    <i class="fas fa-gem"></i>
                    <span class="hide-on-collapse">Linus Torvalds</span>
                </h4>
                <p class="text-muted small mb-0 hide-on-collapse">Dashboard</p>
            </a>
        </div>

        <nav class="sidebar-nav">
            <a href="<?= BASE_URL ?>/dashboard" class="sidebar-link">
                <i class="fas fa-home"></i>
                <span class="hide-on-collapse">Dashboard</span>
            </a>

            <?php if ($user['role'] === 'admin'): ?>
                <div class="sidebar-divider hide-on-collapse"></div>
                <a href="<?= BASE_URL ?>/admin/bookings" class="sidebar-link">
                    <i class="fas fa-calendar-alt"></i>
                    <span class="hide-on-collapse">Prenotazioni</span>
                </a>
                <a href="<?= BASE_URL ?>/admin/users" class="sidebar-link">
                    <i class="fas fa-user-shield"></i>
                    <span class="hide-on-collapse">Utenti</span>
                </a>
                <a href="<?= BASE_URL ?>/admin/products" class="sidebar-link active">
                    <i class="fas fa-box"></i>
                    <span class="hide-on-collapse">Prodotti</span>
                </a>
            <?php endif; ?>
        </nav>

        <div class="profile-section mt-auto p-3">
            <div class="d-flex align-items-center mb-3">
                <div class="profile-avatar"><?= strtoupper(substr($user['name'], 0, 1)) ?></div>
                <div class="ms-3 profile-info hide-on-collapse">
                    <h6 class="text-white mb-0"><?= htmlspecialchars($user['name']) ?></h6>
                    <small class="text-warning text-capitalize"><?= htmlspecialchars($user['role']) ?></small>
                </div>
            </div>
            <a href="<?= BASE_URL ?>/logout" class="btn btn-outline-warning w-100 btn-sm">
                <i class="fas fa-sign-out-alt"></i>
                <span class="hide-on-collapse">Logout</span>
            </a>
        </div>
    </aside>

    <!-- MAIN CONTENT -->
    <main class="dashboard-content">

        <header class="dashboard-header mb-4">
            <h2 class="text-warning fw-bold mb-1">Gestione prodotti</h2>
            <p class="text-white-50 mb-0">Crea nuovi prodotti e gestisci quelli esistenti.</p>
        </header>

        <?php if ($success): ?>
            <div class="alert alert-success"><i class="fas fa-check-circle"></i> <?= htmlspecialchars($success) ?></div>
        <?php endif; ?>
        <?php if (!empty($errors)): ?>
            <div class="alert alert-danger">
                <ul class="mb-0"><?php foreach ($errors as $err): ?><li><?= htmlspecialchars($err) ?></li><?php endforeach; ?></ul>
            </div>
        <?php endif; ?>

        <div class="row g-4">
            <div class="col-lg-4">
                <div class="dashboard-panel">
                    <h4 class="text-warning fw-bold mb-3">
                        <i class="fas fa-plus"></i> Nuovo prodotto
                    </h4>

                    <form action="" method="post">
                        <?= \App\Csrf::field() ?>
                        <input type="hidden" name="action" value="create">

                        <div class="mb-3">
                            <label for="name" class="form-label text-white">Nome</label>
                            <input type="text"
                                   class="form-control <?= field_invalid_class($v, 'name') ?>"
                                   id="name" name="name"
                                   value="<?= old('name') ?>" required>
                            <?= field_error($v, 'name') ?>
                        </div>

                        <div class="mb-3">
                            <label for="description" class="form-label text-white">Descrizione</label>
                            <textarea class="form-control <?= field_invalid_class($v, 'description') ?>"
                                      id="description" name="description"
                                      rows="6"
                                      maxlength="5000"><?= old('description') ?></textarea>
                            <?= field_error($v, 'description') ?>
                        </div>

                        <div class="mb-3">
                            <label for="price" class="form-label text-white">Prezzo (€)</label>
                            <input type="number"
                                   class="form-control <?= field_invalid_class($v, 'price') ?>"
                                   id="price" min="0" max="99999.99" step="0.01" name="price"
                                   value="<?= old('price') ?>" required>
                            <?= field_error($v, 'price') ?>
                        </div>

                        <button type="submit" class="btn btn-warning w-100">
                            <i class="fas fa-plus"></i> Crea prodotto
                        </button>
                    </form>
                </div>
            </div>

            <div class="col-lg-8">
                <div class="dashboard-panel">
                    <div class="d-flex justify-content-between align-items-center">
                        <h4 class="text-warning fw-bold">
                            <i class="fas fa-box"></i> Tutti i prodotti
                        </h4>
                        <span class="badge bg-warning text-dark"><?= count($products) ?> totale</span>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-dark mb-0">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Nome</th>
                                    <th>Descrizione</th>
                                    <th>Prezzo</th>
                                    <th>Stato</th>
                                    <th>Creato il</th>
                                    <th class="text-end">Azione</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($products as $p): ?>
                                    <tr>
                                        <td>#<?= (int) $p['id'] ?></td>
                                        <td><?= htmlspecialchars($p['name']) ?></td>
                                        <td><?= htmlspecialchars($p['description']) ?></td>
                                        <td>€<?= number_format((float) $p['price'], 2, ',', '.') ?></td>
                                        <td>
                                            <?php if ($p['is_active']): ?>
                                                <span class="badge badge-status badge-paid">Attivo</span>
                                            <?php else: ?>
                                                <span class="badge badge-status badge-cancelled">Inattivo</span>
                                            <?php endif; ?>
                                        </td>
                                        <td><?= date('d/m/Y', strtotime($p['created_at'])) ?></td>
                                        <td class="text-end">

                                            <a href="<?= BASE_URL ?>/admin/edit-product?id=<?= (int) $p['id'] ?>"
                                               class="btn btn-sm btn-outline-info" title="Modifica prodotto">
                                                <i class="fas fa-edit"></i>
                                            </a>

                                            <?php if ($p['is_active']): ?>
                                                <form id="form-toggle-product-<?= (int) $p['id'] ?>" action="" method="post" class="d-inline">
                                                    <?= \App\Csrf::field() ?>
                                                    <input type="hidden" name="action"     value="toggle_active">
                                                    <input type="hidden" name="product_id" value="<?= (int) $p['id'] ?>">
                                                    <input type="hidden" name="new_state"  value="0">
                                                    <button type="button"
                                                            class="btn btn-sm btn-outline-warning"
                                                            title="Disattiva"
                                                            data-confirm-target="form-toggle-product-<?= (int) $p['id'] ?>"
                                                            data-confirm-title="Disattivare il prodotto?"
                                                            data-confirm-body="Il prodotto non sarà più visibile nel catalogo."
                                                            data-confirm-btn="Disattiva"
                                                            data-confirm-btn-class="btn-warning">
                                                        <i class="fas fa-power-off"></i>
                                                    </button>
                                                </form>
                                            <?php else: ?>
                                                <form action="" method="post" class="d-inline">
                                                    <?= \App\Csrf::field() ?>
                                                    <input type="hidden" name="action"     value="toggle_active">
                                                    <input type="hidden" name="product_id" value="<?= (int) $p['id'] ?>">
                                                    <input type="hidden" name="new_state"  value="1">
                                                    <button type="submit" class="btn btn-sm btn-outline-success" title="Attiva">
                                                        <i class="fas fa-power-off"></i>
                                                    </button>
                                                </form>
                                            <?php endif; ?>

                                            <form id="form-delete-product-<?= (int) $p['id'] ?>" action="" method="post" class="d-inline">
                                                <?= \App\Csrf::field() ?>
                                                <input type="hidden" name="action"     value="delete">
                                                <input type="hidden" name="product_id" value="<?= (int) $p['id'] ?>">
                                                <button type="button"
                                                        class="btn btn-sm btn-outline-danger"
                                                        title="Elimina prodotto"
                                                        data-confirm-target="form-delete-product-<?= (int) $p['id'] ?>"
                                                        data-confirm-title="Eliminare il prodotto?"
                                                        data-confirm-body="L'operazione è permanente e gli acquisti storici manterranno il riferimento."
                                                        data-confirm-btn="Elimina"
                                                        data-confirm-btn-class="btn-danger">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>

                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

    </main>

</div>

<script>
function toggleSidebar() {
    document.getElementById('sidebar').classList.toggle('collapsed');
}
</script>

<?php include __DIR__ . '/../../../footer_dashboard.php'; ?>

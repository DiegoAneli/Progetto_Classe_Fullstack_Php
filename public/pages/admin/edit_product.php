<?php
declare(strict_types=1);

use App\Models\User;
use App\Models\Product;

requireAdmin();
$user = currentUser();

$v        = \App\Validator::make([], []);
$errors   = [];
$success  = '';
$targetId = (int) ($_GET['id'] ?? 0);
$target   = Product::findById($targetId);

if (!$target) {
    header('Location: ' . BASE_URL . '/admin/products');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $v = \App\Validator::make($_POST, [
        'name'        => 'required|string|min:2|max:150',
        'description' => 'string|max:5000',
        'price'       => 'required|numeric|min:0|max:99999.99',
    ]);

    if ($v->passes()) {
        $name        = trim($_POST['name'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $price       = (float) ($_POST['price'] ?? 0);

        if (Product::updateProduct($targetId, $name, $description, $price)) {
            header('Location: ' . BASE_URL . '/admin/products');
            exit;
        } else {
            $errors[] = 'Aggiornamento prodotto non riuscito.';
        }
    }
}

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

            <div class="sidebar-divider hide-on-collapse"></div>

            <a href="<?= BASE_URL ?>/admin/bookings" class="sidebar-link">
                <i class="fas fa-calendar-alt"></i>
                <span class="hide-on-collapse">Prenotazioni</span>
            </a>

            <?php if ($user['role'] === 'admin'): ?>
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
                <span class="hide-on-collapse">Esci</span>
            </a>
        </div>
    </aside>

    <!-- MAIN CONTENT -->
    <main class="dashboard-content">

        <header class="dashboard-header mb-4">
            <h2 class="text-warning fw-bold mb-1">Modifica prodotto #<?= (int) $target['id'] ?></h2>
            <p class="text-white-50 mb-0">Aggiorna nome, descrizione o prezzo.</p>
            <a href="<?= BASE_URL ?>/admin/products" class="text-warning text-decoration-none mb-2 mt-3 d-inline-block">
                <i class="fas fa-arrow-left"></i> Torna alla lista
            </a>
        </header>

        <?php if (!empty($errors)): ?>
            <div class="alert alert-danger">
                <ul class="mb-0"><?php foreach ($errors as $err): ?><li><?= htmlspecialchars($err) ?></li><?php endforeach; ?></ul>
            </div>
        <?php endif; ?>

        <div class="row g-4">
            <div class="col-lg-6">
                <div class="dashboard-panel">
                    <h4 class="text-warning fw-bold mb-3">
                        <i class="fas fa-box"></i> Prodotto :
                    </h4>

                    <form action="" method="post">
                        <?= \App\Csrf::field() ?>

                        <div class="mb-3">
                            <label for="name" class="form-label text-white">Nome</label>
                            <input type="text"
                                   class="form-control <?= field_invalid_class($v, 'name') ?>"
                                   id="name" name="name"
                                   value="<?= old('name') !== '' ? old('name') : htmlspecialchars($target['name']) ?>"
                                   required>
                            <?= field_error($v, 'name') ?>
                        </div>

                        <div class="mb-3">
                            <label for="description" class="form-label text-white">Descrizione</label>
                            <textarea class="form-control <?= field_invalid_class($v, 'description') ?>"
                                      id="description" name="description"
                                      rows="4"
                                      maxlength="5000"><?= old('description') !== '' ? old('description') : htmlspecialchars($target['description']) ?></textarea>
                            <?= field_error($v, 'description') ?>
                        </div>

                        <div class="mb-3">
                            <label for="price" class="form-label text-white">Prezzo (€)</label>
                            <input type="number"
                                   class="form-control <?= field_invalid_class($v, 'price') ?>"
                                   id="price" name="price"
                                   min="0" max="99999.99" step="0.01"
                                   value="<?= old('price') !== '' ? old('price') : htmlspecialchars($target['price']) ?>"
                                   required>
                            <?= field_error($v, 'price') ?>
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-warning w-100">
                                <i class="fas fa-save"></i> Salva modifiche
                            </button>
                            <a href="<?= BASE_URL ?>/admin/products" class="btn btn-outline-warning">Annulla</a>
                        </div>

                    </form>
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

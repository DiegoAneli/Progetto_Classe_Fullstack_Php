<?php
declare(strict_types=1);

use App\Models\Purchase;

requireLogin();
$user = currentUser();

$myPurchases = Purchase::findByUserId($user['id']);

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
            <a href="<?= BASE_URL ?>/customer/bookings" class="sidebar-link">
                <i class="fas fa-calendar-check"></i>
                <span class="hide-on-collapse">Prenota sessione</span>
            </a>
            <a href="<?= BASE_URL ?>/customer/purchases" class="sidebar-link active">
                <i class="fas fa-receipt"></i>
                <span class="hide-on-collapse">I miei acquisti</span>
            </a>
            <a href="<?= BASE_URL ?>/buyproject" class="sidebar-link">
                <i class="fas fa-box"></i>
                <span class="hide-on-collapse">Software</span>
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
                <a href="<?= BASE_URL ?>/admin/products" class="sidebar-link">
                    <i class="fas fa-box"></i>
                    <span class="hide-on-collapse">Prodotti</span>
                </a>
                <a href="<?= BASE_URL ?>/admin/purchases" class="sidebar-link">
                    <i class="fas fa-receipt"></i>
                    <span class="hide-on-collapse">Acquisti</span>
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


    <!-- MAIN -->
    <main class="dashboard-content">

        <header class="dashboard-header mb-4">
            <h2 class="text-warning fw-bold mb-1">I miei acquisti</h2>
            <p class="text-white-50 mb-0">Tutto il software che hai acquistato.</p>
        </header>

        <?php
        $purchaseStatusLabels = [
            'paid'     => 'Pagato',
            'refunded' => 'Rimborsato',
            'pending'  => 'In attesa',
            'failed'   => 'Fallito',
        ];
        ?>

        <div class="dashboard-panel">

            <div class="d-flex justify-content-between align-items-center mb-3">
                <h4 class="text-warning fw-bold mb-0">
                    <i class="fas fa-receipt"></i> Storico
                </h4>
                <span class="badge bg-warning text-dark">
                    <?= count($myPurchases) ?> totale
                </span>
            </div>

            <div class="table-responsive">
                <table class="table table-dark mb-0">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Prodotto</th>
                            <th>Prezzo</th>
                            <th>Stato</th>
                            <th>Riferimento</th>
                            <th>Data</th>
                        </tr>
                    </thead>
                    <tbody>

                        <?php foreach ($myPurchases as $pu): ?>
                            <tr>
                                <td>#<?= (int) $pu['id'] ?></td>
                                <td>
                                    <?= htmlspecialchars($pu['product_name']) ?>
                                    <br>
                                    <small class="text-white-50">
                                        <?= htmlspecialchars(mb_strimwidth($pu['product_description'], 0, 60, '...')) ?>
                                    </small>
                                </td>
                                <td>€<?= number_format((float) $pu['price_paid'], 2, ',', '.') ?></td>
                                <td>
                                    <span class="badge badge-status badge-<?= htmlspecialchars($pu['status']) ?>">
                                        <?= htmlspecialchars($purchaseStatusLabels[$pu['status']] ?? $pu['status']) ?>
                                    </span>
                                </td>
                                <td><small class="text-white-50"><?= htmlspecialchars($pu['payment_ref'] ?? '—') ?></small></td>
                                <td><?= date('d/m/Y H:i', strtotime($pu['created_at'])) ?></td>
                            </tr>
                        <?php endforeach; ?>

                        <?php if (empty($myPurchases)): ?>
                            <tr>
                                <td colspan="6" class="text-center text-white-50">
                                    Nessun acquisto ancora.
                                    <a href="<?= BASE_URL ?>/buyproject" class="text-warning">Sfoglia il catalogo software</a>.
                                </td>
                            </tr>
                        <?php endif; ?>

                    </tbody>
                </table>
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

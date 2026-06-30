<?php

require_once __DIR__ . '/../helpers/auth.php';
require_once __DIR__ . '/../classes/Purchase.php';

requireAdmin();
$user = currentUser();

$errors  = [];
$success = '';


//---------------------------------------------------MARCA COME REFUNDED

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'refund') {

    $purchaseId = (int) ($_POST['purchase_id'] ?? 0);

    if (Purchase::setRefunded($purchaseId)) {
        $success = "Purchase #{$purchaseId} refunded.";
    } else {
        $errors[] = "Cannot refund (already refunded or not found).";
    }
}


//recupero tutti gli acquisti
$allPurchases = Purchase::findAll();

//statistiche
$totalCount   = Purchase::countAll();
$totalRevenue = Purchase::totalRevenue();

include __DIR__ . '/../header_dashboard.php';
?>


<div class="dashboard-wrapper">

    <!-- SIDEBAR -->
    <aside class="sidebar" id="sidebar">
        <button class="toggle-btn" onclick="toggleSidebar()" aria-label="Toggle sidebar">
            <i class="fas fa-chevron-left"></i>
        </button>

        <div class="sidebar-brand p-4">
            <a href="<?= BASE_URL ?>/index.php" class="text-decoration-none">
                <h4 class="logo-text fw-bold mb-0">
                    <i class="fas fa-gem"></i>
                    <span class="hide-on-collapse">Linus Torvalds</span>
                </h4>
                <p class="text-muted small mb-0 hide-on-collapse">Dashboard</p>
            </a>
        </div>

        <nav class="sidebar-nav">
            <a href="<?= BASE_URL ?>/dashboard.php" class="sidebar-link">
                <i class="fas fa-home"></i>
                <span class="hide-on-collapse">Dashboard</span>
            </a>

            <div class="sidebar-divider hide-on-collapse"></div>

            <a href="<?= BASE_URL ?>/admin/bookings.php" class="sidebar-link">
                <i class="fas fa-calendar-alt"></i>
                <span class="hide-on-collapse">Manage Bookings</span>
            </a>
            <a href="<?= BASE_URL ?>/admin/users.php" class="sidebar-link">
                <i class="fas fa-user-shield"></i>
                <span class="hide-on-collapse">Manage Customers</span>
            </a>
            <a href="<?= BASE_URL ?>/admin/products.php" class="sidebar-link">
                <i class="fas fa-box"></i>
                <span class="hide-on-collapse">Manage Products</span>
            </a>
            <a href="<?= BASE_URL ?>/admin/purchases.php" class="sidebar-link active">
                <i class="fas fa-receipt"></i>
                <span class="hide-on-collapse">Manage Purchases</span>
            </a>
        </nav>

        <div class="profile-section mt-auto p-3">
            <div class="d-flex align-items-center mb-3">
                <div class="profile-avatar"><?= strtoupper(substr($user['name'], 0, 1)) ?></div>
                <div class="ms-3 profile-info hide-on-collapse">
                    <h6 class="text-white mb-0"><?= htmlspecialchars($user['name']) ?></h6>
                    <small class="text-warning text-capitalize"><?= htmlspecialchars($user['role']) ?></small>
                </div>
            </div>
            <a href="<?= BASE_URL ?>/logout.php" class="btn btn-outline-warning w-100 btn-sm">
                <i class="fas fa-sign-out-alt"></i>
                <span class="hide-on-collapse">Logout</span>
            </a>
        </div>
    </aside>


    <!-- MAIN -->
    <main class="dashboard-content">

        <header class="dashboard-header mb-4">
            <h2 class="text-warning fw-bold mb-1">Purchases Management</h2>
            <p class="text-white-50 mb-0">All transactions in the system.</p>
        </header>

        <?php if ($success): ?>
            <div class="alert alert-success">
                <i class="fas fa-check-circle"></i> <?= htmlspecialchars($success) ?>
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

        <!-- STAT CARDS -->
        <div class="row g-4 mb-4">
            <div class="col-md-6">
                <div class="stat-card">
                    <div class="stat-icon"><i class="fas fa-receipt"></i></div>
                    <div>
                        <div class="stat-value"><?= $totalCount ?></div>
                        <div class="stat-label">Total purchases</div>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="stat-card">
                    <div class="stat-icon"><i class="fas fa-coins"></i></div>
                    <div>
                        <div class="stat-value">€<?= number_format($totalRevenue, 2) ?></div>
                        <div class="stat-label">Total revenue (paid)</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="dashboard-panel">
            <h4 class="text-warning fw-bold mb-3">
                <i class="fas fa-list"></i> All Transactions
            </h4>

            <div class="table-responsive">
                <table class="table table-dark mb-0">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Client</th>
                            <th>Product</th>
                            <th>Amount</th>
                            <th>Status</th>
                            <th>Reference</th>
                            <th>Date</th>
                            <th class="text-end">Action</th>
                        </tr>
                    </thead>
                    <tbody>

                        <?php foreach ($allPurchases as $pu): ?>
                            <tr>
                                <td>#<?= (int) $pu['id'] ?></td>
                                <td>
                                    <?= htmlspecialchars($pu['user_name']) ?>
                                    <br>
                                    <small class="text-white-50"><?= htmlspecialchars($pu['user_email']) ?></small>
                                </td>
                                <td><?= htmlspecialchars($pu['product_name']) ?></td>
                                <td>€<?= number_format((float) $pu['price_paid'], 2) ?></td>
                                <td>
                                    <span class="badge badge-status badge-<?= htmlspecialchars($pu['status']) ?>">
                                        <?= htmlspecialchars($pu['status']) ?>
                                    </span>
                                </td>
                                <td><small class="text-white-50"><?= htmlspecialchars($pu['payment_ref'] ?? '—') ?></small></td>
                                <td><?= date('d M Y, H:i', strtotime($pu['created_at'])) ?></td>
                                <td class="text-end">

                                    <?php if ($pu['status'] === 'paid'): ?>
                                        <form id="form-refund-purchase-<?= (int) $pu['id'] ?>" action="" method="post" class="d-inline">
                                            <input type="hidden" name="action"      value="refund">
                                            <input type="hidden" name="purchase_id" value="<?= (int) $pu['id'] ?>">
                                            <button type="button"
                                                    class="btn btn-sm btn-outline-warning"
                                                    title="Refund"
                                                    data-confirm-target="form-refund-purchase-<?= (int) $pu['id'] ?>"
                                                    data-confirm-title="Confirm Refund"
                                                    data-confirm-body="Refund purchase #<?= (int) $pu['id'] ?>? This action cannot be undone."
                                                    data-confirm-btn="Refund"
                                                    data-confirm-btn-class="btn-warning">
                                                <i class="fas fa-undo"></i>
                                            </button>
                                        </form>
                                    <?php else: ?>
                                        <span class="text-white-50 small">—</span>
                                    <?php endif; ?>

                                </td>
                            </tr>
                        <?php endforeach; ?>

                        <?php if (empty($allPurchases)): ?>
                            <tr>
                                <td colspan="8" class="text-center text-white-50">
                                    No purchases yet.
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

<?php include __DIR__ . '/../footer_dashboard.php' ?>
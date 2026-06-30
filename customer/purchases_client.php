<?php

require_once __DIR__ . '/../helpers/auth.php';
require_once __DIR__ . '/../classes/Purchase.php';

requireLogin();
$user = currentUser();

//recupero i miei acquisti
$myPurchases = Purchase::findByUserId($user['id']);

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
            <a href="<?= BASE_URL ?>/customer/bookings_client.php" class="sidebar-link">
                <i class="fas fa-calendar-check"></i>
                <span class="hide-on-collapse">Book a session</span>
            </a>
            <a href="<?= BASE_URL ?>/customer/purchases_client.php" class="sidebar-link active">
                <i class="fas fa-receipt"></i>
                <span class="hide-on-collapse">My purchases</span>
            </a>
            <a href="<?= BASE_URL ?>/ui/page/buyproject.php" class="sidebar-link">
                <i class="fas fa-box"></i>
                <span class="hide-on-collapse">Software</span>
            </a>

            <?php if ($user['role'] === 'admin'): ?>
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
                <a href="<?= BASE_URL ?>/admin/purchases.php" class="sidebar-link">
                    <i class="fas fa-receipt"></i>
                    <span class="hide-on-collapse">Manage Purchases</span>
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
            <a href="<?= BASE_URL ?>/logout.php" class="btn btn-outline-warning w-100 btn-sm">
                <i class="fas fa-sign-out-alt"></i>
                <span class="hide-on-collapse">Logout</span>
            </a>
        </div>
    </aside>


    <!-- MAIN -->
    <main class="dashboard-content">

        <header class="dashboard-header mb-4">
            <h2 class="text-warning fw-bold mb-1">My purchases</h2>
            <p class="text-white-50 mb-0">All the software you have bought.</p>
        </header>

        <div class="dashboard-panel">

            <div class="d-flex justify-content-between align-items-center mb-3">
                <h4 class="text-warning fw-bold mb-0">
                    <i class="fas fa-receipt"></i> History
                </h4>
                <span class="badge bg-warning text-dark">
                    <?= count($myPurchases) ?> total
                </span>
            </div>

            <div class="table-responsive">
                <table class="table table-dark mb-0">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Product</th>
                            <th>Price</th>
                            <th>Status</th>
                            <th>Reference</th>
                            <th>Date</th>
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
                                <td>€<?= number_format((float) $pu['price_paid'], 2) ?></td>
                                <td>
                                    <span class="badge badge-status badge-<?= htmlspecialchars($pu['status']) ?>">
                                        <?= htmlspecialchars($pu['status']) ?>
                                    </span>
                                </td>
                                <td><small class="text-white-50"><?= htmlspecialchars($pu['payment_ref'] ?? '—') ?></small></td>
                                <td><?= date('d M Y, H:i', strtotime($pu['created_at'])) ?></td>
                            </tr>
                        <?php endforeach; ?>

                        <?php if (empty($myPurchases)): ?>
                            <tr>
                                <td colspan="6" class="text-center text-white-50">
                                    No purchases yet.
                                    <a href="<?= BASE_URL ?>/ui/page/buyproject.php" class="text-warning">Browse the software catalog</a>.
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
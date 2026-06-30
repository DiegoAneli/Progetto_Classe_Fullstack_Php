<?php

require_once __DIR__ . '/helpers/auth.php';
require_once __DIR__ . '/classes/Purchase.php';
require_once __DIR__ . '/classes/Booking.php';

requireLogin();

$user = currentUser();

$isAdmin = ($user['role'] === 'admin');

//---------- DATI CHART 1: spese / ricavi per prodotto
if ($isAdmin) {
    $chart1Rows       = Purchase::revenueByProduct();
    $chart1Title      = 'Revenue by product';
    $chart1ValueField = 'total_revenue';
} else {
    $chart1Rows       = Purchase::spendingByProductForUser($user['id']);
    $chart1Title      = 'My purchases by product';
    $chart1ValueField = 'total_spent';
}

$chart1Labels = array_map(fn($r) => $r['product_name'], $chart1Rows);
$chart1Values = array_map(fn($r) => (float) $r[$chart1ValueField], $chart1Rows);

//---------- DATI CHART 2: bookings ultimi 6 mesi
$chart2Data = $isAdmin
    ? Booking::countLast6Months(null)
    : Booking::countLast6Months($user['id']);

$chart2Labels = array_map(
    fn($monthKey) => date('M Y', strtotime($monthKey . '-01')),
    array_keys($chart2Data)
);
$chart2Values = array_values($chart2Data);

$chart2Title = $isAdmin
    ? 'Bookings handled per month'
    : 'My bookings per month';

//---------- DATI STAT CARD: globali per admin, personali per client
if ($isAdmin) {
    $totalBookings  = Booking::countAll();
    $totalPurchases = Purchase::countAll();
} else {
    $totalBookings  = Booking::countByUserId($user['id']);
    $totalPurchases = Purchase::countByUserId($user['id']);
}

//---------- TABELLA RECENT BOOKINGS
if ($isAdmin) {
    $recentBookings = Booking::findRecent(5);
} else {
    $recentBookings = array_slice(Booking::findByUserId($user['id']), 0, 5);
}

include 'header_dashboard.php';
?>

<!--Header dashboard-->
    <div class="dashboard-wrapper">

    <!-- SIDEBAR -->
    <aside class="sidebar" id="sidebar">
        <button class="toggle-btn" onclick="toggleSidebar()" aria-label="Toggle sidebar">
            <i class="fas fa-chevron-left"></i>
        </button>

        <div class="sidebar-brand p-4">
            <a href="index.php" class="text-decoration-none">
                <h4 class="logo-text fw-bold mb-0">
                    <i class="fas fa-gem"></i>
                    <span class="hide-on-collapse">Linus Torvalds</span>
                </h4>
                <p class="text-muted small mb-0 hide-on-collapse">Dashboard</p>
            </a>
        </div>

        <nav class="sidebar-nav">
            <a href="dashboard.php" class="sidebar-link active">
                <i class="fas fa-home"></i>
                <span class="hide-on-collapse">Dashboard</span>
            </a>


            <?php if ($user['role'] !== 'admin'): ?>
                <a href="<?= BASE_URL ?>/customer/bookings_client.php" class="sidebar-link">
                    <i class="fas fa-calendar-check"></i>
                    <span class="hide-on-collapse">Book a session</span>
                </a>
                <a href="<?= BASE_URL ?>/ui/page/buyproject.php" class="sidebar-link">
                    <i class="fas fa-box"></i>
                    <span class="hide-on-collapse">Software</span>
                </a>
            <?php endif; ?>

            <div class="sidebar-divider hide-on-collapse"></div>

            <a href="<?= BASE_URL ?>/customer/bookings_client.php" class="sidebar-link">
                    <i class="fas fa-user-shield"></i>
                    <span class="hide-on-collapse">Manage Bookings</span>
            </a>
            <a href="<?= BASE_URL ?>/customer/purchases_client.php" class="sidebar-link">
                    <i class="fas fa-user-shield"></i>
                    <span class="hide-on-collapse">Manage my Purchases</span>
            </a>

            <?php if ($user['role'] === 'admin'): ?>

                <!--
                <a href="admin.php" class="sidebar-link">
                    <i class="fas fa-user-shield"></i>
                    <span class="hide-on-collapse">Admin Panel</span>
                </a>-->
                <a href="<?= BASE_URL ?>/admin/users.php" class="sidebar-link">
                    <i class="fas fa-user-shield"></i>
                    <span class="hide-on-collapse">Manage Customers</span>
                </a>
                <a href="<?= BASE_URL ?>/admin/products.php" class="sidebar-link">
                    <i class="fas fa-user-shield"></i>
                    <span class="hide-on-collapse">Manage Products</span>
                </a>
                <a href="<?= BASE_URL ?>/admin/bookings.php" class="sidebar-link">
                    <i class="fas fa-user-shield"></i>
                    <span class="hide-on-collapse">Manage Bookings</span>
                </a>
                 <a href="<?= BASE_URL ?>/admin/purchases.php" class="sidebar-link">
                    <i class="fas fa-user-shield"></i>
                    <span class="hide-on-collapse">Manage Purchases</span>
                </a>
            <?php endif; ?>
        </nav>

        <div class="profile-section mt-auto p-3">
            <div class="d-flex align-items-center mb-3">
                <div class="profile-avatar">
                    <?= strtoupper(substr($user['name'], 0, 1)) ?>
                </div>
                <div class="ms-3 profile-info hide-on-collapse">
                    <h6 class="text-white mb-0">
                        <?= htmlspecialchars($user['name']) ?>
                    </h6>
                    <small class="text-warning text-capitalize">
                        <?= htmlspecialchars($user['role']) ?>
                    </small>
                </div>
            </div>
            <a href="logout.php" class="btn btn-outline-warning w-100 btn-sm">
                <i class="fas fa-sign-out-alt"></i>
                <span class="hide-on-collapse">Logout</span>
            </a>
        </div>
    </aside>

    <!-- MAIN CONTENT -->
    <main class="dashboard-content">

        <header class="dashboard-header mb-4">
            <h2 class="text-warning fw-bold mb-1">
                Welcome back, <?= htmlspecialchars($user['name']) ?>!
            </h2>
            <p class="text-white-50 mb-0">Here's what's happening with your account.</p>
        </header>

        <!-- STATS CARDS -->
        <div class="row g-4 mb-4">
            <div class="col-md-6 col-xl-3">
                <div class="stat-card">
                    <div class="stat-icon"><i class="fas fa-calendar-check"></i></div>
                    <div>
                        <div class="stat-value"><?= $totalBookings ?></div>
                        <div class="stat-label">
                            <?= $isAdmin ? 'Total bookings (all)' : 'My bookings' ?>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-xl-3">
                <div class="stat-card">
                    <div class="stat-icon"><i class="fas fa-box"></i></div>
                    <div>
                        <div class="stat-value"><?= $totalPurchases ?></div>
                        <div class="stat-label">
                            <?= $isAdmin ? 'Total purchases (all)' : 'My purchases' ?>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-xl-3">
                <div class="stat-card">
                    <div class="stat-icon"><i class="fas fa-user-clock"></i></div>
                    <div>
                        <div class="stat-value text-capitalize"><?= htmlspecialchars($user['role']) ?></div>
                        <div class="stat-label">Account type</div>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-xl-3">
                <div class="stat-card">
                    <div class="stat-icon"><i class="fas fa-id-badge"></i></div>
                    <div>
                        <div class="stat-value">#<?= (int) $user['id'] ?></div>
                        <div class="stat-label">User ID</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- RECENT BOOKINGS -->
        <div class="dashboard-panel">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h4 class="text-warning fw-bold mb-0">
                    <i class="fas fa-history"></i>
                    <?= $isAdmin ? 'Recent bookings (all users)' : 'My recent bookings' ?>
                </h4>
                <?php if (!$isAdmin): ?>
                    <a href="<?= BASE_URL ?>/customer/bookings_client.php" class="btn btn-outline-warning btn-sm">
                        <i class="fas fa-plus"></i> New booking
                    </a>
                <?php else: ?>
                    <a href="<?= BASE_URL ?>/admin/bookings.php" class="btn btn-outline-warning btn-sm">
                        <i class="fas fa-cog"></i> Manage all
                    </a>
                <?php endif; ?>
            </div>

            <div class="table-responsive">
                <table class="table table-dark table-hover mb-0">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <?php if ($isAdmin): ?>
                                <th>Client</th>
                            <?php endif; ?>
                            <th>Session</th>
                            <th>Date</th>
                            <th>Status</th>
                            <th>Admin note</th>
                        </tr>
                    </thead>
                    <tbody>

                        <?php foreach ($recentBookings as $b): ?>
                            <tr>
                                <td>#<?= (int) $b['id'] ?></td>

                                <?php if ($isAdmin): ?>
                                    <td>
                                        <?= htmlspecialchars($b['user_name']) ?>
                                        <br>
                                        <small class="text-white-50"><?= htmlspecialchars($b['user_email']) ?></small>
                                    </td>
                                <?php endif; ?>

                                <td>Mentoring session</td>

                                <td>
                                    <?= date('d M Y', strtotime($b['scheduled_date'])) ?>,
                                    <?= substr($b['scheduled_time'], 0, 5) ?>
                                </td>

                                <td>
                                    <span class="badge badge-status badge-<?= htmlspecialchars($b['status']) ?>">
                                        <?= htmlspecialchars($b['status']) ?>
                                    </span>
                                </td>

                                <td>
                                    <?php if (!empty($b['admin_note'])): ?>
                                        <small class="text-white-50"><?= htmlspecialchars($b['admin_note']) ?></small>
                                    <?php else: ?>
                                        <small class="text-white-50">—</small>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>

                        <?php if (empty($recentBookings)): ?>
                            <tr>
                                <td colspan="<?= $isAdmin ? 6 : 5 ?>" class="text-center text-white-50 py-4">
                                    <?php if ($isAdmin): ?>
                                        No bookings in the system yet.
                                    <?php else: ?>
                                        No bookings yet.
                                        <a href="<?= BASE_URL ?>/customer/bookings_client.php" class="text-warning text-decoration-none">
                                            Book your first session
                                        </a>.
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endif; ?>

                    </tbody>
                </table>
            </div>
        </div>


        <!-- CHARTS -->
        <div class="row g-4 mt-2">

            <!-- CHART 1: spese/ricavi per prodotto -->
            <div class="col-lg-6">
                <div class="dashboard-panel">
                    <h4 class="text-warning fw-bold mb-3">
                        <i class="fas fa-chart-bar"></i> <?= htmlspecialchars($chart1Title) ?>
                    </h4>
                    <div style="height: 320px;">
                        <canvas id="chart1"></canvas>
                    </div>
                    <?php if (empty($chart1Rows)): ?>
                        <p class="text-white-50 text-center mt-3 mb-0">
                            <small>No data yet. <?= $isAdmin ? 'No purchases recorded.' : 'You haven\'t bought anything yet.' ?></small>
                        </p>
                    <?php endif; ?>
                </div>
            </div>

            <!-- CHART 2: bookings per mese -->
            <div class="col-lg-6">
                <div class="dashboard-panel">
                    <h4 class="text-warning fw-bold mb-3">
                        <i class="fas fa-chart-line"></i> <?= htmlspecialchars($chart2Title) ?>
                    </h4>
                    <div style="height: 320px;">
                        <canvas id="chart2"></canvas>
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

<script>
document.addEventListener('DOMContentLoaded', function () {

    //palette del tema
    const themeYellow      = 'rgba(255, 193, 7, 0.7)';
    const themeYellowSolid = 'rgba(255, 193, 7, 1)';

    //opzioni comuni per dark theme
    const darkOpts = {
        plugins: {
            legend: { labels: { color: '#fff' } },
            tooltip: { titleColor: '#fff', bodyColor: '#fff' }
        },
        scales: {
            x: {
                ticks: { color: '#fff' },
                grid: { color: 'rgba(255,255,255,0.1)' }
            },
            y: {
                ticks: { color: '#fff' },
                grid: { color: 'rgba(255,255,255,0.1)' },
                beginAtZero: true
            }
        },
        maintainAspectRatio: false,
        responsive: true
    };


    //---------- CHART 1: bar chart (€ per prodotto)
    new Chart(document.getElementById('chart1'), {
        type: 'bar',
        data: {
            labels: <?= json_encode($chart1Labels) ?>,
            datasets: [{
                label: '€',
                data: <?= json_encode($chart1Values) ?>,
                backgroundColor: themeYellow,
                borderColor: themeYellowSolid,
                borderWidth: 1
            }]
        },
        options: {
            ...darkOpts,
            plugins: {
                ...darkOpts.plugins,
                legend: { display: false },
                tooltip: {
                    callbacks: {
                        label: function (context) {
                            return '€ ' + Number(context.parsed.y).toFixed(2);
                        }
                    }
                }
            },
            scales: {
                ...darkOpts.scales,
                y: {
                    ...darkOpts.scales.y,
                    ticks: {
                        color: '#fff',
                        callback: function (value) {
                            return '€ ' + value;
                        }
                    }
                }
            }
        }
    });


    //---------- CHART 2: line chart (bookings per mese)
    new Chart(document.getElementById('chart2'), {
        type: 'line',
        data: {
            labels: <?= json_encode($chart2Labels) ?>,
            datasets: [{
                label: 'Bookings',
                data: <?= json_encode($chart2Values) ?>,
                borderColor: themeYellowSolid,
                backgroundColor: themeYellow,
                tension: 0.3,
                fill: true,
                pointRadius: 4,
                pointBackgroundColor: themeYellowSolid
            }]
        },
        options: {
            ...darkOpts,
            plugins: {
                ...darkOpts.plugins,
                legend: { display: false }
            },
            scales: {
                ...darkOpts.scales,
                y: {
                    ...darkOpts.scales.y,
                    ticks: {
                        color: '#fff',
                        stepSize: 1,
                        precision: 0
                    }
                }
            }
        }
    });

});
</script>

<?php include 'footer_dashboard.php' ?>

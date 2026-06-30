<?php
declare(strict_types=1);

use App\Models\Purchase;
use App\Models\Booking;

requireLogin();

$user    = currentUser();
$isAdmin = ($user['role'] === 'admin');

if ($isAdmin) {
    $chart1Rows       = Purchase::revenueByProduct();
    $chart1Title      = 'Fatturato per prodotto';
    $chart1ValueField = 'total_revenue';
} else {
    $chart1Rows       = Purchase::spendingByProductForUser($user['id']);
    $chart1Title      = 'I miei acquisti per prodotto';
    $chart1ValueField = 'total_spent';
}

$chart1Labels = array_map(fn($r) => $r['product_name'], $chart1Rows);
$chart1Values = array_map(fn($r) => (float) $r[$chart1ValueField], $chart1Rows);

$chart2Data = $isAdmin
    ? Booking::countLast6Months(null)
    : Booking::countLast6Months($user['id']);

$mesiIt = ['01'=>'Gen','02'=>'Feb','03'=>'Mar','04'=>'Apr','05'=>'Mag','06'=>'Giu',
           '07'=>'Lug','08'=>'Ago','09'=>'Set','10'=>'Ott','11'=>'Nov','12'=>'Dic'];
$chart2Labels = array_map(
    function ($monthKey) use ($mesiIt) {
        [$y, $m] = explode('-', $monthKey);
        return ($mesiIt[$m] ?? $m) . ' ' . $y;
    },
    array_keys($chart2Data)
);
$chart2Values = array_values($chart2Data);

$chart2Title = $isAdmin
    ? 'Prenotazioni gestite per mese'
    : 'Le mie prenotazioni per mese';

$statusLabels = [
    'pending'   => 'In attesa',
    'accepted'  => 'Confermata',
    'completed' => 'Completata',
    'rejected'  => 'Rifiutata',
    'cancelled' => 'Annullata',
];

if ($isAdmin) {
    $totalBookings  = Booking::countAll();
    $totalPurchases = Purchase::countAll();
} else {
    $totalBookings  = Booking::countByUserId($user['id']);
    $totalPurchases = Purchase::countByUserId($user['id']);
}

if ($isAdmin) {
    $recentBookings = Booking::findRecent(5);
} else {
    $recentBookings = array_slice(Booking::findByUserId($user['id']), 0, 5);
}

include __DIR__ . '/../../header_dashboard.php';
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
            <a href="<?= BASE_URL ?>/dashboard" class="sidebar-link active">
                <i class="fas fa-home"></i>
                <span class="hide-on-collapse">Dashboard</span>
            </a>

            <?php if ($user['role'] !== 'admin'): ?>
                <a href="<?= BASE_URL ?>/customer/bookings" class="sidebar-link">
                    <i class="fas fa-calendar-check"></i>
                    <span class="hide-on-collapse">Prenota sessione</span>
                </a>
                <a href="<?= BASE_URL ?>/buyproject" class="sidebar-link">
                    <i class="fas fa-box"></i>
                    <span class="hide-on-collapse">Software</span>
                </a>
            <?php endif; ?>

            <div class="sidebar-divider hide-on-collapse"></div>

            <a href="<?= BASE_URL ?>/customer/bookings" class="sidebar-link">
                <i class="fas fa-calendar-alt"></i>
                <span class="hide-on-collapse">Prenotazioni</span>
            </a>
            <a href="<?= BASE_URL ?>/customer/purchases" class="sidebar-link">
                <i class="fas fa-receipt"></i>
                <span class="hide-on-collapse">I miei acquisti</span>
            </a>

            <?php if ($user['role'] === 'admin'): ?>
                <a href="<?= BASE_URL ?>/admin/users" class="sidebar-link">
                    <i class="fas fa-user-shield"></i>
                    <span class="hide-on-collapse">Utenti</span>
                </a>
                <a href="<?= BASE_URL ?>/admin/products" class="sidebar-link">
                    <i class="fas fa-box"></i>
                    <span class="hide-on-collapse">Prodotti</span>
                </a>
                <a href="<?= BASE_URL ?>/admin/bookings" class="sidebar-link">
                    <i class="fas fa-calendar-alt"></i>
                    <span class="hide-on-collapse">Prenotazioni</span>
                </a>
                <a href="<?= BASE_URL ?>/admin/purchases" class="sidebar-link">
                    <i class="fas fa-receipt"></i>
                    <span class="hide-on-collapse">Acquisti</span>
                </a>
            <?php endif; ?>
        </nav>

        <div class="profile-section mt-auto p-3">
            <div class="d-flex align-items-center mb-3">
                <div class="profile-avatar">
                    <?= strtoupper(substr($user['name'], 0, 1)) ?>
                </div>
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
            <h2 class="text-warning fw-bold mb-1">
                Bentornato, <?= htmlspecialchars($user['name']) ?>!
            </h2>
            <p class="text-white-50 mb-0">Ecco una panoramica del tuo account.</p>
        </header>

        <!-- STATS CARDS -->
        <div class="row g-4 mb-4">
            <div class="col-md-6 col-xl-3">
                <div class="stat-card">
                    <div class="stat-icon"><i class="fas fa-calendar-check"></i></div>
                    <div>
                        <div class="stat-value"><?= $totalBookings ?></div>
                        <div class="stat-label">
                            <?= $isAdmin ? 'Prenotazioni totali' : 'Le mie prenotazioni' ?>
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
                            <?= $isAdmin ? 'Acquisti totali' : 'I miei acquisti' ?>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-xl-3">
                <div class="stat-card">
                    <div class="stat-icon"><i class="fas fa-user-clock"></i></div>
                    <div>
                        <div class="stat-value text-capitalize"><?= htmlspecialchars($user['role']) ?></div>
                        <div class="stat-label">Tipo account</div>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-xl-3">
                <div class="stat-card">
                    <div class="stat-icon"><i class="fas fa-id-badge"></i></div>
                    <div>
                        <div class="stat-value">#<?= (int) $user['id'] ?></div>
                        <div class="stat-label">ID utente</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- PRENOTAZIONI RECENTI -->
        <div class="dashboard-panel">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h4 class="text-warning fw-bold mb-0">
                    <i class="fas fa-history"></i>
                    <?= $isAdmin ? 'Prenotazioni recenti (tutti gli utenti)' : 'Le mie prenotazioni recenti' ?>
                </h4>
                <?php if (!$isAdmin): ?>
                    <a href="<?= BASE_URL ?>/customer/bookings" class="btn btn-outline-warning btn-sm">
                        <i class="fas fa-plus"></i> Nuova prenotazione
                    </a>
                <?php else: ?>
                    <a href="<?= BASE_URL ?>/admin/bookings" class="btn btn-outline-warning btn-sm">
                        <i class="fas fa-cog"></i> Gestisci tutte
                    </a>
                <?php endif; ?>
            </div>

            <div class="table-responsive">
                <table class="table table-dark table-hover mb-0">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <?php if ($isAdmin): ?><th>Cliente</th><?php endif; ?>
                            <th>Sessione</th>
                            <th>Data</th>
                            <th>Stato</th>
                            <th>Nota admin</th>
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

                                <td>Sessione di mentoring</td>

                                <td>
                                    <?= date('d/m/Y', strtotime($b['scheduled_date'])) ?>,
                                    <?= substr($b['scheduled_time'], 0, 5) ?>
                                </td>

                                <td>
                                    <span class="badge badge-status badge-<?= htmlspecialchars($b['status']) ?>">
                                        <?= htmlspecialchars($statusLabels[$b['status']] ?? $b['status']) ?>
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
                                        Nessuna prenotazione nel sistema.
                                    <?php else: ?>
                                        Nessuna prenotazione ancora.
                                        <a href="<?= BASE_URL ?>/customer/bookings" class="text-warning text-decoration-none">
                                            Prenota la tua prima sessione
                                        </a>.
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endif; ?>

                    </tbody>
                </table>
            </div>
        </div>

        <!-- GRAFICI -->
        <div class="row g-4 mt-2">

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
                            <small>Nessun dato. <?= $isAdmin ? 'Nessun acquisto registrato.' : 'Non hai ancora acquistato nulla.' ?></small>
                        </p>
                    <?php endif; ?>
                </div>
            </div>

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

    const themeYellow      = 'rgba(255, 193, 7, 0.7)';
    const themeYellowSolid = 'rgba(255, 193, 7, 1)';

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

<?php include __DIR__ . '/../../footer_dashboard.php'; ?>

<?php

require_once __DIR__ . '/../helpers/auth.php'; // path aggiornato dopo riorganizzazione cartelle
require_once __DIR__ . '/../classes/User.php';
require_once __DIR__ . '/../classes/Booking.php';

//verifica che sono admin -> funzione
requireAdmin(); //in questo modo accede a questa pagina solamente chi ha ruolo admin
$user = currentUser(); // mi dice chi sono se admin o client

//salvo errori o success
$errors  = [];
$success = '';


//---------------------------------------------------ACCEPT / REJECT / COMPLETE-------------------------

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'update_status') {

    //prendiamo l'ID della booking da modificare
    $bookingId = (int) ($_POST['booking_id'] ?? 0);
    $newStatus = $_POST['new_status'] ?? '';

    //la nota admin (opzionale) — se vuota la salviamo come NULL
    $adminNote = trim($_POST['admin_note'] ?? '') ?: null;

    if (Booking::updateStatus($bookingId, $newStatus, $adminNote)) {
        $success = "Booking updated to '{$newStatus}'.";
    } else {
        $errors[] = "Failed to update booking.";
    }
}


//---------------------------------------------------DELETE BOOKING-------------------------------------

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'delete') {

    //prendiamo il target ID
    $targetId = (int) ($_POST['booking_id'] ?? 0);

    if (Booking::deleteBooking($targetId)) {
        $success = "Booking deleted!";
    } else {
        $errors[] = "Failed to delete booking.";
    }
}


//recupero tutte le booking
$allBookings = Booking::findAll();

//conteggi per le card in alto
$countPending  = Booking::countByStatus('pending');
$countAccepted = Booking::countByStatus('accepted');
$countRejected = Booking::countByStatus('rejected');

//header dashboard
include __DIR__ . '/../header_dashboard.php'; // path aggiornato dopo riorganizzazione cartelle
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

            <a href="<?= BASE_URL ?>/admin/bookings.php" class="sidebar-link active">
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
            <a href="<?= BASE_URL ?>/logout.php" class="btn btn-outline-warning w-100 btn-sm">
                <i class="fas fa-sign-out-alt"></i>
                <span class="hide-on-collapse">Logout</span>
            </a>
        </div>
    </aside>


    <!-- MAIN CONTENT -->
    <main class="dashboard-content">

        <header class="dashboard-header mb-4">
            <h2 class="text-warning fw-bold mb-1">Booking Management</h2>
            <p class="text-white-50 mb-0">Review and respond to mentoring session requests.</p>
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

            <div class="col-md-4">
                <div class="stat-card">
                    <div class="stat-icon"><i class="fas fa-hourglass-half"></i></div>
                    <div>
                        <div class="stat-value"><?= $countPending ?></div>
                        <div class="stat-label">Pending request</div>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="stat-card">
                    <div class="stat-icon"><i class="fas fa-check"></i></div>
                    <div>
                        <div class="stat-value"><?= $countAccepted ?></div>
                        <div class="stat-label">Accepted</div>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="stat-card">
                    <div class="stat-icon"><i class="fas fa-ban"></i></div>
                    <div>
                        <div class="stat-value"><?= $countRejected ?></div>
                        <div class="stat-label">Rejected</div>
                    </div>
                </div>
            </div>

        </div>


        <!-- TABELLA TUTTE LE BOOKING -->
        <div class="dashboard-panel">

            <div class="d-flex justify-content-between align-items-center mb-3">
                <h4 class="text-warning fw-bold mb-0">
                    <i class="fas fa-calendar-alt"></i> All Bookings
                </h4>
                <span class="badge bg-warning text-dark">
                    <?= count($allBookings) ?> total
                </span>
            </div>

            <div class="table-responsive">

                <table class="table table-dark mb-0">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Client</th>
                            <th>Date</th>
                            <th>Time</th>
                            <th>Notes</th>
                            <th>Status</th>
                            <th>Created at</th>
                            <th class="text-end">Action</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php foreach ($allBookings as $b): ?>

                            <tr>
                                <td>#<?= (int) $b['id'] ?></td>

                                <td>
                                    <?= htmlspecialchars($b['user_name']) ?>
                                    <br>
                                    <small class="text-white-50"><?= htmlspecialchars($b['user_email']) ?></small>
                                </td>

                                <td><?= date('d M Y', strtotime($b['scheduled_date'])) ?></td>
                                <td><?= substr($b['scheduled_time'], 0, 5) ?></td>

                                <td>
                                    <?php if (!empty($b['notes'])): ?>
                                        <small><?= htmlspecialchars($b['notes']) ?></small>
                                    <?php else: ?>
                                        <small class="text-white-50">—</small>
                                    <?php endif; ?>
                                </td>

                                <td>
                                    <span class="badge badge-status badge-<?= htmlspecialchars($b['status']) ?>">
                                        <?= htmlspecialchars($b['status']) ?>
                                    </span>
                                    <?php if (!empty($b['admin_note'])): ?>
                                        <br><small class="text-white-50">"<?= htmlspecialchars($b['admin_note']) ?>"</small>
                                    <?php endif; ?>
                                </td>

                                <td><?= date('d M Y', strtotime($b['created_at'])) ?></td>

                                <td class="text-end">

                                    <!-- ACCEPT (solo se ancora pending) -->
                                    <?php if ($b['status'] === 'pending'): ?>
                                        <form action="" method="post" class="d-inline">
                                            <input type="hidden" name="action"     value="update_status">
                                            <input type="hidden" name="booking_id" value="<?= (int) $b['id'] ?>">
                                            <input type="hidden" name="new_status" value="accepted">
                                            <button type="submit"
                                                    class="btn btn-sm btn-outline-success"
                                                    title="Accept">
                                                <i class="fas fa-check"></i>
                                            </button>
                                        </form>

                                        <!-- REJECT (solo se ancora pending) -->
                                        <form action="" method="post" class="d-inline">
                                            <input type="hidden" name="action"     value="update_status">
                                            <input type="hidden" name="booking_id" value="<?= (int) $b['id'] ?>">
                                            <input type="hidden" name="new_status" value="rejected">
                                            <button type="submit"
                                                    class="btn btn-sm btn-outline-warning"
                                                    title="Reject">
                                                <i class="fas fa-times"></i>
                                            </button>
                                        </form>
                                    <?php endif; ?>

                                    <!-- COMPLETE (solo se accepted) -->
                                    <?php if ($b['status'] === 'accepted'): ?>
                                        <form action="" method="post" class="d-inline">
                                            <input type="hidden" name="action"     value="update_status">
                                            <input type="hidden" name="booking_id" value="<?= (int) $b['id'] ?>">
                                            <input type="hidden" name="new_status" value="completed">
                                            <button type="submit"
                                                    class="btn btn-sm btn-outline-info"
                                                    title="Mark as completed">
                                                <i class="fas fa-flag-checkered"></i>
                                            </button>
                                        </form>
                                    <?php endif; ?>

                                    <!-- DELETE (sempre disponibile per admin) -->
                                    <form id="form-delete-booking-<?= (int) $b['id'] ?>" action="" method="post" class="d-inline">
                                        <input type="hidden" name="action"     value="delete">
                                        <input type="hidden" name="booking_id" value="<?= (int) $b['id'] ?>">
                                        <button type="button"
                                                class="btn btn-sm btn-outline-danger"
                                                title="Delete booking"
                                                data-confirm-target="form-delete-booking-<?= (int) $b['id'] ?>"
                                                data-confirm-title="Delete Booking"
                                                data-confirm-body="Delete booking from <?= htmlspecialchars($b['user_name'], ENT_QUOTES) ?>? This cannot be undone."
                                                data-confirm-btn="Delete"
                                                data-confirm-btn-class="btn-danger">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>

                                </td>
                            </tr>

                        <?php endforeach; ?>

                        <?php if (empty($allBookings)): ?>
                            <tr>
                                <td colspan="8" class="text-center text-white-50">
                                    No bookings yet.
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
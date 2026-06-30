<?php

require_once __DIR__ . '/../helpers/auth.php'; // path aggiornato dopo riorganizzazione cartelle
require_once __DIR__ . '/../classes/Booking.php';

//chi può accedere: chiunque sia loggato (client o admin)
requireLogin();
$user = currentUser();

//salvo errori o success
$errors  = [];
$success = '';


//---------------------------------------------------CREA RICHIESTA-------------------------------------

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'create') {

    $date  = $_POST['scheduled_date'] ?? '';
    $time  = $_POST['scheduled_time'] ?? '';
    $notes = trim($_POST['notes'] ?? '');

    //---------- Validazione data
    if ($date === '') {
        $errors[] = 'Date is required.';
    } elseif ($date < date('Y-m-d')) {
        $errors[] = 'Date cannot be in the past.';
    }

    //---------- Validazione orario (deve essere uno della lista)
    if (!in_array($time, Booking::AVAILABLE_TIMES, true)) {
        $errors[] = 'Please select a valid time slot.';
    }

    //---------- Note opzionali, ma limitate in lunghezza
    if (strlen($notes) > 500) {
        $errors[] = 'Notes too long (max 500 characters).';
    }

    //creazione se nessun errore
    if (empty($errors)) {
        $newId = Booking::create($user['id'], $date, $time, $notes ?: null);
        if ($newId) {
            $success = "Request sent! The admin will review it soon.";
            $_POST = [];
        } else {
            $errors[] = "Something went wrong, please try again.";
        }
    }
}


//---------------------------------------------------CANCELLA RICHIESTA (solo pending, solo proprie)----

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'cancel') {

    $bookingId = (int) ($_POST['booking_id'] ?? 0);

    if (Booking::deleteIfOwnedAndPending($bookingId, $user['id'])) {
        $success = "Request cancelled.";
    } else {
        $errors[] = "Cannot cancel this request (already processed?).";
    }
}


//recupero le booking dell'utente loggato
$myBookings = Booking::findByUserId($user['id']);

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
            <a href="<?= BASE_URL ?>/customer/bookings_client.php" class="sidebar-link active">
                <i class="fas fa-calendar-check"></i>
                <span class="hide-on-collapse">Book a session</span>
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
            <a href="<?= BASE_URL ?>/logout.php" class="btn btn-outline-warning w-100 btn-sm">
                <i class="fas fa-sign-out-alt"></i>
                <span class="hide-on-collapse">Logout</span>
            </a>
        </div>
    </aside>


    <!-- MAIN -->
    <main class="dashboard-content">

        <header class="dashboard-header mb-4">
            <h2 class="text-warning fw-bold mb-1">Book a mentoring session</h2>
            <p class="text-white-50 mb-0">Pick a date and time, the admin will confirm your request.</p>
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


        <div class="row g-4">

            <!-- FORM NUOVA RICHIESTA -->
            <div class="col-lg-4">
                <div class="dashboard-panel">
                    <h4 class="text-warning fw-bold mb-3">
                        <i class="fas fa-plus"></i> New request
                    </h4>

                    <form action="" method="post">

                        <input type="hidden" name="action" value="create">

                        <div class="mb-3">
                            <label for="scheduled_date" class="form-label text-white">Date</label>
                            <input type="date"
                                   class="form-control"
                                   id="scheduled_date"
                                   name="scheduled_date"
                                   min="<?= date('Y-m-d') ?>"
                                   value="<?= htmlspecialchars($_POST['scheduled_date'] ?? '') ?>"
                                   required>
                        </div>

                        <div class="mb-3">
                            <label for="scheduled_time" class="form-label text-white">Time</label>
                            <select class="form-select"
                                    id="scheduled_time"
                                    name="scheduled_time"
                                    required>
                                <option value="">-- choose a slot --</option>
                                <?php foreach (Booking::AVAILABLE_TIMES as $slot): ?>
                                    <option value="<?= $slot ?>"
                                        <?= ($_POST['scheduled_time'] ?? '') === $slot ? 'selected' : '' ?>>
                                        <?= $slot ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="mb-4">
                            <label for="notes" class="form-label text-white">
                                Notes <small class="text-white-50">(optional)</small>
                            </label>
                            <textarea class="form-control"
                                      id="notes"
                                      name="notes"
                                      rows="3"
                                      maxlength="500"
                                      placeholder="Topics you want to cover..."><?= htmlspecialchars($_POST['notes'] ?? '') ?></textarea>
                        </div>

                        <button type="submit" class="btn btn-warning w-100">
                            <i class="fas fa-paper-plane"></i> Send request
                        </button>

                    </form>
                </div>
            </div>


            <!-- LISTA MIE RICHIESTE -->
            <div class="col-lg-8">
                <div class="dashboard-panel">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h4 class="text-warning fw-bold mb-0">
                            <i class="fas fa-history"></i> My requests
                        </h4>
                        <span class="badge bg-warning text-dark">
                            <?= count($myBookings) ?> total
                        </span>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-dark mb-0">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Date</th>
                                    <th>Time</th>
                                    <th>Notes</th>
                                    <th>Status</th>
                                    <th>Admin note</th>
                                    <th class="text-end">Action</th>
                                </tr>
                            </thead>
                            <tbody>

                                <?php foreach ($myBookings as $b): ?>
                                    <tr>
                                        <td>#<?= (int) $b['id'] ?></td>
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
                                        </td>
                                        <td>
                                            <?php if (!empty($b['admin_note'])): ?>
                                                <small class="text-white-50">
                                                    <?= htmlspecialchars($b['admin_note']) ?>
                                                </small>
                                            <?php else: ?>
                                                <small class="text-white-50">—</small>
                                            <?php endif; ?>
                                        </td>
                                        <td class="text-end">

                                            <!-- Solo se è ancora pending il cliente può cancellare -->
                                            <?php if ($b['status'] === 'pending'): ?>
                                                <form id="form-cancel-booking-<?= (int) $b['id'] ?>" action="" method="post" class="d-inline">
                                                    <input type="hidden" name="action"     value="cancel">
                                                    <input type="hidden" name="booking_id" value="<?= (int) $b['id'] ?>">
                                                    <button type="button"
                                                            class="btn btn-sm btn-outline-danger"
                                                            title="Cancel request"
                                                            data-confirm-target="form-cancel-booking-<?= (int) $b['id'] ?>"
                                                            data-confirm-title="Cancel Request"
                                                            data-confirm-body="Cancel this booking request?"
                                                            data-confirm-btn="Cancel Request"
                                                            data-confirm-btn-class="btn-danger">
                                                        <i class="fas fa-times"></i>
                                                    </button>
                                                </form>
                                            <?php else: ?>
                                                <span class="text-white-50 small">—</span>
                                            <?php endif; ?>

                                        </td>
                                    </tr>
                                <?php endforeach; ?>

                                <?php if (empty($myBookings)): ?>
                                    <tr>
                                        <td colspan="7" class="text-center text-white-50">
                                            No requests yet. Make your first one!
                                        </td>
                                    </tr>
                                <?php endif; ?>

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

<?php include __DIR__ . '/../footer_dashboard.php' ?>
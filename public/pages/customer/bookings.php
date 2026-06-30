<?php
declare(strict_types=1);

use App\Models\Booking;

requireLogin();
$user = currentUser();

$v       = \App\Validator::make([], []);
$errors  = [];
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'create') {
    $v = \App\Validator::make($_POST, [
        'scheduled_date' => 'required|date',
        'scheduled_time' => 'required|time',
        'notes'          => 'string|max:1000',
    ]);

    if ($v->passes()) {
        $date  = $_POST['scheduled_date'] ?? '';
        $time  = $_POST['scheduled_time'] ?? '';
        $notes = trim($_POST['notes'] ?? '');

        if ($date < date('Y-m-d')) {
            $errors[] = 'La data non può essere nel passato.';
        } elseif (!in_array($time, Booking::AVAILABLE_TIMES, true)) {
            $errors[] = 'Seleziona un orario disponibile valido.';
        } else {
            $newId = Booking::create($user['id'], $date, $time, $notes ?: null);
            if ($newId) {
                $success = "Richiesta inviata! L'amministratore la esaminerà a breve.";
                $_POST   = [];
                $v       = \App\Validator::make([], []);
            } else {
                $errors[] = 'Si è verificato un errore, riprova.';
            }
        }
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'cancel') {
    $bookingId = (int) ($_POST['booking_id'] ?? 0);
    if (Booking::deleteIfOwnedAndPending($bookingId, $user['id'])) {
        $success = "Request cancelled.";
    } else {
        $errors[] = "Cannot cancel this request (already processed?).";
    }
}

$myBookings = Booking::findByUserId($user['id']);

$statusLabels = [
    'pending'   => 'In attesa',
    'accepted'  => 'Confermata',
    'completed' => 'Completata',
    'rejected'  => 'Rifiutata',
    'cancelled' => 'Annullata',
];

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
            <a href="<?= BASE_URL ?>/customer/bookings" class="sidebar-link active">
                <i class="fas fa-calendar-check"></i>
                <span class="hide-on-collapse">Prenota sessione</span>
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


    <!-- MAIN -->
    <main class="dashboard-content">

        <header class="dashboard-header mb-4">
            <h2 class="text-warning fw-bold mb-1">Prenota una sessione di mentoring</h2>
            <p class="text-white-50 mb-0">Scegli data e orario, l'admin confermerà la tua richiesta.</p>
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
                        <i class="fas fa-plus"></i> Nuova richiesta
                    </h4>

                    <form action="" method="post">
                        <?= \App\Csrf::field() ?>
                        <input type="hidden" name="action" value="create">

                        <div class="mb-3">
                            <label for="scheduled_date" class="form-label text-white">Data</label>
                            <input type="date"
                                   class="form-control <?= field_invalid_class($v, 'scheduled_date') ?>"
                                   id="scheduled_date"
                                   name="scheduled_date"
                                   min="<?= date('Y-m-d') ?>"
                                   value="<?= old('scheduled_date') ?>"
                                   required>
                            <?= field_error($v, 'scheduled_date') ?>
                        </div>

                        <div class="mb-3">
                            <label for="scheduled_time" class="form-label text-white">Orario</label>
                            <select class="form-select <?= field_invalid_class($v, 'scheduled_time') ?>"
                                    id="scheduled_time" name="scheduled_time" required>
                                <option value="">-- scegli un orario --</option>
                                <?php foreach (Booking::AVAILABLE_TIMES as $slot): ?>
                                    <option value="<?= $slot ?>"
                                        <?= old('scheduled_time') === $slot ? 'selected' : '' ?>>
                                        <?= $slot ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <?= field_error($v, 'scheduled_time') ?>
                        </div>

                        <div class="mb-4">
                            <label for="notes" class="form-label text-white">
                                Note <small class="text-white-50">(opzionale)</small>
                            </label>
                            <textarea class="form-control <?= field_invalid_class($v, 'notes') ?>"
                                      id="notes"
                                      name="notes"
                                      rows="3"
                                      maxlength="1000"
                                      placeholder="Argomenti che vuoi trattare..."><?= old('notes') ?></textarea>
                            <?= field_error($v, 'notes') ?>
                        </div>

                        <button type="submit" class="btn btn-warning w-100">
                            <i class="fas fa-paper-plane"></i> Invia richiesta
                        </button>
                    </form>
                </div>
            </div>


            <!-- LISTA MIE RICHIESTE -->
            <div class="col-lg-8">
                <div class="dashboard-panel">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h4 class="text-warning fw-bold mb-0">
                            <i class="fas fa-history"></i> Le mie richieste
                        </h4>
                        <span class="badge bg-warning text-dark">
                            <?= count($myBookings) ?> totale
                        </span>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-dark mb-0">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Data</th>
                                    <th>Orario</th>
                                    <th>Note</th>
                                    <th>Stato</th>
                                    <th>Nota admin</th>
                                    <th class="text-end">Azione</th>
                                </tr>
                            </thead>
                            <tbody>

                                <?php foreach ($myBookings as $b): ?>
                                    <tr>
                                        <td>#<?= (int) $b['id'] ?></td>
                                        <td><?= date('d/m/Y', strtotime($b['scheduled_date'])) ?></td>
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
                                        <td class="text-end">
                                            <?php if ($b['status'] === 'pending'): ?>
                                                <form id="form-cancel-booking-<?= (int) $b['id'] ?>" action="" method="post" class="d-inline">
                                                    <?= \App\Csrf::field() ?>
                                                    <input type="hidden" name="action"     value="cancel">
                                                    <input type="hidden" name="booking_id" value="<?= (int) $b['id'] ?>">
                                                    <button type="button"
                                                            class="btn btn-sm btn-outline-danger"
                                                            title="Annulla richiesta"
                                                            data-confirm-target="form-cancel-booking-<?= (int) $b['id'] ?>"
                                                            data-confirm-title="Annullare la prenotazione?"
                                                            data-confirm-body="Vuoi davvero annullare questa prenotazione? L'azione non può essere annullata."
                                                            data-confirm-btn="Annulla prenotazione"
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
                                            Nessuna prenotazione ancora. Effettua la tua prima richiesta!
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

<?php include __DIR__ . '/../../../footer_dashboard.php'; ?>

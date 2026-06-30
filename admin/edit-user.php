<?php  

require_once __DIR__ . '/../helpers/auth.php'; // path aggiornato dopo riorganizzazione cartelle
require_once __DIR__ . '/../classes/User.php';

//verifica che sono admin -> funzione
requireAdmin();
$user = currentUser(); // mi dice chi sono se admin o client


$errors = [];
$success = '';

//recuperiamo l utente da modificare dall URL(?id=x)
$targetId = (int) ($_GET['id'] ?? 0);
$target = User::findById($targetId);

//se non esiste e stiamo modificando noi stessi torna alla lista
if (!$target){

    header('Location: users.php');
    exit;

}


//---------------------------------------------------GESTIONE FORM EDIT-------------------------------------


if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name  = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $role  = $_POST['role'] ?? 'client';

    //validazioni
    if ($name === '') {
        $errors[] = 'Name is required!';
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Invalid email address.';
    }
    if (!in_array($role, ['client', 'admin'], true)) {
        $errors[] = 'Invalid role.';
    }
    //non posso cambiare il MIO ruolo
    if ($targetId === $user['id'] && $role !== $user['role']) {
        $errors[] = "You can't change your own role.";
    }

    if (empty($errors)) {
        if (User::updateUser($targetId, $name, $email, $role)) {
            $success = 'User updated successfully.';
           
            $target = User::findById($targetId);

            header('Location: users.php');
            exit;
        } else {
            $errors[] = 'Email already used by another user.';
        }
    }
}




//---------------------------------------------------TOGGLE ROLE-------------------------------------


    if($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'toggle_role'){


        //prendiamo il target ID (cioè l id dell oggetto che varia)
        $tardgetId = (int) ($_POST['user_id'] ?? 0);
        $newRole = $_POST['new_role'] ?? '';

        if($tardgetId === $user['id']){

            $errors[] = "You can't change your role !";
        
        }elseif (User::updateRole($tardgetId, $newRole)){

            $success = "User deleted!";
        }else {

            $errors[] = "Failed delete user.";
        }
    }





    //header dashboard
    include __DIR__ . '/../header_dashboard.php'; // path aggiornato dopo riorganizzazione cartelle
?>

<!--Header dashboard-->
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

            <a href="bookings.php" class="sidebar-link">
                    <i class="fas fa-user-shield"></i>
                    <span class="hide-on-collapse">Manage Bookings</span>
                </a>

             <?php if ($user['role'] === 'admin'): ?>
                
               <a href="users.php" class="sidebar-link active">
                    <i class="fas fa-user-shield"></i>
                    <span class="hide-on-collapse">Manage Customers</span>
                </a>
                <a href="products.php" class="sidebar-link">
                    <i class="fas fa-user-shield"></i>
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
            
            <h2 class="text-warning fw-bold mb-1">
                Edit Customer #<?= (int) $target['id'] ?>
            </h2>
            <p class="text-white-50 mb-0">Update name, email or role.</p>
            <a href="users.php" class="text-warning text-decoration-none mb-2 mt-3 d-inline-block">
                <i class="fas fa-arrow-left"></i>Back to List
            </a>
        </header>
        
        <div class="row g-4">
            <div class="col-lg-6">
                <div class="dashboard-panel">
                    <h4 class="text-warning fw-bold mb-3">
                        <i class="fas fa-user"></i> Customer :
                    </h4>


                    <form action="" method="post">

                        

                        <div class="mb-3">
                            <label for="name" class="form-label text-white">Name</label>
                            <input 
                                    type="text"
                                    class="form-control"
                                    id="name"
                                    name="name"
                                    value="<?= htmlspecialchars($target['name']) ?>"
                                    required
                            >
                        </div>

                        <div class="mb-3">
                            <label for="email" class="form-label text-white">Email</label>
                            <input 
                                    type="email"
                                    class="form-control"
                                    id="email"
                                    name="email"
                                    value="<?= htmlspecialchars($target['email']) ?>"
                                    required
                            >
                        </div>

                        

                        <div class="mb-3">
                            <label for="role" class="form-label text-white">Role</label>
                            <select name="role" id="role" class="form-select"<?= $targetId === $user['id'] ? 'disabled' : '' ?>>

                                <option value="client" <?= ($target['role'] === 'client') ? 'selected' : '' ?>>Client</option>
                                <option value="admin"  <?= ($target['role'] === 'admin') ? 'selected' : '' ?>>Admin</option>

                                <?php if ($targetId === $user['id']): ?>

                                        <small class="text-warning">You can't change your Role</small>
                                        <input type="hidden" name="role" value="<?= htmlspecialchars($targe['role']) ?>">

                                <?php endif; ?>

                            </select>
                        </div>
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-warning w-100">
                                <i class="fas fa-save"></i>Save changes.
                            </button>

                            <a href="users.php" class="btn btn-outline-warning">Cancel</a>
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

<?php include __DIR__ . '/../footer_dashboard.php' ?> <?php // path aggiornato dopo riorganizzazione cartelle ?>


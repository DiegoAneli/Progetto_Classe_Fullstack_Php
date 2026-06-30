<?php  

require_once __DIR__ . '/../helpers/auth.php'; // path aggiornato dopo riorganizzazione cartelle
require_once __DIR__ . '/../classes/User.php';

//verifica che sono admin -> funzione
requireAdmin();
$user = currentUser(); // mi dice chi sono se admin o client


$errors = [];
$success = '';


//---------------------------------------------------GESTIONE FORM CREATE-------------------------------------

if($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'create'){

    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $role = $_POST['role'] ?? 'client';

    //---------------------------------------------Validazioni input
    if ($name === ''){

        $errors[] = 'Name is required!';
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        
        $errors[] = 'Invalid email address';
    } 

    if(strlen($password) < 8){

        $errors[] = 'Password must be 8 char!';
    }

    if(!in_array($role, ['client', 'admin'], true)){

        $errors[] = 'Invalid Role';
    }


    //se non ho l array di errors popolato, 
    //quindi non ho errori di validazione, procedo con la creazione di un nuovo utente

    if(empty($errors)){

        $newId = User::create($name, $email, $password, $role);

        if($newId === null){

            $errors[] = 'This email is already registered!';
        }else {

            $success = "User created successfully!";

            $_POST = [];
        }
    }

}


//---------------------------------------------------DELETE USER-------------------------------------


if($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'delete'){


    //prendiamo il target ID (cioè l id dell oggetto che varia)
    $tardgetId = (int) ($_POST['user_id'] ?? 0);

    if($tardgetId === $user['id']){

        $errors[] = "You can't delete yourself !";
    }elseif (User::deleteUser($tardgetId)){

        $success = "User deleted!";
    }else {

        $errors[] = "Failed delete user.";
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



    //recupero tutti gli users
    $users = User::findAll();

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
            

            <?php if ($user['role'] === 'admin'): ?>
                <div class="sidebar-divider hide-on-collapse"></div>
              
                
                <a href="bookings.php" class="sidebar-link">
                    <i class="fas fa-user-shield"></i>
                    <span class="hide-on-collapse">Manage Bookings</span>
                </a>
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
                Customer Management
            </h2>
            <p class="text-white-50 mb-0">Create a new Customer and manage existing account.</p>
        </header>
        
        <div class="row g-4">
            <div class="col-lg-4">
                <div class="dashboard-panel">
                    <h4 class="text-warning fw-bold mb-3">
                        <i class="fas fa-user-plus"></i> New Customer
                    </h4>


                    <form action="" method="post">

                        <input type="hidden" name="action" value="create">

                        <div class="mb-3">
                            <label for="name" class="form-label text-white">Name</label>
                            <input 
                                    type="text"
                                    class="form-control"
                                    id="name"
                                    name="name"
                                    value="<?= htmlspecialchars($_POST['name'] ?? '') ?>"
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
                                    value="<?= htmlspecialchars($_POST['email'] ?? '') ?>"
                                    required
                            >
                        </div>

                        <div class="mb-3">
                            <label for="password" class="form-label text-white">Password</label>
                            <input 
                                    type="password"
                                    class="form-control"
                                    id="password"
                                    name="password"
                                    minlength= "8"
                                    required
                            >
                        </div>

                        <div class="mb-3">
                            <label for="role" class="form-label text-white">Role</label>
                            <select name="role" id="role" class="form-select">
                                <option value="client" <?= ($_POST['role'] ?? 'client') === 'client' ? 'selected' : '' ?>>Client</option>
                                <option value="admin"  <?= ($_POST['role'] ?? 'client') === 'admin'  ? 'selected' : '' ?>>Admin</option>


                            </select>
                        </div>
                        
                        <button type="submit" class="btn btn-warning w-100">
                        <i class="fas fa-plus"></i>Create Customer
                        </button>

                    </form>

                </div>
            </div>

            <div class="col-lg-8">
                <div class="dashboard-panel">
                    <div class="d-flex justify-content-between align-items-center">
                        <h4 class="text-warning fw-bold">
                            <i class="fas fa-users"></i> All Customers
                        </h4>
                        <span class="badge bg-warning text-dark">
                        
                            <?= count($users) ?> total
                        
                        </span>
                    </div>

                    <div class="table-responsive">

                        <table class="table table-dark mb-0">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Role</th>
                                    <th>Joined</th>
                                    <th>Action</th>
                                </tr>
                            </thead>

                            <tbody>

                                <?php foreach($users as $u): ?>

                                    <tr>
                                        <td>#<?= (int) $u['id'] ?></td>

                                        <td>
                                            <?= htmlspecialchars($u['name']) ?>
                                            <!--Se siamo noi gli utenti in tabella colora di warning-->
                                            <?php if($u['id'] === $user['id']): ?>
                                                <small class="text-warning">(you)</small>
                                            <?php endif; ?>
                                        </td>

                                        <td><?= htmlspecialchars($u['email']) ?></td>

                                        <td><?= htmlspecialchars($u['role']) ?></td>

                                        <td><?= date('d M Y', strtotime($u['created_at'])) ?></td>

                                        <td class="text-end">

                                        <?php if ($u['id'] !== $user['id']): ?>

                                            <!-- EDIT -->
                                            <a href="edit-user.php?id=<?= (int) $u['id'] ?>"
                                                    class="btn btn-sm btn-outline-info"
                                                    title="Edit user">
                                                <i class="fas fa-edit"></i>
                                            </a>

                                            <!-- TOGGLE ROLE ENT_QUOTES -> Converte entrambe le virgolette: doppie " E singole ':  gli apostrofi diventano &#039 e la stringa JS non si rompe-->
                                            <form id="form-toggle-role-<?= (int) $u['id'] ?>" action="" method="post" class="d-inline">
                                                <input type="hidden" name="action"   value="toggle_role">
                                                <input type="hidden" name="user_id"  value="<?= (int) $u['id'] ?>">
                                                <input type="hidden" name="new_role" value="<?= $u['role'] === 'admin' ? 'client' : 'admin' ?>">
                                                <button type="button"
                                                        class="btn btn-sm btn-outline-warning"
                                                        title="Make <?= $u['role'] === 'admin' ? 'client' : 'admin' ?>"
                                                        data-confirm-target="form-toggle-role-<?= (int) $u['id'] ?>"
                                                        data-confirm-title="Change Role"
                                                        data-confirm-body="Change role of <?= htmlspecialchars($u['name'], ENT_QUOTES) ?> to <?= $u['role'] === 'admin' ? 'client' : 'admin' ?>?"
                                                        data-confirm-btn="Change Role"
                                                        data-confirm-btn-class="btn-warning">
                                                    <i class="fas fa-exchange-alt"></i>
                                                </button>
                                            </form>

                                            <!-- DELETE -->
                                            <form id="form-delete-user-<?= (int) $u['id'] ?>" action="" method="post" class="d-inline">
                                                <input type="hidden" name="action"  value="delete">
                                                <input type="hidden" name="user_id" value="<?= (int) $u['id'] ?>">
                                                <button type="button"
                                                        class="btn btn-sm btn-outline-danger"
                                                        title="Delete user"
                                                        data-confirm-target="form-delete-user-<?= (int) $u['id'] ?>"
                                                        data-confirm-title="Delete User"
                                                        data-confirm-body="Delete user <?= htmlspecialchars($u['name'], ENT_QUOTES) ?>? This cannot be undone."
                                                        data-confirm-btn="Delete"
                                                        data-confirm-btn-class="btn-danger">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>

                                        <?php else: ?>
                                            <span class="text-white-50 small">— Current Customer —</span>
                                        <?php endif; ?>

                                    </td>
                                    </tr>
                                <?php endforeach; ?>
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

<?php include __DIR__ . '/../footer_dashboard.php' ?> <?php // path aggiornato dopo riorganizzazione cartelle ?>


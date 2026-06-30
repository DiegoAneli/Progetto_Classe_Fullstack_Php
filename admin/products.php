<?php  

require_once __DIR__ . '/../helpers/auth.php'; // path aggiornato dopo riorganizzazione cartelle
require_once __DIR__ . '/../classes/User.php';
require_once __DIR__ . '/../classes/Product.php';

//verifica che sono admin -> funzione
requireAdmin();
$user = currentUser(); // mi dice chi sono se admin o client


$errors = [];
$success = '';


//---------------------------------------------------GESTIONE FORM-------------------------------------

if($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'create'){

    $name = trim($_POST['name'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $price = $_POST['price'] ?? 0;
    

    //---------------------------------------------Validazioni input
    if ($name === ''){

        $errors[] = 'Name is required!';
    }




    //se non ho l array di errors popolato, 
    //quindi non ho errori di validazione, procedo con la creazione di un nuovo utente
    
    if(empty($errors)){

        $newId = Product::create($name, $description, $price);

        if($newId === null){

            $errors[] = 'This product is already registered!';
        }else {

            $success = "Product created successfully!";

            $_POST = [];
        }
    }
    

}


//---------------------------------------------------DELETE PRODUCT-------------------------------------


if($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'delete'){


    //prendiamo il target ID (cioè l id dell oggetto che varia)
    $tardgetId = (int) ($_POST['product_id'] ?? 0);

    if($tardgetId === $user['id']){

        $errors[] = "You can't delete yourself !";
    }elseif (Product::deleteProduct($tardgetId)){

        $success = "Product deleted!";
    }else {

        $errors[] = "Failed delete product.";
    }

}


//---------------------------------------------------TOGGLE ACTIVE/DEACTIVE-------------------------------------

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'toggle_active') {

    $targetId = (int) ($_POST['product_id'] ?? 0);
    $newState = ($_POST['new_state'] ?? '0') === '1';

    if (Product::setActive($targetId, $newState)) {
        $success = $newState ? "Product activated!" : "Product deactivated!";
    } else {
        $errors[] = "Failed to update product.";
    }
}




    //recupero tutti i prodotti
    $products = Product::findAll();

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

               <a href="users.php" class="sidebar-link">
                    <i class="fas fa-user-shield"></i>
                    <span class="hide-on-collapse">Manage Customers</span>
                </a>
                <a href="products.php" class="sidebar-link  active">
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
                Products Management
            </h2>
            <p class="text-white-50 mb-0">Create a new product and manage existing product.</p>
        </header>
        
        <div class="row g-4">
            <div class="col-lg-4">
                <div class="dashboard-panel">
                    <h4 class="text-warning fw-bold mb-3">
                        <i class="fas fa-user-plus"></i> New Product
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
                            <label for="description" class="form-label text-white">Description</label>
                            <textarea 
                                    class="form-control"
                                    id="description"
                                    name="description"
                                    rows="6"
                                    value="<?= htmlspecialchars($_POST['description'] ?? '') ?>"
                                    required
                            ></textarea>
                        </div>

                        <div class="mb-3">
                            <label for="price" class="form-label text-white">Price</label>
                            <input 
                                    type="number"
                                    class="form-control"
                                    id="price"
                                    min="0"
                                    step="0.01"
                                    name="price"
                                    value="<?= htmlspecialchars($_POST['price'] ?? '') ?>"
                                    required
                            >
                        </div>

                        

                        <button type="submit" class="btn btn-warning w-100">
                            <i class="fas fa-plus"></i>Create Product
                        </button>

                    </form>

                </div>
            </div>

            <div class="col-lg-8">
                <div class="dashboard-panel">
                    <div class="d-flex justify-content-between align-items-center">
                        <h4 class="text-warning fw-bold">
                            <i class="fas fa-users"></i> All Products
                        </h4>
                        <span class="badge bg-warning text-dark">
                        
                            <?= count($products) ?> total
                        
                        </span>
                    </div>

                    <div class="table-responsive">

                        <table class="table table-dark mb-0">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Name</th>
                                    <th>Description</th>
                                    <th>Price</th>
                                    <th>Status</th>
                                    <th>Created</th>
                                    <th class="text-end">Action</th>
                                </tr>
                            </thead>

                            <tbody>

                                <?php foreach($products as $p): ?>

                                    <tr>
                                        <td>#<?= (int) $p['id'] ?></td>

                                        

                                        <td><?= htmlspecialchars($p['name']) ?></td>

                                        <td><?= htmlspecialchars($p['description']) ?></td>
                                        <td>$<?= number_format((float)$p['price']) ?></td>

                                        <td>

                                            <?php if($p['is_active']): ?>
                                                
                                                <span class="badge badge-status badge-paid">Act.</span>


                                            <?php else: ?>

                                                <span class="badge badge-status badge-cancelled">Inact.</span>


                                            <?php endif; ?>


                                        </td>

                                        <td><?= date('d M Y', strtotime($p['created_at'])) ?></td>

                                        <td class="text-end">

                                        

                                            <!-- EDIT -->
                                            <a href="edit-product.php?id=<?= (int) $p['id'] ?>"
                                                    class="btn btn-sm btn-outline-info"
                                                    title="Edit product">
                                                <i class="fas fa-edit"></i>
                                            </a>

                                            <!--SWITCH ATTIVA/DISATTIVA VISIBILITA -->
                                            <form action="" method="post" class="d-inline">
                                                <input type="hidden" name="action" value="toggle_active">
                                                <input type="hidden" name="product_id"  value="<?= (int) $p['id'] ?>">
                                                <input type="hidden" name="new_state" value="<?= $p['is_active'] ? '0' : '1'?>">
                                                <button type="submit"
                                                        class="btn btn-sm btn-outline-warning"
                                                        title="<?= $p['is_active'] ? 'Deactivate' : 'Activate' ?>">

                                                    <i class="fas fa-power-off"></i>
                                                </button>
                                            </form>

                                            <!-- DELETE -->
                                            <form id="form-delete-product-<?= (int) $p['id'] ?>" action="" method="post" class="d-inline">
                                                <input type="hidden" name="action"  value="delete">
                                                <input type="hidden" name="product_id" value="<?= (int) $p['id'] ?>">
                                                <button type="button"
                                                        class="btn btn-sm btn-outline-danger"
                                                        title="Delete product"
                                                        data-confirm-target="form-delete-product-<?= (int) $p['id'] ?>"
                                                        data-confirm-title="Delete Product"
                                                        data-confirm-body="Delete product <?= htmlspecialchars($p['name'], ENT_QUOTES) ?>? This cannot be undone."
                                                        data-confirm-btn="Delete"
                                                        data-confirm-btn-class="btn-danger">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>

                                        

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


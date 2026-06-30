<?php  

require_once __DIR__ . '/../helpers/auth.php'; // path aggiornato dopo riorganizzazione cartelle
require_once __DIR__ . '/../classes/User.php';
require_once __DIR__ . '/../classes/Product.php';


//verifica che sono admin -> funzione
requireAdmin();
$user = currentUser(); // mi dice chi sono se admin o client


$errors = [];
$success = '';

//recuperiamo l utente da modificare dall URL(?id=x)
$targetId = (int) ($_GET['id'] ?? 0);
$target = Product::findById($targetId);

//se non esiste e stiamo modificando noi stessi torna alla lista
if (!$target){

    header('Location: products.php');
    exit;

}


//---------------------------------------------------GESTIONE FORM EDIT-------------------------------------

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name        = trim($_POST['name'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $price       = (float) ($_POST['price'] ?? 0);

    if ($name === '') {
        $errors[] = 'Name is required!';
    }
    if ($description === '') {
        $errors[] = 'Description is required!';
    }
    if ($price <= 0) {
        $errors[] = 'Price must be greater than 0!';
    }

    if (empty($errors)) {

        if (Product::updateProduct($targetId, $name, $description, $price)) {
            $success = 'Product updated successfully.';
            //ricarico i dati aggiornati
            $target = Product::findById($targetId);

            header('Location: products.php');
            exit;
        } else {
            $errors[] = 'Failed to update product.';
        }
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
            <a href="<?= BASE_URL ?>/dashboard.php" class="sidebar-link ">
                <i class="fas fa-home"></i>
                <span class="hide-on-collapse">Dashboard</span>
            </a>

            <div class="sidebar-divider hide-on-collapse"></div>

            <a href="bookings.php" class="sidebar-link">
                    <i class="fas fa-user-shield"></i>
                    <span class="hide-on-collapse">Manage Bookings</span>
            </a>
          

             <?php if ($user['role'] === 'admin'): ?>
                
                
                
                <a href="users.php" class="sidebar-link">
                    <i class="fas fa-user-shield"></i>
                    <span class="hide-on-collapse">Manage Customers</span>
                </a>
                <a href="products.php" class="sidebar-link active">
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
                Edit Product #<?= (int) $target['id'] ?>
            </h2>
            <p class="text-white-50 mb-0">Update name, Description or role.</p>
            <a href="products.php" class="text-warning text-decoration-none mb-2 mt-3 d-inline-block">
                <i class="fas fa-arrow-left"></i>Back to List
            </a>
        </header>
        
        <div class="row g-4">
            <div class="col-lg-6">
                <div class="dashboard-panel">
                    <h4 class="text-warning fw-bold mb-3">
                        <i class="fas fa-user"></i> Product :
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
                            <label for="description" class="form-label text-white">Description</label>
                            <input 
                                    type="text"
                                    class="form-control"
                                    id="description"
                                    name="description"
                                    value="<?= htmlspecialchars($target['description']) ?>"
                                    required
                            >
                        </div>


                        <div class="mb-3">
                            <label for="price" class="form-label text-white">Price</label>
                            <input 
                                    type="number"
                                    class="form-control"
                                    id="price"
                                    name="price"
                                    value="<?= htmlspecialchars($target['price']) ?>"
                                    required
                            >
                        </div>

                        

                        
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-warning w-100">
                                <i class="fas fa-save"></i>Save changes.
                            </button>

                            <a href="products.php" class="btn btn-outline-warning">Cancel</a>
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


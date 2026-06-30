<?php
declare(strict_types=1);

header('Cache-Control: no-store');

use App\Db;

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!\App\RateLimit::check('POST /login', 5, 900)) {
        $retryAfter = \App\RateLimit::retryAfter('POST /login', 5, 900);
        header('Retry-After: ' . $retryAfter);
        http_response_code(429);
        require __DIR__ . '/429.php';
        exit;
    }
    \App\RateLimit::record('POST /login');

    $v = \App\Validator::make($_POST, [
        'email'    => 'required|email|max:190',
        'password' => 'required|string|min:1|max:255',
    ]);

    if ($v->fails()) {
        $error = 'Credenziali non valide.';
    } else {
        $email    = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        $pdo  = Db::connect();
        $stmt = $pdo->prepare('SELECT id, name, email, password, role FROM users WHERE email = :email');
        $stmt->execute([':email' => $email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            \App\Session::regenerate();
            $_SESSION['_created_at']    = time();
            $_SESSION['_last_activity'] = time();
            $_SESSION['user_id']        = $user['id'];
            $_SESSION['user_name']      = $user['name'];
            $_SESSION['user_role']      = $user['role'];

            header('Location: ' . BASE_URL . '/dashboard');
            exit;
        }
        $error = 'Credenziali non valide.';
    }
}
?>

<?php include __DIR__ . '/../../ui/components/header.php'; ?>

<main>
    <section class="bg_personal min-vh-100 d-flex align-items-center">
         <div class="container h-100">
            <div class="row justify-content-center align-items-center h-100">
                <div class="col-lg-5 col-md-8 col-sm-10">

                    <div class="p-4 rounded shadow" style="border: 1px solid #FFC107">
                        <h2 class="fw-bold text-warning mb-4 text-center">Accedi</h2>
                    </div>

                    <?php if (isset($_GET['expired'])): ?>
                        <div class="alert alert-info">
                            La sessione è scaduta per inattività. Effettua nuovamente l'accesso.
                        </div>
                    <?php endif; ?>

                    <?php if ($error !== ''): ?>
                        <div class="alert alert-danger">
                            <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
                        </div>
                    <?php endif; ?>

                    <form action="" method="post">
                        <?= \App\Csrf::field() ?>

                        <div class="mb-3">
                            <label for="email" class="form-label text-white">Email</label>
                            <input type="email" class="form-control" id="email" name="email"
                                   value="<?= old('email') ?>" required>
                        </div>

                        <div class="mb-3">
                            <label for="password" class="form-label text-white">Password</label>
                            <input type="password" class="form-control" id="password" name="password" required>
                        </div>

                        <button type="submit" class="btn btn-outline-warning w-100">Accedi</button>

                        <p class="text-white text-center mt-3 mb-0">
                            Non hai un account?
                            <a href="<?= BASE_URL ?>/register" class="text-warning">Registrati</a>
                        </p>

                    </form>

                </div>
            </div>
         </div>
    </section>
</main>

<?php include __DIR__ . '/../../ui/components/footer.php'; ?>

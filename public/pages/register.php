<?php
declare(strict_types=1);

header('Cache-Control: no-store');

use App\Db;

$v       = \App\Validator::make([], []);
$errors  = [];
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!\App\RateLimit::check('POST /register', 3, 3600)) {
        $retryAfter = \App\RateLimit::retryAfter('POST /register', 3, 3600);
        header('Retry-After: ' . $retryAfter);
        http_response_code(429);
        require __DIR__ . '/429.php';
        exit;
    }
    \App\RateLimit::record('POST /register');

    $v = \App\Validator::make($_POST, [
        'name'             => 'required|string|min:2|max:100',
        'email'            => 'required|email|max:190',
        'password'         => 'required|string|min:8|max:255',
        'password_confirm' => 'required|same:password',
    ]);

    if ($v->passes()) {
        $name         = trim($_POST['name'] ?? '');
        $email        = trim($_POST['email'] ?? '');
        $password     = $_POST['password'] ?? '';

        $pdo  = Db::connect();
        $stmt = $pdo->prepare('SELECT id FROM users WHERE email = :email');
        $stmt->execute([':email' => $email]);

        if ($stmt->fetch()) {
            $errors[] = 'Questo indirizzo email è già registrato.';
        } else {
            $passwordHash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare(
                'INSERT INTO users(name, email, password, role)
                 VALUES (:name, :email, :password, :role)'
            );
            $stmt->execute([
                ':name'     => $name,
                ':email'    => $email,
                ':password' => $passwordHash,
                ':role'     => 'client',
            ]);
            $success = true;
            $_POST   = [];
        }
    }
}
?>

<?php include __DIR__ . '/../../ui/components/header.php'; ?>

<main>
    <section class="bg_personal min-vh-100 d-flex align-items-center">
        <div class="container h-100">
            <div class="row justify-content-center align-items-center h-100">
                <div class="col-lg-6 col-md-8 col-sm-10">

                    <h2 class="fw-bold text-warning text-center mb-4">Crea il tuo account</h2>

                    <?php if ($success): ?>
                        <div class="alert alert-success">
                            Registrazione completata! Ora puoi
                            <a href="<?= BASE_URL ?>/login" class="alert-link">accedere</a>.
                        </div>
                    <?php endif; ?>

                    <?php if (!empty($errors)): ?>
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                <?php foreach ($errors as $error): ?>
                                    <li><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    <?php endif; ?>

                    <form action="" method="post">
                        <?= \App\Csrf::field() ?>

                        <div class="mb-3">
                            <label class="text-white" for="name">Nome</label>
                            <input type="text"
                                   class="form-control <?= field_invalid_class($v, 'name') ?>"
                                   id="name" name="name"
                                   value="<?= old('name') ?>" required>
                            <?= field_error($v, 'name') ?>
                        </div>

                        <div class="mb-3">
                            <label class="text-white" for="email">Email</label>
                            <input type="email"
                                   class="form-control <?= field_invalid_class($v, 'email') ?>"
                                   id="email" name="email"
                                   value="<?= old('email') ?>" required>
                            <?= field_error($v, 'email') ?>
                        </div>

                        <div class="mb-3">
                            <label class="text-white" for="password">Password</label>
                            <input type="password"
                                   class="form-control <?= field_invalid_class($v, 'password') ?>"
                                   id="password" name="password"
                                   value="<?= old('password') ?>" required>
                            <?= field_error($v, 'password') ?>
                        </div>

                        <div class="mb-3">
                            <label class="text-white" for="password_confirm">Conferma password</label>
                            <input type="password"
                                   class="form-control <?= field_invalid_class($v, 'password_confirm') ?>"
                                   id="password_confirm" name="password_confirm"
                                   value="<?= old('password_confirm') ?>" required>
                            <?= field_error($v, 'password_confirm') ?>
                        </div>

                        <button type="submit" class="btn btn-outline-warning w-100">Crea account</button>

                        <p class="text-white mt-3">Hai già un account?
                            <a href="<?= BASE_URL ?>/login" class="text-warning">Accedi</a>
                        </p>

                    </form>
                </div>
            </div>
        </div>
    </section>
</main>

<?php include __DIR__ . '/../../ui/components/footer.php'; ?>

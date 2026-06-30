<?php


//partire la sessione
session_start();

//richiamo del singleton per attivare le PDO
require_once __DIR__ . '/../../classes/Db.php'; // path aggiornato dopo riorganizzazione cartelle


$errors = [];
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST'){

    //recupero degli input
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    //validazione di entrambi i campi
    if($email === '' || $password === ''){

        $errors = 'Email and password are required!';

    }else {

        //connetto db
        $pdo = Db::connect();

        $stmt = $pdo->prepare('SELECT id, name, email, password, role FROM users WHERE email = :email');
        $stmt->execute([':email' => $email]);

        $user = $stmt->fetch();



        //verifico la password con password_verify
        if($user && password_verify($password, $user['password'])){


            //rigenero la session per protezione e sicurezza
            //session_rigenerate_id(true);

            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            $_SESSION['user_role'] = $user['role'];


            //login riuscito
            header('Location: ' . BASE_URL . '/dashboard.php'); // path aggiornato dopo riorganizzazione cartelle
            exit;

        }
        $errors = 'Invalid Credential';

    }
}
?>




<?php include __DIR__ . '/../components/header.php'?> <?php // path aggiornato dopo riorganizzazione cartelle ?>


<main>
    <section class="bg_personal min-vh-100 d-flex align-items-center">
         <div class="container h-100">
            <div class="row justify-content-center align-items-center h-100">
                <div class="col-lg-5 col-md-8 col-sm-10">

                    <div class="p-4 rounded shadow" style="border: 1px solid #FFC107">
                        <h2 class="fw-bold text-warning mb-4 text-center">Login</h2>
                    </div>

                    <?php if($errors): ?>
                        <div class="alert alert-danger">
                          
                            <?= htmlspecialchars($errors) ?>
                            
                        </div>
                    <?php endif; ?>


                    <form action="" method="post">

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
                                required
                                >
                        </div>

                        <button type="submit" class="btn btn-outline-warning w-100">Login</button>

                        <p class="text-white text-center mt-3 mb-0">
                            No account yet?
                            <a href="register.php" class="text-warning">Register</a>
                        </p>


                    </form>






                </div>

            </div>



         </div>






    </section>

</main>


<?php include __DIR__ . '/../components/footer.php'?> <?php // path aggiornato dopo riorganizzazione cartelle ?>
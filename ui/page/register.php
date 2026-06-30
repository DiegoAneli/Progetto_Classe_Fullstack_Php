<?php  

//partire la sessione
session_start();

//richiamo del singleton per attivare le PDO
require_once __DIR__ . '/../../classes/Db.php'; // path aggiornato dopo riorganizzazione cartelle


$errors = [];
$success = false;


//SE LA CHIAMATA è POST
if ($_SERVER['REQUEST_METHOD'] === 'POST'){

    //recuperare dagli input i valori del form
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = trim($_POST['password'] ?? '');
    $password_confirm = trim($_POST['password_confirm'] ?? '');


    //validazione con messaggi
    if ($name === ''){

        $errors[] = 'Name is required!';
    }

    if (strlen($password) < 8 ){

        $errors[] = 'Password must have 8 char!';
    }

    if ($password !== $password_confirm){

        $errors[] = 'Password do not match!';
    }


    // se la validazione passa interroghiamo il db
    // e quindi errors è vuoto
    if(empty($errors)) {

        //connetto db
        $pdo = Db::connect();
        
        //controllo che l email non sia già registrata
        $stmt = $pdo->prepare('SELECT id FROM users WHERE email = :email');
        $stmt->execute([':email' => $email]);
        
        if($stmt->fetch()){

            $errors[] = 'This email is already registered!';

        }else {

            //faccio l hash della pswrd
            $passwordHash = password_hash($password, PASSWORD_DEFAULT);

            //INSERIMENTO DEL NUOVO UTENTE
            $stmt = $pdo->prepare('INSERT INTO users(name, email, password, role) 
                                   VALUES (:name, :email, :password, :role)');

            $stmt->execute([

                    ':name' => $name,
                    ':email' => $email,
                    ':password' => $passwordHash,
                    ':role' => 'client',

            ]);


            $success = true;
        }
    }
}

?>








<?php include __DIR__ . '/../components/header.php'?> <?php // path aggiornato dopo riorganizzazione cartelle ?>


<main>
    <section class="bg_personal min-vh-100 d-flex align-items-center">
        <div class="container h-100">
            <div class="row justify-content-center align-items-center h-100">
                <div class="col-lg-6 col-md-8 col-sm-10">

                    <h2 class="fw-bold text-warning text-center mb-4">Register</h2>
                    

                    <?php if($success): ?>
                        <div class="alert alert-success">
                            Registration successfull! You can now 
                            <a href="login.php" class="alert-link">login</a>
                        </div>
                    <?php endif; ?>



                    <?php if(!empty($errors)): ?>
                        <div class="alert alert-danger">
                            <ul>

                                <?php foreach ($errors as $error): ?>
                                    
                                    <li>
                                        <?= htmlspecialchars($error) ?>
                                    </li>
                                    
                                <?php endforeach; ?>
                                
                            </ul>
                            
                        </div>
                    <?php endif; ?>


                    <form action="" method="post">

                        <div class="mb-3">
                            <label class="text-white" for="name">Name : </label>

                                <input  type="text" 
                                        class="form-control" 
                                        name="name"
                                        value="<?= htmlspecialchars($_POST['name'] ?? '') ?>"
                                        required
                                >
                        </div>

                        <div class="mb-3">
                            <label class="text-white" for="email">Email : </label>
                            <input type="email" class="form-control" name="email" 
                                   value="<?= htmlspecialchars($_POST['email'] ?? '') ?>"
                                   required>
                        </div>

                        <div class="mb-3">
                            <label class="text-white" for="password">Password : </label>
                            <input type="password" class="form-control" name="password" 
                                   value="<?= htmlspecialchars($_POST['password'] ?? '') ?>"
                                   required>
                        </div>

                        <div class="mb-3">
                            <label class="text-white" for="password_confirm">Confirm Password : </label>
                            <input  type="password" class="form-control" name="password_confirm" 
                                    value="<?= htmlspecialchars($_POST['password_confirm'] ?? '') ?>"
                                    required>
                        </div>

                        
                        <button type="submit" class="btn btn-outline-warning w-100">Create Account</button>

                        <p class="text-white">Already have an account?
                            <a href="login.php" class="text-warning">Login</a>
                        </p>


                    </form>
                </div>
            </div>
        </div>
    </section>
</main>


<?php include __DIR__ . '/../components/footer.php'?> <?php // path aggiornato dopo riorganizzazione cartelle ?>
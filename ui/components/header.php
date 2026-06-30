<?php
require_once __DIR__ . '/../../config/config.php';
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$isLoggedIn = isset($_SESSION['user_id']);
?>
<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"
          integrity="sha384-PPIZEGYM1v8zp5Py7UjFb79S58UeqCL9pYVnVPURKEqvioPROaVAJKKLzvH2rDnI"
          crossorigin="anonymous"
          referrerpolicy="no-referrer">
    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"
          integrity="sha384-Gu3KVV2H9d+yA4QDpVB7VcOyhJlAVrcXd0thEjr4KznfaFPLe0xQJyonVxONa4ZC"
          crossorigin="anonymous"
          referrerpolicy="no-referrer">

    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/vendor/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
    <title>Linus Torvalds - Developer</title>
</head>
<body class="bg_personal">

    <header>
        <nav class="navbar navbar-expand-md navbar-dark navbar-gradient fixed-top">
            <div class="container" style="background : #212529; border-radius: 12px; padding: 12px;">
                <a class="navbar-brand logo mt-2" href="<?= BASE_URL ?>/">
                    <i style="color: #FFC107;" class="fas fa-gem"></i>
                    Linus Torvalds
                </a>

                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav2">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="navbarNav2">
                    <ul class="navbar-nav ms-auto text-center">
                        <li class="nav-item mt-2">
                            <a class="nav-link active" href="<?= BASE_URL ?>/">Home</a>
                        </li>

                        <li class="nav-item mt-2">
                            <a class="nav-link" href="<?= BASE_URL ?>/buyproject">Acquisto Software</a>
                        </li>

                        <?php if ($isLoggedIn): ?>
                        <li class="nav-item mt-2">
                            <a class="nav-link" href="<?= BASE_URL ?>/dashboard">Dashboard</a>
                        </li>
                        <li class="nav-item ms-lg-2 mt-2">
                            <a class="btn btn-warning" href="<?= BASE_URL ?>/logout">Logout</a>
                        </li>
                        <?php else: ?>
                        <li class="nav-item mt-2">
                            <a class="btn btn-outline-warning" href="<?= BASE_URL ?>/register">Registrati</a>
                        </li>
                        <li class="nav-item ms-lg-2 mt-2">
                            <a class="btn btn-warning" href="<?= BASE_URL ?>/login">Accedi</a>
                        </li>
                        <?php endif; ?>
                    </ul>
                </div>
            </div>
        </nav>
    </header>

<?php

require_once __DIR__ . '/config/config.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

?>

<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/vendor/bootstrap/css/bootstrap.min.css">
    <title>Linus Torvalds - Developer</title>
</head>
<body class="bg_personal">

    <!-- Hamburger mobile (visibile solo < 992px) -->
    <button class="mobile-toggle" id="mobileToggle" onclick="toggleMobileSidebar()" aria-label="Open menu">
        <i class="fas fa-bars"></i>
    </button>

    <!-- Overlay scuro dietro la sidebar su mobile -->
    <div class="sidebar-overlay" id="sidebarOverlay" onclick="closeMobileSidebar()"></div>

    <script>
    function toggleMobileSidebar() {
        var sidebar = document.querySelector('.sidebar');
        var overlay = document.getElementById('sidebarOverlay');
        var toggle  = document.getElementById('mobileToggle');
        var isOpen  = sidebar.classList.toggle('open');
        overlay.classList.toggle('active', isOpen);
        toggle.classList.toggle('hidden', isOpen);
    }

    function closeMobileSidebar() {
        document.querySelector('.sidebar').classList.remove('open');
        document.getElementById('sidebarOverlay').classList.remove('active');
        document.getElementById('mobileToggle').classList.remove('hidden');
    }

    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('.sidebar-link').forEach(function (link) {
            link.addEventListener('click', function () {
                if (window.innerWidth < 992) {
                    closeMobileSidebar();
                }
            });
        });
    });
    </script>


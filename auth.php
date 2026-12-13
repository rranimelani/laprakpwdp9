<?php
// Pengelola session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function sudahLogin(): bool
{
    return isset($_SESSION['user_id']);
}

// Halaman yang wajib login
function wajibLogin(): void
{
    if (!sudahLogin()) {
        header('Location: login.php');
        exit;
    }
}

// Halaman login/register hanya untuk yang belum login
function wajibTamu(): void
{
    if (sudahLogin()) {
        header('Location: index.php');
        exit;
    }
}

<?php

// 🔹 iniciar sesión (evita errores por múltiples session_start)
function iniciar() {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
}

// =============================
// 👨‍🎓 USUARIO (folio)
// =============================

function iniciarSesionUsuario($solicitud) {
    iniciar();

    $_SESSION['tipo'] = 'usuario';
    $_SESSION['id_solicitud'] = $solicitud['id_solicitud'];
}

function verificarSesionUsuario() {
    iniciar();

    if (!isset($_SESSION['tipo']) || $_SESSION['tipo'] !== 'usuario') {
        header("Location: /CursosVerano/public/index.php");
        exit;
    }
}

// =============================
// 🛠️ ADMIN
// =============================

function iniciarSesionAdmin($user) {
    iniciar();

    $_SESSION['tipo'] = 'admin';
    $_SESSION['usuario'] = $user['usuario'];
    $_SESSION['rol'] = $user['rol'];
    $_SESSION['LAST_ACTIVITY'] = time();
}

function verificarAdmin() {
    iniciar();

    if (!isset($_SESSION['tipo']) || $_SESSION['tipo'] !== 'admin') {
        header("Location: /CursosVerano/public/login_admin.php");
        exit;
    }

    // ⏱️ expiración 30 min
    if (isset($_SESSION['LAST_ACTIVITY']) &&
        (time() - $_SESSION['LAST_ACTIVITY'] > 1800)) {

        session_unset();
        session_destroy();

        header("Location: /CursosVerano/public/login_admin.php");
        exit;
    }

    $_SESSION['LAST_ACTIVITY'] = time();
}

// =============================
// 🔓 LOGOUTS
// =============================

function cerrarSesionUsuario() {
    iniciar();
    session_destroy();
    header("Location: /CursosVerano/public/index.php");
    exit;
}

function cerrarSesionAdmin() {
    iniciar();
    session_destroy();
    header("Location: /CursosVerano/public/login_admin.php");
    exit;
}
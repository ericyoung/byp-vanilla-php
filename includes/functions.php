<?php

function check_login() {
    if (!isset($_SESSION['user_id'])) {
        header("Location: /login.php");
        exit;
    }
}

function has_role($role) {
    if (!isset($_SESSION['roles'])) {
        return false;
    }
    return in_array($role, $_SESSION['roles']);
}

function enforce_guest_restriction() {
    if (isset($_SESSION['user_id']) && has_role('guest')) {
        $current_page = basename($_SERVER['PHP_SELF']);
        if ($current_page !== 'guest.php' && $current_page !== 'logout.php') {
            header("Location: /guest.php");
            exit;
        }
    }
}

?>
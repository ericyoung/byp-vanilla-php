<?php
require_once 'includes/header.php';
require_once 'includes/functions.php';

// Ensure user is logged in and is a guest
if (!isset($_SESSION['user_id']) || !in_array('guest', $_SESSION['roles'])) {
    header("Location: /login.php");
    exit;
}
?>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card text-white bg-primary mb-3">
                <div class="card-header">Account Pending Approval</div>
                <div class="card-body">
                    <h4 class="card-title">Thank you for registering!</h4>
                    <p class="card-text">Your account is currently pending approval from an administrator. Please check back later. You can <a href="/logout.php" class="text-warning">logout</a> here.</p>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
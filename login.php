<?php
ob_start();
error_reporting(E_ALL); ini_set('display_errors', 1);

echo "<pre>POST Data (before includes): "; var_dump($_POST); echo "</pre>";

require_once 'includes/db.php';
require_once 'includes/functions.php';

$errors = [];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);
    $password = $_POST['password'];

    if (empty($email) || empty($password)) {
        $errors[] = 'Please enter both email and password.';
    } else {
        $stmt = $conn->prepare("SELECT id, username, password FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 1) {
            $user = $result->fetch_assoc();
            echo "<pre>User from DB: "; var_dump($user); echo "</pre>";
            echo "<pre>Password Verify Result: "; var_dump(password_verify($password, $user['password'])); echo "</pre>";

            if (password_verify($password, $user['password'])) {
                // Password is correct, now fetch roles
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];

                $stmt_roles = $conn->prepare("SELECT r.role_name FROM user_roles ur JOIN roles r ON ur.role_id = r.id WHERE ur.user_id = ?");
                $stmt_roles->bind_param("i", $user['id']);
                $stmt_roles->execute();
                $roles_result = $stmt_roles->get_result();

                $roles = [];
                while ($row = $roles_result->fetch_assoc()) {
                    $roles[] = $row['role_name'];
                }
                $_SESSION['roles'] = $roles;

                echo "<pre>Session Data: "; var_dump($_SESSION); echo "</pre>";

                // Redirect based on roles
                if (in_array('guest', $roles)) {
                    header("Location: /guest.php");
                    // exit;
                } elseif (in_array('superadmin', $roles) || in_array('executive', $roles) || in_array('accounts', $roles) || in_array('audio', $roles) || in_array('video', $roles) || in_array('graphics', $roles) || in_array('dubbing', $roles)) {
                    header("Location: /admin/index.php");
                    // exit;
                } elseif (in_array('client', $roles) || in_array('client-admin', $roles)) {
                    header("Location: /client/index.php");
                    // exit;
                } else {
                    // Fallback for users with no specific roles (shouldn't happen if guest is default)
                    $errors[] = 'No valid role assigned. Please contact support.';
                }

            } else {
                $errors[] = 'Invalid email or password.';
            }
        } else {
            $errors[] = 'Invalid email or password.';
        }
    }
}

echo "<pre>Errors: "; var_dump($errors); echo "</pre>";

require_once 'includes/header.php';

?>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <h1>Login</h1>

            <?php if (!empty($errors)): ?>
                <div class="alert alert-danger">
                    <?php foreach ($errors as $error): ?>
                        <div><?php echo $error; ?></div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <?php if (isset($_GET['registered']) && $_GET['registered'] == 'true'): ?>
                <div class="alert alert-success">
                    Registration successful! Please log in.
                </div>
            <?php endif; ?>

            <form method="POST">
                <div class="mb-3">
                    <label for="email" class="form-label">Email address</label>
                    <input type="email" class="form-control" id="email" name="email" autocomplete="off">
                </div>
                <div class="mb-3">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" class="form-control" id="password" name="password" autocomplete="off">
                </div>
                <button type="submit" class="btn btn-primary">Login</button>
                <div class="mt-3">
                    <a href="/forgot-password.php">Forgot Password?</a>
                </div>
            </form>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
<?php ob_end_flush(); ?>
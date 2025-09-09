<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start(); // Start session for this test script

$message = '';

// Hardcoded credentials for testing
$test_email = 'test@example.com';
$test_password = 'password123'; // This will be hashed for comparison

// Hash the test password once for comparison
$hashed_test_password = password_hash($test_password, PASSWORD_DEFAULT);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';

    if (empty($email) || empty($password)) {
        $message = '<div style="color: red;">Please enter both email and password.</div>';
    } elseif ($email === $test_email && password_verify($password, $hashed_test_password)) {
        // Simulate successful login
        $_SESSION['test_user_id'] = 1;
        $_SESSION['test_username'] = 'TestUser';
        $message = '<div style="color: green;">Login successful! You are logged in as TestUser.</div>';
        // In a real scenario, you would redirect here:
        // header("Location: dashboard.php"); exit;
    } else {
        $message = '<div style="color: red;">Invalid email or password.</div>';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Test Login</title>
    <style>
        body { font-family: sans-serif; margin: 20px; }
        .container { max-width: 400px; margin: 50px auto; padding: 20px; border: 1px solid #ccc; border-radius: 8px; }
        input[type="email"], input[type="password"] { width: 100%; padding: 8px; margin-bottom: 10px; border: 1px solid #ddd; border-radius: 4px; }
        button { padding: 10px 15px; background-color: #007bff; color: white; border: none; border-radius: 4px; cursor: pointer; }
        button:hover { background-color: #0056b3; }
    </style>
</head>
<body>
    <div class="container">
        <h2>Test Login</h2>
        <?php echo $message; ?>
        <form method="POST">
            <div>
                <label for="email">Email:</label>
                <input type="email" id="email" name="email" autocomplete="off">
            </div>
            <div>
                <label for="password">Password:</label>
                <input type="password" id="password" name="password" autocomplete="off">
            </div>
            <button type="submit">Login</button>
        </form>
        <p>Use Email: <strong><?php echo $test_email; ?></strong> and Password: <strong><?php echo $test_password; ?></strong></p>
        <?php if (isset($_SESSION['test_user_id'])): ?>
            <p>Current Session: Logged in as <?php echo $_SESSION['test_username']; ?>. <a href="?logout=true">Logout</a></p>
        <?php endif; ?>
    </div>
</body>
</html>
<?php
// Handle logout for this test script
if (isset($_GET['logout'])) {
    session_unset();
    session_destroy();
    header("Location: test_login.php");
    exit;
}
?>
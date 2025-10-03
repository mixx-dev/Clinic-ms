<?php
session_start();
require 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    $stmt = $pdo->prepare("SELECT user_id, password_hash, full_name, role FROM users WHERE username = ? LIMIT 1");
    $stmt->execute([$username]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password_hash'])) {
        $_SESSION['user_id'] = $user['user_id'];
        $_SESSION['full_name'] = $user['full_name'];
        $_SESSION['role'] = $user['role'];
        echo "Login successful. Welcome " . htmlspecialchars($user['full_name']);
        exit;
    } else {
        $error = "Invalid credentials";
    }
}
?>
<!doctype html>
<form method="post">
  Username: <input name="username"><br>
  Password: <input name="password" type="password"><br>
  <button>Login</button>
</form>
<?php if (!empty($error)) echo "<p style='color:red;'>".htmlspecialchars($error)."</p>"; ?>

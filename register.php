<?php
session_start();
require 'db.php';

// Generate CSRF token if not already set
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$errors = [];
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // CSRF Check
    if (!hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'] ?? '')) {
        die("Invalid CSRF token");
    }

    // Gather and sanitize input
    $username   = trim($_POST['username'] ?? '');
    $password   = $_POST['password'] ?? '';
    $full_name  = trim($_POST['full_name'] ?? '');
    $role       = 'user'; // default role

    // Validate input
    if (strlen($username) < 3) {
        $errors[] = "Username must be at least 3 characters.";
    }
    if (strlen($password) < 6) {
        $errors[] = "Password must be at least 6 characters.";
    }
    if (empty($full_name)) {
        $errors[] = "Full name is required.";
    }

    if (empty($errors)) {
        // Check if username is already taken
        $stmt = $pdo->prepare("SELECT user_id FROM users WHERE username = ?");
        $stmt->execute([$username]);
        if ($stmt->fetch()) {
            $errors[] = "Username is already taken.";
        } else {
            // Hash the password
            $password_hash = password_hash($password, PASSWORD_DEFAULT);

            // Insert the new user
            $stmt = $pdo->prepare("INSERT INTO users (username, password_hash, full_name, role) VALUES (?, ?, ?, ?)");
            $stmt->execute([$username, $password_hash, $full_name, $role]);

            $success = "Registration successful! You can now <a href='login.php'>login</a>.";
        }
    }
}
?>
<!doctype html>
<html>
<head>
    <title>Register</title>
</head>
<body>
    <h2>Register</h2>
    <?php foreach ($errors as $error): ?>
        <p style="color:red;"><?php echo htmlspecialchars($error); ?></p>
    <?php endforeach; ?>

    <?php if ($success): ?>
        <p style="color:green;"><?php echo $success; ?></p>
    <?php endif; ?>

    <form method="post">
        <label>
            Full Name:
            <input name="full_name" value="<?php echo htmlspecialchars($_POST['full_name'] ?? ''); ?>" required>
        </label><br>

        <label>
            Username:
            <input name="username" value="<?php echo htmlspecialchars($_POST['username'] ?? ''); ?>" required>
        </label><br>

        <label>
            Password:
            <input name="password" type="password" required>
        </label><br>

        <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['csrf_token']); ?>">

        <button type="submit">Register</button>
    </form>




    
</body>
</html>

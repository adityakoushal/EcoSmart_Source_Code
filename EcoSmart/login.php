<?php
require_once "config.php"; $error = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $stmt = $pdo->prepare("SELECT * FROM users WHERE email=?"); $stmt->execute([trim($_POST["email"] ?? "")]); $user = $stmt->fetch();
    if ($user && password_verify($_POST["password"] ?? "", $user["password"])) {
        session_regenerate_id(true); $_SESSION["user_id"]=(int)$user["id"]; $_SESSION["name"]=$user["name"]; $_SESSION["role"]=$user["role"];
        header("Location: dashboard.php"); exit;
    } else { $error = "Incorrect email or password."; }
}
?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Login | EcoSmart</title><link rel="stylesheet" href="assets/style.css"></head><body class="auth-page">
<div class="auth-card"><a class="brand" href="index.php">🌿 EcoSmart</a><h1>Welcome back</h1><p class="muted">Sign in to continue making an impact.</p>
<?php if($error): ?><div class="alert"><?php echo e($error); ?></div><?php endif; ?>
<form method="post"><label>Email address</label><input type="email" name="email" required><label>Password</label><input type="password" name="password" required><button class="btn full" type="submit">Login</button></form>
<p class="muted center">New to EcoSmart? <a href="register.php">Create an account</a></p></div></body></html>
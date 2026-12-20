<?php
require_once "config.php";
$error = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = trim($_POST["name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";
    if ($name === "" || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 6) {
        $error = "Enter a name, valid email and password with at least 6 characters.";
    } else {
        try {
            $stmt = $pdo->prepare("INSERT INTO users (name,email,password) VALUES (?,?,?)");
            $stmt->execute([$name,$email,password_hash($password,PASSWORD_DEFAULT)]);
            $_SESSION["user_id"] = (int)$pdo->lastInsertId();
            $_SESSION["name"] = $name; $_SESSION["role"] = "user";
            header("Location: dashboard.php"); exit;
        } catch (PDOException $ex) { $error = "This email may already be registered."; }
    }
}
?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Join EcoSmart</title><link rel="stylesheet" href="assets/style.css"></head><body class="auth-page">
<div class="auth-card"><a class="brand" href="index.php">🌿 EcoSmart</a><h1>Create your account</h1><p class="muted">Join your community and help keep it clean.</p>
<?php if($error): ?><div class="alert"><?php echo e($error); ?></div><?php endif; ?>
<form method="post"><label>Full name</label><input name="name" required maxlength="100" placeholder="Your name"><label>Email address</label><input type="email" name="email" required placeholder="you@example.com"><label>Password</label><input type="password" name="password" minlength="6" required placeholder="At least 6 characters"><button class="btn full" type="submit">Create account</button></form>
<p class="muted center">Already registered? <a href="login.php">Login</a></p></div></body></html>
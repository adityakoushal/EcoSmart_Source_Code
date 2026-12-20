<?php
require_once "config.php"; require_login(); $error="";
if($_SERVER["REQUEST_METHOD"]==="POST"){
    $category=$_POST["category"]??""; $location=trim($_POST["location"]??""); $description=trim($_POST["description"]??"");
    $allowed=["Plastic","Paper","Metal","Organic","E-waste","Mixed waste"];
    if(!in_array($category,$allowed,true)||$location===""||$description==="") $error="Please complete all fields.";
    else {
        $stmt=$pdo->prepare("INSERT INTO reports(user_id,category,location,description) VALUES(?,?,?,?)");
        $stmt->execute([$_SESSION["user_id"],$category,$location,$description]);
        header("Location: dashboard.php"); exit;
    }
}
?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Report waste | EcoSmart</title><link rel="stylesheet" href="assets/style.css"><script defer src="assets/app.js"></script></head><body>
<nav class="nav"><a class="brand" href="index.php">🌿 EcoSmart</a><div class="navlinks"><a href="dashboard.php">Dashboard</a><a href="logout.php">Logout</a></div></nav>
<main class="container narrow"><div class="page-title"><div><span class="eyebrow">MAKE A DIFFERENCE</span><h1>Report a waste issue</h1><p class="muted">Share a few details so the issue can be reviewed.</p></div></div>
<div class="panel form-panel"><?php if($error): ?><div class="alert"><?php echo e($error); ?></div><?php endif; ?>
<form method="post" id="reportForm"><label>Waste category</label><select name="category" required><option value="">Choose a category</option><option>Plastic</option><option>Paper</option><option>Metal</option><option>Organic</option><option>E-waste</option><option>Mixed waste</option></select>
<label>Location</label><input name="location" required maxlength="180" placeholder="Street, area or landmark"><label>Description</label><textarea name="description" required maxlength="1000" rows="5" placeholder="Describe the waste problem..."></textarea><small class="muted">Please do not include private or sensitive personal information.</small><button class="btn full" type="submit">Submit report →</button></form></div></main><footer>Thank you for helping your community.</footer></body></html>
<?php require_once "config.php"; ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>EcoSmart | Cleaner Communities</title><link rel="stylesheet" href="assets/style.css">
</head>
<body>
<nav class="nav"><a class="brand" href="index.php">🌿 EcoSmart</a><div class="navlinks">
<a href="#how">How it works</a><a href="#impact">Our mission</a>
<?php if(isset($_SESSION['user_id'])): ?><a class="btn btn-small" href="dashboard.php">Dashboard</a>
<?php else: ?><a href="login.php">Login</a><a class="btn btn-small" href="register.php">Join EcoSmart</a><?php endif; ?>
</div></nav>
<header class="hero">
<div class="hero-copy"><span class="eyebrow">SMALL ACTIONS. BIG IMPACT.</span>
<h1>Make your city<br><span>cleaner and greener.</span></h1>
<p>Report waste in your neighbourhood, follow its progress and earn points for helping build a cleaner community.</p>
<div class="actions"><a class="btn" href="register.php">Get started →</a><a class="btn btn-light" href="#how">Explore how it works</a></div>
<div class="trust">♻️ Community powered&nbsp; • &nbsp;🌱 Greener tomorrow</div></div>
<div class="hero-art"><div class="art-circle">🌎</div><div class="floating-card">♻️ <b>Report waste</b><small>Make a difference today</small></div><div class="leaf leaf-one">🍃</div><div class="leaf leaf-two">🌿</div></div>
</header>
<section id="how" class="section"><div class="section-heading"><span class="eyebrow">HOW IT WORKS</span><h2>Three steps to a cleaner place</h2><p>Anyone can take part. Start with one small action.</p></div>
<div class="features"><article class="feature"><div class="feature-icon">📍</div><h3>1. Report</h3><p>Tell the community about a waste issue and share its location.</p></article>
<article class="feature"><div class="feature-icon">🧹</div><h3>2. Take action</h3><p>Our admin team reviews reports and updates their progress.</p></article>
<article class="feature"><div class="feature-icon">🏆</div><h3>3. Earn points</h3><p>Receive reward points when your reported issue is resolved.</p></article></div></section>
<section id="impact" class="impact"><div><span class="eyebrow">OUR MISSION</span><h2>Cleaner streets begin with us.</h2><p>EcoSmart connects residents with a simple reporting process to make local waste problems visible and easier to manage.</p><a class="btn btn-white" href="register.php">Become a community helper →</a></div><div class="impact-emoji">🌳</div></section>
<footer>© <?php echo date('Y'); ?> EcoSmart. Built for a cleaner tomorrow.</footer>
</body></html>
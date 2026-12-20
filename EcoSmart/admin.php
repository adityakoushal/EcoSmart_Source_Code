<?php
require_once "config.php"; require_login();
if(!is_admin()){http_response_code(403);exit("Access denied. Admin accounts only.");}
if($_SERVER["REQUEST_METHOD"]==="POST"){
    $id=(int)($_POST["report_id"]??0); $status=$_POST["status"]??"";
    if(in_array($status,["Pending","In Progress","Resolved"],true)){
        $stmt=$pdo->prepare("UPDATE reports SET status=?, points=IF(?='Resolved',10,0) WHERE id=?"); $stmt->execute([$status,$status,$id]);
    }
    header("Location: admin.php");exit;
}
$reports=$pdo->query("SELECT reports.*,users.name,users.email FROM reports JOIN users ON users.id=reports.user_id ORDER BY reports.created_at DESC")->fetchAll();
?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Admin | EcoSmart</title><link rel="stylesheet" href="assets/style.css"></head><body><nav class="nav"><a class="brand" href="index.php">🌿 EcoSmart</a><div class="navlinks"><a href="dashboard.php">Dashboard</a><a href="logout.php">Logout</a></div></nav>
<main class="container"><div class="page-title"><div><span class="eyebrow">MANAGEMENT</span><h1>Admin panel</h1><p class="muted">Review community reports and update their status.</p></div></div>
<div class="panel"><div class="table-wrap"><table><thead><tr><th>Reporter</th><th>Category</th><th>Location / description</th><th>Status</th><th>Update</th></tr></thead><tbody>
<?php foreach($reports as $r): ?><tr><td><?php echo e($r["name"]); ?><small class="block muted"><?php echo e($r["email"]); ?></small></td><td><?php echo e($r["category"]); ?></td><td><?php echo e($r["location"]); ?><small class="block muted"><?php echo e($r["description"]); ?></small></td><td><span class="status"><?php echo e($r["status"]); ?></span></td><td><form class="inline-form" method="post"><input type="hidden" name="report_id" value="<?php echo (int)$r["id"]; ?>"><select name="status"><option <?php if($r["status"]==="Pending")echo "selected"; ?>>Pending</option><option <?php if($r["status"]==="In Progress")echo "selected"; ?>>In Progress</option><option <?php if($r["status"]==="Resolved")echo "selected"; ?>>Resolved</option></select><button class="btn btn-small">Save</button></form></td></tr><?php endforeach; ?>
<?php if(!$reports): ?><tr><td colspan="5">No reports submitted yet.</td></tr><?php endif; ?></tbody></table></div></div></main><footer>EcoSmart administration</footer></body></html>
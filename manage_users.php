<?php
session_start();
include 'db.php';

if(!isset($_SESSION['user']) || $_SESSION['user']['user_type']!='admin'){
    header("Location: login.php");
    exit;
}

// تغيير الصلاحية
if(isset($_GET['make_admin'])){
    $id = $_GET['make_admin'];
    $stmt = $conn->prepare("UPDATE users SET user_type='admin' WHERE id=?");
    $stmt->execute([$id]);
}

if(isset($_GET['make_user'])){
    $id = $_GET['make_user'];
    $stmt = $conn->prepare("UPDATE users SET user_type='user' WHERE id=?");
    $stmt->execute([$id]);
}

$users = $conn->query("SELECT * FROM users")->fetchAll(PDO::FETCH_ASSOC);
?>

<link rel="stylesheet" href="style.css">

<div class="card">
<h2>Manage Users</h2>
<a href="admin.php"><button>Back to Admin</button></a>

<table style="width:100%;color:silver;border-collapse:collapse;">
<tr>
<th>ID</th>
<th>Name</th>
<th>Email</th>
<th>Type</th>
<th>Action</th>
</tr>

<?php foreach($users as $u){ ?>
<tr>
<td><?= $u['id'] ?></td>
<td><?= $u['name'] ?></td>
<td><?= $u['email'] ?></td>
<td><?= $u['user_type'] ?></td>
<td>
<?php if($u['user_type']=='user'){ ?>
<a href="?make_admin=<?= $u['id'] ?>"><button>Make Admin</button></a>
<?php } else { ?>
<a href="?make_user=<?= $u['id'] ?>"><button>Make User</button></a>
<?php } ?>
</td>
</tr>
<?php } ?>
</table>
</div>

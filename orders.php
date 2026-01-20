<?php
session_start();
include 'db.php';
if(!isset($_SESSION['user']) || $_SESSION['user']['user_type']!='admin'){
    header("Location: login.php");
    exit;
}

// عرض جميع الطلبات مع اسم المستخدم
$orders = $conn->query("SELECT orders.*, users.name AS user_name FROM orders JOIN users ON orders.user_id=users.id")->fetchAll(PDO::FETCH_ASSOC);
?>

<link rel="stylesheet" href="style.css">
<div class="card">
<h2>الطلبات</h2>
<div style="margin-bottom:20px;">
<a href="admin.php"><button>رجوع للوحة المدير</button></a>
</div>

<table style="width:100%;color:silver;border-collapse:collapse;">
<tr><th>ID</th><th>المستخدم</th><th>تاريخ الطلب</th></tr>
<?php foreach($orders as $o){ ?>
<tr>
<td><?php echo $o['id']; ?></td>
<td><?php echo $o['user_name']; ?></td>
<td><?php echo $o['order_date']; ?></td>
</tr>
<?php } ?>
</table>
</div>

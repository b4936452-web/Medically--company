<?php
session_start();
include 'db.php';
if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit;
}
$user_id = $_SESSION['user']['id'];

$orders = $conn->prepare("SELECT * FROM orders WHERE user_id=? ORDER BY order_date DESC");
$orders->execute([$user_id]);
$orders = $orders->fetchAll(PDO::FETCH_ASSOC);
?>

<link rel="stylesheet" href="style.css">
<div class="card">
<h2>My Orders</h2>
<a href="dashboard.php"><button>Back to Dashboard</button></a>

<?php if(count($orders)==0){ echo "<p>No orders yet</p>"; } else { ?>
<table style="width:100%;color:silver;border-collapse:collapse;">
<tr><th>ID</th><th>Order Date</th></tr>
<?php foreach($orders as $o){ ?>
<tr>
<td><?php echo $o['id']; ?></td>
<td><?php echo $o['order_date']; ?></td>
</tr>
<?php } ?>
</table>
<?php } ?>
</div>

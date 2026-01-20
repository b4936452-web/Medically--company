<?php
session_start();
include "db.php";
if($_SESSION['user']['user_type']!='admin'){ exit; }

if(isset($_POST['add'])){
 $conn->prepare("INSERT INTO invoices(order_id,total) VALUES(?,?)")
 ->execute([$_POST['order'],$_POST['total']]);
}

if(isset($_GET['del'])){
 $conn->prepare("DELETE FROM invoices WHERE id=?")->execute([$_GET['del']]);
}

$i=$conn->query("SELECT * FROM invoices")->fetchAll();
?>
<link rel="stylesheet" href="style.css">

<div class="card">
<h2>Invoices</h2>

<form method="post">
<input name="order" placeholder="Order ID">
<input name="total" type="number" placeholder="Total">
<button name="add">Add Invoice</button>
</form>
</div>

<div class="card" style="width:90%;">
<table width="100%" border="1">
<tr><th>Order</th><th>Total</th><th>Action</th></tr>
<?php foreach($i as $x){ ?>
<tr>
<td><?= $x['order_id']?></td>
<td><?= $x['total']?></td>
<td><a href="?del=<?= $x['id']?>">Delete</a></td>
</tr>
<?php } ?>
</table>
</div>

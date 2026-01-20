<?php
session_start();
include "db.php";

$uid=$_SESSION['user']['id'];

// ADD
if(isset($_POST['add'])){
    $conn->prepare("INSERT INTO orders(user_id,order_date) VALUES(?,?)")
    ->execute([$uid,date("Y-m-d")]);
    header("Location: user_orders.php");
}

// DELETE
if(isset($_GET['del'])){
    $conn->prepare("DELETE FROM orders WHERE id=? AND user_id=?")
    ->execute([$_GET['del'],$uid]);
    header("Location: user_orders.php");
}

// UPDATE
if(isset($_POST['update'])){
    $conn->prepare("UPDATE orders SET order_date=? WHERE id=? AND user_id=?")
    ->execute([$_POST['order_date'],$_POST['id'],$uid]);
    header("Location: user_orders.php");
}

// GET FOR EDIT
$edit=null;
if(isset($_GET['edit'])){
    $e=$conn->prepare("SELECT * FROM orders WHERE id=? AND user_id=?");
    $e->execute([$_GET['edit'],$uid]);
    $edit=$e->fetch();
}

// GET ALL
$o=$conn->prepare("SELECT * FROM orders WHERE user_id=?");
$o->execute([$uid]);
$data=$o->fetchAll();
?>
<link rel="stylesheet" href="style.css">

<style>
.btn{
    background:#2c2c2c;
    color:silver;
    border:1px solid silver;
    padding:6px 10px;
    border-radius:6px;
    cursor:pointer;
    margin:2px;
}
.btn:hover{background:#444;}
</style>

<div class="card">
<h2>My Orders</h2>

<form method="post">
<input type="hidden" name="id" value="<?= $edit['id'] ?? '' ?>">

<?php if($edit){ ?>
<input type="date" name="order_date" required value="<?= $edit['order_date'] ?>">
<button class="btn" name="update">Update Order</button>
<?php } else { ?>
<button class="btn" name="add">Add Order</button>
<?php } ?>

</form>
</div>

<div class="card" style="width:90%;">
<table width="100%" border="1">
<tr><th>Date</th><th>Action</th></tr>

<?php foreach($data as $x){ ?>
<tr>
<td><?= $x['order_date']?></td>
<td>

<form method="get" style="display:inline;">
<button class="btn" name="edit" value="<?= $x['id']?>">Edit</button>
</form>

<form method="get" style="display:inline;">
<button class="btn" name="del" value="<?= $x['id']?>" onclick="return confirm('Delete?')">Delete</button>
</form>

</td>
</tr>
<?php } ?>

</table>
</div>

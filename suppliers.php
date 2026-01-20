<?php
session_start();
include "db.php";

if($_SESSION['user']['user_type']!='admin'){ exit; }

// ADD
if(isset($_POST['add'])){
    if(empty($_POST['name']) || empty($_POST['phone']) || empty($_POST['country'])){
        echo "All fields required";
    }else{
        $stmt=$conn->prepare("INSERT INTO suppliers(name,phone,country) VALUES(?,?,?)");
        $stmt->execute([$_POST['name'],$_POST['phone'],$_POST['country']]);
        header("Location: suppliers.php");
    }
}

// DELETE
if(isset($_GET['del'])){
    $conn->prepare("DELETE FROM suppliers WHERE id=?")->execute([$_GET['del']]);
    header("Location: suppliers.php");
}

// UPDATE
if(isset($_POST['update'])){
    $stmt=$conn->prepare("UPDATE suppliers SET name=?, phone=?, country=? WHERE id=?");
    $stmt->execute([$_POST['name'],$_POST['phone'],$_POST['country'],$_POST['id']]);
    header("Location: suppliers.php");
}

// GET ONE FOR EDIT
$edit=null;
if(isset($_GET['edit'])){
    $e=$conn->prepare("SELECT * FROM suppliers WHERE id=?");
    $e->execute([$_GET['edit']]);
    $edit=$e->fetch();
}

$data=$conn->query("SELECT * FROM suppliers")->fetchAll();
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
.btn:hover{
    background:#444;
}
</style>


<div class="card">
<h2>Suppliers</h2>

<form method="post">
<input type="hidden" name="id" value="<?= $edit['id'] ?? '' ?>">

<input name="name" placeholder="Name" required value="<?= $edit['name'] ?? '' ?>">
<input name="phone" placeholder="Phone" required value="<?= $edit['phone'] ?? '' ?>">
<input name="country" placeholder="Country" required value="<?= $edit['country'] ?? '' ?>">

<?php if($edit){ ?>
<button name="update">Update Supplier</button>
<?php } else { ?>
<button name="add">Add Supplier</button>
<?php } ?>

</form>
</div>

<div class="card" style="width:90%;">
<table width="100%" border="1">
<tr>
<th>Name</th>
<th>Phone</th>
<th>Country</th>
<th>Action</th>
</tr>

<?php foreach($data as $s){ ?>
<tr>
<td><?= $s['name']?></td>
<td><?= $s['phone']?></td>
<td><?= $s['country']?></td>
<td>
<form method="get" style="display:inline;">
<button class="btn" name="edit" value="<?= $s['id']?>">Edit</button>
</form>

<form method="get" style="display:inline;">
<button class="btn" name="del" value="<?= $s['id']?>" onclick="return confirm('Delete?')">Delete</button>
</form>
</td>

</tr>
<?php } ?>

</table>
</div>

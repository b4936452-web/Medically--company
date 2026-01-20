<?php
session_start();
include "db.php";
if($_SESSION['user']['user_type']!='admin'){ exit; }

$suppliers = $conn->query("SELECT * FROM suppliers")->fetchAll();

if(isset($_POST['add'])){
 $stmt=$conn->prepare("INSERT INTO products(name,price,quantity,supplier_id) VALUES(?,?,?,?)");
 $stmt->execute([
   $_POST['name'],
   $_POST['price'],
   $_POST['qty'],
   $_POST['supplier']
 ]);
}

if(isset($_GET['del'])){
 $conn->prepare("DELETE FROM products WHERE id=?")->execute([$_GET['del']]);
}

$p=$conn->query("SELECT products.*, suppliers.name AS sname 
FROM products 
JOIN suppliers ON products.supplier_id=suppliers.id")->fetchAll();
?>

<link rel="stylesheet" href="style.css">

<div class="card">
<h2>Products</h2>

<form method="post">
<input name="name" placeholder="Name" required>
<input name="price" type="number" placeholder="Price" required>
<input name="qty" type="number" placeholder="Quantity" required>

<select name="supplier" required>
<?php foreach($suppliers as $s){ ?>
<option value="<?= $s['id']?>"><?= $s['name']?></option>
<?php } ?>
</select>

<button name="add">Add Product</button>
</form>
</div>

<div class="card" style="width:90%;">
<table width="100%" border="1">
<tr><th>Name</th><th>Price</th><th>Qty</th><th>Supplier</th><th>Action</th></tr>
<?php foreach($p as $x){ ?>
<tr>
<td><?= $x['name']?></td>
<td><?= $x['price']?></td>
<td><?= $x['quantity']?></td>
<td><?= $x['sname']?></td>
<td><a href="?del=<?= $x['id']?>">Delete</a></td>
</tr>
<?php } ?>
</table>
</div>

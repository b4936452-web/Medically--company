<?php
session_start();
include 'db.php';
if(!isset($_SESSION['user']) || $_SESSION['user']['user_type']!='admin'){
    header("Location: login.php");
    exit;
}

// Stats
$totalUsers = $conn->query("SELECT COUNT(*) FROM users")->fetchColumn();
$totalSuppliers = $conn->query("SELECT COUNT(*) FROM suppliers")->fetchColumn();
$totalProducts = $conn->query("SELECT COUNT(*) FROM products")->fetchColumn();
$totalOrders = $conn->query("SELECT COUNT(*) FROM orders")->fetchColumn();
$totalInvoices = $conn->query("SELECT COUNT(*) FROM invoices")->fetchColumn();
?>

<link rel="stylesheet" href="style.css">

<div class="card">
<h2>Welcome Admin <?php echo $_SESSION['user']['name']; ?></h2>

<!-- Small Image Space -->
<div style="text-align:center;margin:10px 0;">
    <img src="admin photo.png" style="width:90px;height:90px;border-radius:70%;border:2px solid silver;">
</div>

<h3>General Statistics:</h3>
<ul style="text-align:left;">
<li>Total Users: <?php echo $totalUsers; ?></li>
<li>Total Suppliers: <?php echo $totalSuppliers; ?></li>
<li>Total Products: <?php echo $totalProducts; ?></li>
<li>Total Orders: <?php echo $totalOrders; ?></li>
<li>Total Invoices: <?php echo $totalInvoices; ?></li>
</ul>

<h3>Management Tools:</h3>
<div style="display:flex;flex-direction:column;gap:10px;">
<a href="suppliers.php"><button>Manage Suppliers</button></a>
<a href="products.php"><button>Manage Products</button></a>
<a href="orders.php"><button>View Orders</button></a>
<a href="invoices.php"><button>Manage Invoices</button></a>
<a href="manage_users.php"><button>Manage Users</button></a>
<a href="logout.php"><button>Logout</button></a>
</div>
</div>

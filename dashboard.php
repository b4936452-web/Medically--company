<?php
session_start();
include 'db.php';

if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user']['id'];

// User stats
$totalOrders = $conn->prepare("SELECT COUNT(*) FROM orders WHERE user_id=?");
$totalOrders->execute([$user_id]);
$totalOrders = $totalOrders->fetchColumn();

$totalInvoices = $conn->prepare("SELECT COUNT(*) FROM invoices 
JOIN orders ON invoices.order_id=orders.id WHERE orders.user_id=?");
$totalInvoices->execute([$user_id]);
$totalInvoices = $totalInvoices->fetchColumn();
?>

<link rel="stylesheet" href="style.css">

<div class="card">

<h2>Welcome <?php echo $_SESSION['user']['name']; ?></h2>

<!-- Small Image Space -->
<div style="text-align:center;margin:10px 0;">
    <img src="photo.png" style="width:90px;height:90px;border-radius:70%;border:2px solid silver;">
</div>

<h3>Your Statistics:</h3>
<ul style="text-align:left;">
<li>Total Orders: <?php echo $totalOrders; ?></li>
<li>Total Invoices: <?php echo $totalInvoices; ?></li>
</ul>

<h3>Navigation:</h3>
<div style="display:flex;flex-direction:column;gap:10px;">
<a href="user_orders.php"><button>My Orders</button></a>
<a href="user_invoices.php"><button>My Invoices</button></a>
<a href="products.php"><button>View Products</button></a>
<a href="logout.php"><button>Logout</button></a>
</div>

</div>

<?php
session_start();
include 'db.php';

if(isset($_POST['login'])){
    $email = $_POST['email']; 
    $pass = $_POST['password'];
    $stmt = $conn->prepare("SELECT * FROM users WHERE email=?");
    $stmt->execute([$email]);

    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if($user &&     password_verify($pass,$user['password'])){
        $_SESSION['user']=$user;
        if($user['user_type']=='admin'){
            header("Location: admin.php");
        } else {
            header("Location: dashboard.php");
        }
        exit;
    } else {
        $msg = "Email or password is incorrect";
    }
}
?>

<link rel="stylesheet" href="style.css">
<div class="card">
<h2>Login</h2>
<?php if(isset($msg)) echo "<p style='color:red;text-align:center;'>$msg</p>"; ?>
<form method="POST">
<input type="email" name="email" placeholder="Email" required>
<input type="password" name="password" placeholder="Password" required>
<button name="login">Login</button>
</form>
<a href="register.php">Create new account</a>
</div>

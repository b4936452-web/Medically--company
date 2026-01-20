<?php
session_start();
include 'db.php';

if(isset($_POST['register'])){
    $name = $_POST['name'];
    $email = $_POST['email'];
    $pass = password_hash($_POST['password'],PASSWORD_DEFAULT);

    $check = $conn->prepare("SELECT * FROM users WHERE email=?");
    $check->execute([$email]);

    if($check->rowCount()>0){
        $msg = "Email already registered";
    } else {
        $stmt = $conn->prepare("INSERT INTO users(name,email,password) VALUES(?,?,?)");
        $stmt->execute([$name,$email,$pass]);
        $msg = "Account created successfully";
    }
}
?>

<link rel="stylesheet" href="style.css">
<div class="card">
<h2>Register</h2>
<?php if(isset($msg)) echo "<p style='color:lightgreen;text-align:center;'>$msg</p>"; ?>
<form method="POST">
<input type="text" name="name" placeholder="Name" required>
<input type="email" name="email" placeholder="Email" required>
<input type="password" name="password" placeholder="Password" required>
<button name="register">Register</button>
</form>
<a href="login.php">Already have an account? Login</a>
</div>

<?php include 'db.php'; ?>
<!DOCTYPE html>
<html>
<head>
<meta name="viewport" content="width=device-width, initial-scale=1">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">
<h2>Login</h2>
<form method="POST">
<input class="form-control mb-2" name="email" required>
<input class="form-control mb-2" type="password" name="password" required>
<button class="btn btn-success" name="login">Login</button>
</form>
<?php
if(isset($_POST['login'])){
$res=$conn->query("SELECT * FROM users WHERE email='$_POST[email]'");
$user=$res->fetch_assoc();
if($user && password_verify($_POST['password'],$user['password'])){
$_SESSION['user']=$user;
header("Location: dashboard.php");
}else echo "Invalid";
}
?>
</body>
</html>
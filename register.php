<?php include 'db.php'; ?>
<form method="POST" class="container mt-5">
<h2>Register</h2>
<input class="form-control mb-2" name="name">
<input class="form-control mb-2" name="email">
<input class="form-control mb-2" type="password" name="password">
<select class="form-control mb-2" name="role">
<option>staff</option>
<option>admin</option>
</select>
<button class="btn btn-primary" name="reg">Register</button>
</form>
<?php
if(isset($_POST['reg'])){
$p=password_hash($_POST['password'],PASSWORD_DEFAULT);
$conn->query("INSERT INTO users(name,email,password,role)
VALUES('$_POST[name]','$_POST[email]','$p','$_POST[role]')");
}
?>
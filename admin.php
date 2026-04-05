<?php include 'db.php'; if($_SESSION['user']['role']!='admin') die('Access denied'); ?>
<h2>Admin Panel</h2>
<?php
$res=$conn->query("SELECT * FROM users");
while($u=$res->fetch_assoc()){
echo $u['name']." - ".$u['role']."<br>";
}
?>
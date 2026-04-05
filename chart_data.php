<?php include 'db.php';
$res=$conn->query("SELECT department,value FROM cmi");
$labels=[]; $values=[];
while($row=$res->fetch_assoc()){
$labels[]=$row['department'];
$values[]=$row['value'];
}
echo json_encode(['labels'=>$labels,'values'=>$values]);
?>

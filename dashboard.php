<?php include 'db.php'; if(!isset($_SESSION['user'])) header("Location: login.php"); ?>
<!DOCTYPE html>
<html>
<head>
<meta name="viewport" content="width=device-width, initial-scale=1">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
<?php include 'navbar.php'; ?>
<div class="container mt-4">
<h3>Welcome <?=$_SESSION['user']['name']?> (<?=$_SESSION['user']['role']?>)</h3>

<div class="row">
<div class="col-md-6">
<form method="POST">
<h5>Add Report</h5>
<input class="form-control mb-2" name="title">
<input class="form-control mb-2" name="year">
<textarea class="form-control mb-2" name="content"></textarea>
<button class="btn btn-primary" name="addR">Add</button>
</form>
</div>

<div class="col-md-6">
<form method="POST">
<h5>Add CMI</h5>
<input class="form-control mb-2" name="department">
<input class="form-control mb-2" name="indicator">
<input class="form-control mb-2" name="value">
<input class="form-control mb-2" name="year">
<button class="btn btn-success" name="addC">Add</button>
</form>
</div>
</div>

<?php
if(isset($_POST['addR'])){
$conn->query("INSERT INTO reports(title,year,content)
VALUES('$_POST[title]','$_POST[year]','$_POST[content]')");
}
if(isset($_POST['addC'])){
$conn->query("INSERT INTO cmi(department,indicator,value,year)
VALUES('$_POST[department]','$_POST[indicator]','$_POST[value]','$_POST[year]')");
}
?>

<h4 class="mt-4">CMI Chart</h4>
<canvas id="chart"></canvas>

<script>
fetch('chart_data.php')
.then(res=>res.json())
.then(data=>{
new Chart(document.getElementById('chart'),{
type:'bar',
data:{labels:data.labels,datasets:[{label:'CMI',data:data.values}]}
});
});
</script>

<a href="report_pdf.php" class="btn btn-danger mt-3">Download PDF Report</a>

</div>
</body>
</html>
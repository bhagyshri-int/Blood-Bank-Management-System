<?php
include 'db.php';

$result = mysqli_query($conn, "CALL get_donors_by_blood('A+')");
?>

<!DOCTYPE html>
<html>
<head>
<title>Stored Procedure</title>

<style>
body { margin:0; font-family:'Segoe UI'; background:linear-gradient(to right,#e3f2fd,#fce4ec); }
header { background:#c62828; color:white; padding:15px; text-align:center; font-size:22px; }
.container { width:80%; margin:30px auto; background:white; padding:20px; border-radius:10px; box-shadow:0 4px 10px rgba(0,0,0,0.1); }
h2 { text-align:center; }
table { width:100%; border-collapse:collapse; margin-top:20px; }
th,td { padding:10px; text-align:center; border-bottom:1px solid #ddd; }
th { background:#1976d2; color:white; }
tr:hover { background:#f1f1f1; }
.back { display:block; width:200px; margin:20px auto; text-align:center; background:#777; color:white; padding:10px; border-radius:5px; text-decoration:none; }
</style>

</head>

<body>

<header>Stored Procedure</header>

<div class="container">

<h2>Donors with Blood Group A+</h2>

<table>
<tr>
<th>Donor Name</th>
<th>Blood Group</th>
</tr>

<?php while($row = mysqli_fetch_assoc($result)) { ?>
<tr>
<td><?php echo $row['donor_name']; ?></td>
<td><?php echo $row['blood_group']; ?></td>
</tr>
<?php } ?>

</table>

<a href="menu.html" class="back">Back to Menu</a>

</div>

</body>
</html>
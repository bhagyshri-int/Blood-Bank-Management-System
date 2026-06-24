<?php
include 'db.php';

$sql = "SELECT donor_name
        FROM donor
        WHERE blood_group NOT IN (
            SELECT blood_group FROM patient
        )";

$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html>
<head>
<title>Set MINUS</title>
<style>
body { margin:0; font-family:'Segoe UI'; background:linear-gradient(to right,#e3f2fd,#fce4ec); }
header { background:#c62828; color:white; padding:15px; text-align:center; }
.container { width:60%; margin:30px auto; background:white; padding:20px; border-radius:10px; }
table { width:100%; border-collapse:collapse; }
th,td { padding:10px; text-align:center; border-bottom:1px solid #ddd; }
th { background:#1976d2; color:white; }
.back { display:block; width:200px; margin:20px auto; text-align:center; background:#777; color:white; padding:10px; border-radius:5px; text-decoration:none; }
</style>
</head>

<body>

<header>Set Operation (MINUS)</header>

<div class="container">

<h2>Donors Not Matching Patients</h2>

<table>
<tr><th>Donor Name</th></tr>

<?php while($row = mysqli_fetch_assoc($result)) { ?>
<tr><td><?php echo $row['donor_name']; ?></td></tr>
<?php } ?>

</table>

<a href="menu.html" class="back">Back to Menu</a>

</div>
</body>
</html>
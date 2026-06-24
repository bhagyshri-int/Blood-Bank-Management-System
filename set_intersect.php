<?php
include 'db.php';

// INTERSECT using JOIN (MySQL workaround)
$sql = "SELECT DISTINCT d.donor_name
        FROM donor d
        INNER JOIN patient p
        ON d.blood_group = p.blood_group";

$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Set INTERSECT</title>

<style>
body {
    margin:0;
    font-family:'Segoe UI';
    background:linear-gradient(to right,#e3f2fd,#fce4ec);
}

header {
    background:#c62828;
    color:white;
    padding:18px;
    text-align:center;
    font-size:22px;
}

.container {
    width:60%;
    margin:40px auto;
    background:white;
    padding:25px;
    border-radius:12px;
    box-shadow:0 4px 12px rgba(0,0,0,0.1);
    text-align:center;
}

h2 {
    margin-bottom:20px;
}

table {
    width:100%;
    border-collapse:collapse;
}

th, td {
    padding:12px;
    text-align:center;
    border-bottom:1px solid #ddd;
}

th {
    background:#1976d2;
    color:white;
}

tr:hover {
    background:#f1f1f1;
}

.back {
    display:inline-block;
    margin-top:20px;
    background:#555;
    color:white;
    padding:10px 20px;
    border-radius:5px;
    text-decoration:none;
    transition:0.3s;
}

.back:hover {
    background:#222;
}
</style>

</head>

<body>

<header>Set Operation - INTERSECT</header>

<div class="container">

<h2>Matching Blood Groups (Donor & Patient)</h2>

<table>
<tr><th>Donor Name</th></tr>

<?php
if(mysqli_num_rows($result) > 0){
    while($row = mysqli_fetch_assoc($result)){
        echo "<tr><td>{$row['donor_name']}</td></tr>";
    }
} else {
    echo "<tr><td>No Matching Data Found</td></tr>";
}
?>

</table>

<a href="menu.html" class="back">Back to Menu</a>

</div>

</body>
</html>
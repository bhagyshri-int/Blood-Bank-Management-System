<?php
include 'db.php';

// Aggregate + GROUP BY query
$sql = "SELECT blood_group,
               COUNT(*) AS total_records,
               SUM(units) AS total_units
        FROM donated_blood
        GROUP BY blood_group";

$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Aggregate Report</title>

<style>
body {
    margin: 0;
    font-family: 'Segoe UI', sans-serif;
    background: linear-gradient(to right, #e3f2fd, #fce4ec);
}

header {
    background: #c62828;
    color: white;
    padding: 18px;
    text-align: center;
    font-size: 22px;
    letter-spacing: 1px;
}

.container {
    width: 80%;
    margin: 40px auto;
    background: white;
    padding: 30px;
    border-radius: 12px;
    box-shadow: 0 6px 15px rgba(0,0,0,0.1);
    text-align: center;
}

h2 {
    margin-bottom: 20px;
    color: #333;
}

table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 20px;
}

th, td {
    padding: 12px;
    text-align: center;
    border-bottom: 1px solid #ddd;
}

th {
    background-color: #1976d2;
    color: white;
    font-size: 16px;
}

tr:hover {
    background-color: #f1f1f1;
}

.back {
    display: inline-block;
    margin-top: 25px;
    padding: 10px 20px;
    background: #555;
    color: white;
    border-radius: 6px;
    text-decoration: none;
    transition: 0.3s;
}

.back:hover {
    background: #222;
}
</style>

</head>

<body>

<header>
    Aggregate Function (GROUP BY)
</header>

<div class="container">

<h2>Blood Donation Summary</h2>

<table>
<tr>
<th>Blood Group</th>
<th>Total Records (COUNT)</th>
<th>Total Units (SUM)</th>
</tr>

<?php
if(mysqli_num_rows($result) > 0){
    while($row = mysqli_fetch_assoc($result)){
        echo "<tr>
                <td>{$row['blood_group']}</td>
                <td>{$row['total_records']}</td>
                <td>{$row['total_units']}</td>
              </tr>";
    }
} else {
    echo "<tr><td colspan='3'>No Data Available</td></tr>";
}
?>

</table>

<a href="menu.html" class="back">Back to Menu</a>

</div>

</body>
</html>
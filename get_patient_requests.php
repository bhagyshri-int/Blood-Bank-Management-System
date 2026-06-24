<?php
include 'db.php';

// Nested query (subquery)
$sql = "SELECT DISTINCT patient_name, blood_group
        FROM patient
        WHERE blood_group IN (
            SELECT blood_group 
            FROM donated_blood 
            WHERE units > 1
        )";

$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html>
<head>
<title>Patient Requests</title>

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
}

.container {
    width: 80%;
    margin: 40px auto;
    background: white;
    padding: 25px;
    border-radius: 12px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
}

h2 {
    text-align: center;
    margin-bottom: 20px;
}

table {
    width: 100%;
    border-collapse: collapse;
}

th, td {
    padding: 12px;
    text-align: center;
    border-bottom: 1px solid #ddd;
}

th {
    background-color: #1976d2;
    color: white;
}

tr:hover {
    background-color: #f1f1f1;
}

.back {
    display: block;
    margin: 25px auto;
    width: 200px;
    text-align: center;
    background: #555;
    color: white;
    padding: 10px;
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

<header>Nested Query</header>

<div class="container">

<h2>Patients with Matching Blood Availability</h2>

<table>
<tr>
<th>Patient Name</th>
<th>Blood Group</th>
</tr>

<?php
if(mysqli_num_rows($result) > 0){
    while($row = mysqli_fetch_assoc($result)){
        echo "<tr>
                <td>{$row['patient_name']}</td>
                <td>{$row['blood_group']}</td>
              </tr>";
    }
} else {
    echo "<tr><td colspan='2'>No Matching Records Found</td></tr>";
}
?>

</table>

<a href="menu.html" class="back">Back to Menu</a>

</div>

</body>
</html>
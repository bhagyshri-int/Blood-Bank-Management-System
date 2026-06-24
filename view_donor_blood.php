<?php
include 'db.php';

$sql = "SELECT * FROM donor_blood_view";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html>
<head>
<title>Donor Blood View</title>

<style>
body {
    margin: 0;
    font-family: 'Segoe UI';
    background: linear-gradient(to right, #e3f2fd, #fce4ec);
}

/* Header */
header {
    background: #c62828;
    color: white;
    padding: 18px;
    text-align: center;
    font-size: 22px;
}

/* Container */
.container {
    width: 70%;
    margin: 40px auto;
    background: white;
    padding: 25px;
    border-radius: 12px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    overflow-x: auto;   /* important for small screens */
}

/* Title */
h2 {
    text-align: center;
    margin-bottom: 20px;
}

/* Table */
table {
    width: 100%;
    border-collapse: collapse;
    table-layout: fixed;  /* prevents stretching */
}

th, td {
    padding: 10px;
    text-align: center;
    border-bottom: 1px solid #ddd;
    word-wrap: break-word;
    font-size: 14px;
}

th {
    background: #1976d2;
    color: white;
}

tr:hover {
    background: #f1f1f1;
}

/* Column control (optional but improves look) */
th:nth-child(1), td:nth-child(1) { width: 25%; }
th:nth-child(2), td:nth-child(2) { width: 20%; }
th:nth-child(3), td:nth-child(3) { width: 15%; }
th:nth-child(4), td:nth-child(4) { width: 25%; }

/* Back button */
.back {
    display: block;
    width: 200px;
    margin: 20px auto;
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

<header>VIEW</header>

<div class="container">

<h2>Donor Blood Details</h2>

<table>
<tr>
    <th>Donor Name</th>
    <th>Blood Group</th>
    <th>Units</th>
    <th>Date</th>
</tr>

<?php
if (mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        echo "<tr>
                <td>{$row['donor_name']}</td>
                <td>{$row['blood_group']}</td>
                <td>{$row['units']}</td>
                <td>{$row['donation_date']}</td>
              </tr>";
    }
} else {
    echo "<tr><td colspan='4'>No Data Available</td></tr>";
}
?>

</table>

<a href="menu.html" class="back">Back to Menu</a>

</div>

</body>
</html>
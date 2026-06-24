<?php
include 'db.php';

$sql = "SELECT blood_group, SUM(units) AS total_units
        FROM donated_blood
        GROUP BY blood_group";

$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Blood Stock</title>

    <style>
        body {
            margin: 0;
            font-family: 'Segoe UI', sans-serif;
            background: linear-gradient(to right, #e3f2fd, #fce4ec);
        }

        header {
            background: #c62828;
            color: white;
            padding: 15px;
            text-align: center;
            font-size: 22px;
        }

        .container {
            width: 80%;
            margin: 30px auto;
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }

        h2 {
            text-align: center;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th, td {
            padding: 10px;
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
            margin: 20px auto;
            width: 200px;
            text-align: center;
            background: #777;
            color: white;
            padding: 10px;
            border-radius: 5px;
            text-decoration: none;
        }

        .back:hover {
            background: #555;
        }
    </style>
</head>

<body>

<header>
    Blood Stock (Aggregate)
</header>

<div class="container">

    <h2>Total Blood Units Available</h2>

    <table>
        <tr>
            <th>Blood Group</th>
            <th>Total Units</th>
        </tr>

        <?php while($row = mysqli_fetch_assoc($result)) { ?>
        <tr>
            <td><?php echo $row['blood_group']; ?></td>
            <td><?php echo $row['total_units']; ?></td>
        </tr>
        <?php } ?>

    </table>

    <a href="menu.html" class="back">Back to Menu</a>

</div>

</body>
</html>
<?php
include 'db.php';

$sql = "SELECT d.donor_name, db.blood_group, db.units, db.donation_date
        FROM donor d
        JOIN donated_blood db ON d.donor_id = db.donor_id";

$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Donated Blood</title>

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
            width: 85%;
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
    Donated Blood (JOIN)
</header>

<div class="container">

    <h2>Donor Blood Records</h2>

    <table>
        <tr>
            <th>Donor Name</th>
            <th>Blood Group</th>
            <th>Units</th>
            <th>Date</th>
        </tr>

        <?php while($row = mysqli_fetch_assoc($result)) { ?>
        <tr>
            <td><?php echo $row['donor_name']; ?></td>
            <td><?php echo $row['blood_group']; ?></td>
            <td><?php echo $row['units']; ?></td>
            <td><?php echo $row['donation_date']; ?></td>
        </tr>
        <?php } ?>

    </table>

    <a href="menu.html" class="back">Back to Menu</a>

</div>

</body>
</html>
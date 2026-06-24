<?php
include 'db.php';

$message = "";

// Update status when link clicked
if (isset($_GET['id'])) {
    $id = intval($_GET['id']); // safety

    if ($id > 0) {
        $sql = "UPDATE patient SET status='Completed' WHERE patient_id=$id";
        if (mysqli_query($conn, $sql)) {
            $message = "✔ Status Updated! Trigger Executed.";
        } else {
            $message = "❌ Error updating status.";
        }
    }
}

// Fetch data
$result = mysqli_query($conn, "SELECT * FROM patient");
?>

<!DOCTYPE html>

<html>
<head>
    <title>Update Status</title>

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

    .message {
        text-align: center;
        margin-bottom: 15px;
        color: green;
        font-weight: bold;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 15px;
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

    .btn {
        padding: 6px 10px;
        background-color: #4caf50;
        color: white;
        text-decoration: none;
        border-radius: 5px;
    }

    .btn:hover {
        background-color: #2e7d32;
    }

    .back {
        display: block;
        margin-top: 20px;
        text-align: center;
        text-decoration: none;
        background-color: #777;
        color: white;
        padding: 10px;
        border-radius: 5px;
        width: 200px;
        margin-left: auto;
        margin-right: auto;
    }

    .back:hover {
        background-color: #555;
    }
</style>

</head>

<body>

<header>
    Update Patient Status
</header>

<div class="container">

<h2>Patient List</h2>

<?php if ($message != "") echo "<div class='message'>$message</div>"; ?>

<table>
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Status</th>
        <th>Action</th>
    </tr>

    <?php while($row = mysqli_fetch_assoc($result)) { ?>
        <tr>
            <td><?php echo $row['patient_id']; ?></td>
            <td><?php echo $row['patient_name']; ?></td>
            <td><?php echo $row['status']; ?></td>
            <td>
                <a class="btn" href="update_status.php?id=<?php echo $row['patient_id']; ?>">
                    Mark Completed
                </a>
            </td>
        </tr>
    <?php } ?>

</table>

<a href="menu.html" class="back">Back to Menu</a>

</div>

</body>
</html>

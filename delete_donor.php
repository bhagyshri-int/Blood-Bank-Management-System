<?php
include 'db.php';

// DELETE OPERATION
if (isset($_GET['id'])) {
    $id = $_GET['id'];

    mysqli_query($conn, "DELETE FROM donor WHERE donor_id = $id");

    echo "<script>
            alert('Donor Deleted Successfully!');
            window.location.href='delete_donor.php';
          </script>";
}

// FETCH DATA
$result = mysqli_query($conn, "SELECT * FROM donor");
?>

<!DOCTYPE html>
<html>
<head>
<title>Delete Donor</title>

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

/* DELETE BUTTON */
.delete-btn {
    background: #e53935;
    color: white;
    padding: 6px 12px;
    border-radius: 5px;
    text-decoration: none;
}

.delete-btn:hover {
    background: #b71c1c;
}

/* BACK BUTTON */
.back {
    display: block;
    width: 200px;
    margin: 20px auto;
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

<header>Delete Donor</header>

<div class="container">

<h2>Donor Records</h2>

<table>
<tr>
    <th>ID</th>
    <th>Name</th>
    <th>Blood Group</th>
    <th>Contact</th>
    <th>Action</th>
</tr>

<?php
if (mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        echo "<tr>
                <td>{$row['donor_id']}</td>
                <td>{$row['donor_name']}</td>
                <td>{$row['blood_group']}</td>
                <td>{$row['contact']}</td>
                <td>
                    <a class='delete-btn'
                       onclick=\"return confirm('Are you sure you want to delete this donor?')\"
                       href='delete_donor.php?id={$row['donor_id']}'>
                       Delete
                    </a>
                </td>
              </tr>";
    }
} else {
    echo "<tr><td colspan='5'>No Records Found</td></tr>";
}
?>

</table>

<a href="menu.html" class="back">Back to Menu</a>

</div>

</body>
</html>

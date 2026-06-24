<?php
include 'db.php';

// Call stored procedure
$result = mysqli_query($conn, "CALL donor_total_units()");

// Fetch result safely
$row = mysqli_fetch_assoc($result);

// Free result and clear multiple result sets (important for procedures)
mysqli_free_result($result);
while(mysqli_more_results($conn) && mysqli_next_result($conn));
?>

<!DOCTYPE html>
<html>
<head>
<title>Cursor Result</title>

<style>
body {
    margin:0;
    font-family:'Segoe UI';
    background:linear-gradient(to right,#e3f2fd,#fce4ec);
}

header {
    background:#c62828;
    color:white;
    padding:15px;
    text-align:center;
    font-size:22px;
}

.container {
    width:50%;
    margin:40px auto;
    background:white;
    padding:30px;
    border-radius:10px;
    text-align:center;
    box-shadow:0 4px 10px rgba(0,0,0,0.1);
}

h2 {
    margin-bottom:20px;
}

.result {
    font-size: 20px;
    background: #e3f2fd;
    padding: 15px;
    border-radius: 8px;
    display: inline-block;
}

.back {
    display:block;
    width:200px;
    margin:20px auto;
    text-align:center;
    background:#777;
    color:white;
    padding:10px;
    border-radius:5px;
    text-decoration:none;
}

.back:hover {
    background:#555;
}
</style>

</head>

<body>

<header>Cursor & Handler</header>

<div class="container">

<h2>Total Units Calculation</h2>

<div class="result">
    Total Units Donated:
    <b>
        <?php 
        // Safe display
        echo isset($row['total_units']) ? $row['total_units'] : 0; 
        ?>
    </b>
</div>

<a href="menu.html" class="back">Back to Menu</a>

</div>

</body>
</html>
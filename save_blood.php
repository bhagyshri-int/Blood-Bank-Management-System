<?php
include "db.php";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $blood_bag_no = $conn->real_escape_string($_POST['blood_bag_no']);
    $blood_type = $conn->real_escape_string($_POST['blood_type']);
    $status = $conn->real_escape_string($_POST['status']);

    // Check if bag already exists
    $check_sql = "SELECT * FROM blood_stock WHERE blood_bag_no = '$blood_bag_no'";
    $result = $conn->query($check_sql);

    if ($result->num_rows > 0) {
        // Update existing record
        $sql = "UPDATE blood_stock SET blood_type = '$blood_type', status = '$status' 
                WHERE blood_bag_no = '$blood_bag_no'";
    } else {
        // Insert new record
        $sql = "INSERT INTO blood_stock (blood_bag_no, blood_type, status)
                VALUES ('$blood_bag_no', '$blood_type', '$status')";
    }

    if ($conn->query($sql) === TRUE) {
        echo "<script>
                alert('✅ Blood Stock Updated Successfully');
                window.location.href='ii.html';
              </script>";
    } else {
        echo "❌ Error: " . $conn->error;
    }
}

$conn->close();
?>
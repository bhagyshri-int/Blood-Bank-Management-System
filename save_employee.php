<?php
include "db.php";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $emp_name = $conn->real_escape_string($_POST['emp_name']);
    $contact = $conn->real_escape_string($_POST['contact']);
    $role = $conn->real_escape_string($_POST['role']);
    $email = $conn->real_escape_string($_POST['email']);

    $sql = "INSERT INTO employee (emp_name, contact, role, email)
            VALUES ('$emp_name', '$contact', '$role', '$email')";

    if ($conn->query($sql) === TRUE) {
        echo "<script>
                alert('✅ Employee Registered Successfully');
                window.location.href='ii.html';
              </script>";
    } else {
        echo "❌ Error: " . $conn->error;
    }
}

$conn->close();
?>
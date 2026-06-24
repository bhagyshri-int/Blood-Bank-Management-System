<?php
include "db.php";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $patient_name = $conn->real_escape_string($_POST['patient_name']);
    $gender = $conn->real_escape_string($_POST['gender']);
    $blood_group = $conn->real_escape_string($_POST['blood_group']);
    $units_required = intval($_POST['units_required']);
    $contact = $conn->real_escape_string($_POST['contact']);
    $address = $conn->real_escape_string($_POST['address']);

    $sql = "INSERT INTO patient (patient_name, gender, blood_group, units_required, contact, address)
            VALUES ('$patient_name', '$gender', '$blood_group', '$units_required', '$contact', '$address')";

    if ($conn->query($sql) === TRUE) {
        echo "<script>
                alert('✅ Patient Request Submitted Successfully');
                window.location.href='ii.html';
              </script>";
    } else {
        echo "❌ Error: " . $conn->error;
    }
}

$conn->close();
?>
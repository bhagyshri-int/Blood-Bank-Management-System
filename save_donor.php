<?php
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = $_POST['donor_name'];
    $gender = $_POST['gender'];
    $blood = $_POST['blood_group'];
    $contact = $_POST['contact'];
    $units = $_POST['units_donated'];
    $date = $_POST['donation_date'];
    $address = $_POST['address'];

    $sql = "INSERT INTO donor (donor_name, gender, blood_group, contact, units_donated, donation_date, address)
            VALUES ('$name', '$gender', '$blood', '$contact', '$units', '$date', '$address')";

    if (mysqli_query($conn, $sql)) {
        echo "Donor Added Successfully!";
    } else {
        echo "Error: " . mysqli_error($conn);
    }

} else {
    echo "Invalid request method";
}
?>
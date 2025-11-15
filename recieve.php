<?php
$title = "Create - Received";
require_once './includes/header.php';
require_once './db/conn.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Collect inputs
    $email       = $_POST['email']       ?? '';
    $address     = $_POST['address']     ?? '';
    $city        = $_POST['city']        ?? '';
    $province    = $_POST['province']    ?? '';
    $postal_code = $_POST['postal_code'] ?? '';

    // Escape (slides used mysqli_real_escape_string)
    $email       = mysqli_real_escape_string($conn, $email);
    $address     = mysqli_real_escape_string($conn, $address);
    $city        = mysqli_real_escape_string($conn, $city);
    $province    = mysqli_real_escape_string($conn, $province);
    $postal_code = mysqli_real_escape_string($conn, $postal_code);

    // Insert
    $sql = "INSERT INTO client_info (email, address, city, province, postalcode)
            VALUES ('$email', '$address', '$city', '$province', '$postal_code')";

    if (mysqli_query($conn, $sql)) {
        echo "<div class='alert alert-success'>Record added successfully!</div>";
        echo "<a class='btn btn-outline-secondary' href='viewrecords.php'>View Records</a>";
    } else {
        echo "<div class='alert alert-danger'>Error: " . mysqli_error($conn) . "</div>";
    }
} else {
    echo "<div class='alert alert-warning'>Invalid request.</div>";
}

require_once './includes/footer.php';

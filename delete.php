<?php
$title = "Delete Record";
require_once './includes/header.php';
require_once './db/conn.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // For safety, cast to int
    $client_id = isset($_POST['client_id']) ? (int)$_POST['client_id'] : 0;

    if ($client_id > 0) {
        $sql = "DELETE FROM client_info WHERE client_id = $client_id";
        if (mysqli_query($conn, $sql)) {
            echo "<div class='alert alert-success'>Record with ID $client_id deleted successfully.</div>";
            echo "<a class='btn btn-outline-secondary' href='viewrecords.php'>Back to Records</a>";
        } else {
            echo "<div class='alert alert-danger'>Error deleting record: " . mysqli_error($conn) . "</div>";
        }
    } else {
        echo "<div class='alert alert-warning'>Please provide a valid Client ID.</div>";
    }
} else {
    echo "<div class='alert alert-warning'>Invalid request.</div>";
}

require_once './includes/footer.php';

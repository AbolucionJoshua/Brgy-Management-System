<?php
include 'connection.php';

if (isset($_GET['certificateid'])) {
    $certificateid = $_GET['certificateid'];

    $sql = "DELETE FROM newcertificate WHERE certificateid = $certificateid";
    $result = mysqli_query($con, $sql);

    if ($result) {
        header("location:dash.php?page=certificate");
        exit();
    } else {
        echo "Error deleting record: " . mysqli_error($con);
    }
}
?>
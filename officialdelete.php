<?php
include 'connection.php';

if (isset($_GET['officialid'])) {
    $officialid = $_GET['officialid'];

    $sql = "DELETE FROM newofficial WHERE officialid = $officialid";
    $result = mysqli_query($con, $sql);

    if ($result) {
        header("location:dash.php?page=officials");
        exit();
    } else {
        echo "Error deleting record: " . mysqli_error($con);
    }
}
?>
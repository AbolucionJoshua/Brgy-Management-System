<?php
include 'connection.php';

if (isset($_GET['resid'])) {
    $resid = $_GET['resid'];

    $sql = "DELETE FROM newresident WHERE resid = $resid";
    $result = mysqli_query($con, $sql);

    if ($result) {
        header("location:dash.php?page=resident");
        exit();
    } else {
        echo "Error deleting record: " . mysqli_error($con);
    }
}
?>

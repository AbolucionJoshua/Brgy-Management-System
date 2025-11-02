<?php
include 'connection.php';

if (isset($_GET['blotterid'])) {
    $blotterid = $_GET['blotterid'];

    $sql = "DELETE FROM newblotter WHERE blotterid = $blotterid";
    $result = mysqli_query($con, $sql);

    if ($result) {
        header("location:dash.php?page=blotter");
        exit();
    } else {
        echo "Error deleting record: " . mysqli_error($con);
    }
}
?>
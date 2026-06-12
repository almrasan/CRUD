<?php require "config.php" ?>
<?php


if (isset($_GET['id'])) {
          $id = $_GET['id'];


    $query = "DELETE FROM students WHERE id='$id'";

    $result = mysqli_query($con, $query);

    if (!$result) {
        die("Query Failed");
    } else {
        header("location:index.php?dlt_msg=Data Deleted Successfully");
        exit();
    }

}

?>
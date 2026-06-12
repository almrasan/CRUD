<?php require "header.php"; ?>
<?php require "config.php"; ?>

<?php

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    $query = "SELECT * FROM students WHERE id='$id'";
    $result = mysqli_query($con, $query);

    if (!$result) {
        die("Query Failed");
    } else {
        $row = mysqli_fetch_assoc($result);
    }
}

if (isset($_POST['up_stu'])) {

    $id = $_GET['id'];

    $name = $_POST['name'];
    $age = $_POST['age'];
    $district = $_POST['district'];

    $query = "UPDATE students 
              SET name='$name', age='$age', district='$district' 
              WHERE id='$id'";

    $result = mysqli_query($con, $query);

    if (!$result) {
        die("Query Failed");
    } else {
        header("location:index.php?up_msg=Data Updated Successfully");
        exit();
    }
}

?>

<div class="container mt-5">
    <form action="update.php?id=<?php echo $id; ?>" method="post">
        <div class="form-group">
            <label for="name">STUDENT NAME</label>
            <input class="form-control mt-2" type="text" name="name" placeholder="Student Name" value="<?php echo $row['name']; ?>">
        </div>
        <br>

        <div class="form-group">
            <label for="age">STUDENT AGE</label>
            <input class="form-control mt-2" type="text" name="age" placeholder="Student Age" value="<?php echo $row['age']; ?>">
        </div>
        <br>

        <div class="form-group">
            <label for="district">DISTRICT</label>
            <input class="form-control mt-2" type="text" name="district" placeholder="Student District" value="<?php echo $row['district']; ?>">
        </div>
        <br>

        <input type="submit" name="up_stu" class="btn btn-success" value="UPDATE">
    </form>
</div>

<?php require "footer.php"; ?>
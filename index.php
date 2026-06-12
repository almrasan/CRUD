<?php require "header.php" ?>
<?php require "config.php" ?>



<h4>Student Data</h4>
<input class="btn btn-primary float-end me-4 " type="button" value="ADD DATA" data-bs-toggle="modal" data-bs-target="#exampleModal">
<table class="table">
    <thead>
        <th>
        <th>NAME</th>
        <th>AGE</th>
        <th>DISTRIC</th>
        <th>UPDATE</th>
        <th>DELETE</th>
        </th>
    </thead>
    <tbody>

        <?php

        $query = "SELECT * FROM students";

        $result = mysqli_query($con, $query);

        if (!$result) {
            dir("query Filed");
        } else {

            while ($row = mysqli_fetch_assoc($result)) {
        ?>
                <tr>
                    <td><?php echo $row['id'] ?></td>
                    <td><?php echo $row['name'] ?></td>
                    <td><?php echo $row['age'] ?></td>
                    <td><?php echo $row['district'] ?></td>
                    
                    <td><a href="update.php?id=<?php echo $row['id']; ?>" class="btn btn-success">UPDATE</a></td>
                    <td><a href="delete.php?id=<?php echo $row['id']; ?>" class="btn btn-danger">DELETE</a></td>
                    
                </tr>

        <?php

            }
        }

        ?>

    </tbody>

</table>

<?php
 
 if(isset($_GET['insert_mge'])){
    echo "<h6>".$_GET['insert_mge'].  "</h6>";
 }

 if(isset($_GET['up_msg'])){
    echo "<h5>".$_GET['up_msg']. "</h5>";
 }

 if(isset($_GET['dlt_msg'])){
    echo "<h6>".$_GET['dlt_msg']. "</h6>";
 }


 
 ?>
<div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h2 class="modal-title fs-5" id="exampleModalLabel">Student Data</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="insert.php" method="post">
                    <div class="form-group">
                        <input class="form-control" type="text" name="name" id="" placeholder="Studennt Name">
                    </div> <br>
                    <div class="form-group">
                        <input class="form-control" type="age" name="age" id="" placeholder="Studennt Age">
                    </div><br>
                    <div class="form-group">
                        <input class="form-control" type="text" name="district" id="" placeholder="Studennt District">
                    </div> <br>

            </div>
            <div class="modal-footer">
                
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <input type="submit" value="ADD" class="btn btn-success" name="add_stu" >
            </div>
        </div>
    </div>
</div>
</form>

<?php require "footer.php"  ?>
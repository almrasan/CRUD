<?php 
    include "config.php";

    if(isset($_POST['add_stu'])){

    $name = $_POST['name'];
    $age = $_POST['age'];
    $dis= $_POST['district'];

    if($name == ""  || empty( $name) && $age=="" || empty($age) && $dis=="" || empty($dis) ){

    header('location:index.php?message=you need to fill in the Space!');

    }else{

        $query = "INSERT INTO students(name,age,district) 
                   VALUES ('$name','$age','$dis')";

        $result = mysqli_query($con , $query);
            
            if(!$result){
                dir("Query Failed");
            }else{
                header("location:index.php?insert_mge=You Are Data Add Successfull");
            }

    }


    }
    
    




?>
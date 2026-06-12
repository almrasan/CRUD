
<?php

 define("HOST","localhost");
 define("USER","root");
 define("PASS","");
 define("DBNAME","crud01");

$con = mysqli_connect(HOST,USER,PASS,DBNAME);

if(!$con){
   echo "DB Connection Filed";
}

// $host = "localhost";
// $dbname = "crud01";
// $user = "root";
// $pass = "";
// try {
//    $pdo = new PDO("mysql:host=$host;dbname=$dbname;", $user, $pass);
//    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
//    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
// } catch (PDOException $e) {
//    die("connection failed" . $e->getMessage());
// }

?>
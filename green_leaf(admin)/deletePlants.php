<?php
include 'session.php';
include 'conn.php';
$plantidval=$_GET["plant_id"];

$sql="DELETE from plant where cat_id=$plantidval";
$result=mysqli_query($conn, $sql);

if($result){
    echo "<script> 
        window.location.href='viewPlants.php'
    </script>";
}
?>
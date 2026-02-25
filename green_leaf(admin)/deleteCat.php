<?php
include 'session.php';
include 'conn.php';
$catidval=$_GET["cat_id"];

$sql="DELETE from cat where cat_id=$catidval";
$result=mysqli_query($conn, $sql);

if($result){
    echo "<script> 
        window.location.href='viewCat.php'
    </script>";
}
?>
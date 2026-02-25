<?php
include 'session.php';
include 'conn.php';
$Feedid=intval($_GET["fbcat_id"]);

$sql="DELETE from Feedback_cat where fbcat_id=$Feedid";
$result=mysqli_query($conn, $sql);

if($result){
    echo "<script> 
        window.location.href='viewfbCat.php'
    </script>";
}
?>
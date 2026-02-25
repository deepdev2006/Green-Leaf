<?php
include 'session.php';
include 'conn.php';
$Feedid=intval($_GET["userfb_id"]);

$sql="DELETE from user_feedback where userfb_id=$Feedid";
$result=mysqli_query($conn, $sql);

if($result){
    echo "<script>
    window.location.href='viewUserfb.php';
    </script>";

}
?>
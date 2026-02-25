<?php
include 'session.php';
include 'conn.php';

$Offerid = intval($_GET["offer_id"]);

$sql="DELETE from offer where offer_id=$Offerid";
$result=mysqli_query($conn, $sql);

if($result){
    echo "<script> 
        window.location.href='viewOffer.php'
    </script>";
}

?>
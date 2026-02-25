<?php
include 'session.php';
include "conn.php";

?>

<!DOCTYPE html>
<!--
Template Name: Tinker - HTML Admin Dashboard Template
Author: Left4code
Website: http://www.left4code.com/
Contact: muhammadrizki@left4code.com
Purchase: https://themeforest.net/user/left4code/portfolio
Renew Support: https://themeforest.net/user/left4code/portfolio
License: You must have a valid license purchased only from themeforest(the above link) in order to legally use the theme for your project.
-->
<html lang="en" class="light">
    <!-- BEGIN: Head -->
    <head>
        <meta charset="utf-8">
        <link href="dist/images/logo.svg" rel="shortcut icon">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="description" content="Tinker admin is super flexible, powerful, clean & modern responsive tailwind admin template with unlimited possibilities.">
        <meta name="keywords" content="admin template, Tinker Admin Template, dashboard template, flat admin template, responsive admin template, web app">
        <meta name="author" content="LEFT4CODE">
        <title>Regular Table - Midone - Tailwind HTML Admin Template</title>
        <!-- BEGIN: CSS Assets-->
        <link rel="stylesheet" href="dist/css/app.css" />
        <!-- END: CSS Assets-->
            <style>
        .img
        {
            height: 100px;
            width: 100px;
        }
        </style>
    </head>
    <!-- END: Head -->
    <body class="py-5 md:py-0">
        
        <div class="flex mt-[4.7rem] md:mt-0 overflow-hidden" style="background-color: #003153;">
            <!-- BEGIN: Side Menu -->
            <?php include 'sideMenu.php'?>
            <!-- END: Side Menu -->
            <!-- BEGIN: Content -->
            <div class="content">
                <!-- BEGIN: Top Bar -->
               
                    
                 <?php include 'topBar.php' ?>
                
                <!-- END: Top Bar -->
                <div class="intro-y flex items-center mt-8">
                    
                </div>
                <div class="grid grid-cols-12 gap-6 mt-5">
                    <div class="intro-y col-span-12 lg:col-span-12">
                        <!-- BEGIN: Basic Table -->
                        <div class="intro-y box">
                            <div class="flex flex-col sm:flex-row items-center p-5 border-b border-slate-200/60">
                                <h2 class="font-medium text-base mr-auto">
                                    Offer Details
                                </h2>
                             
                            </div>
                            <div class="p-5" id="basic-table">
                                <div class="preview">
                                    <div class="overflow-x-auto">
                                        <?php
                                        
                                        $offerid = $_GET["id"];
                                    
                                        $result= mysqli_query($conn,"select * from offer where offer_id='$offerid'") or die(mysqli_errno($conn));
                                        $row=mysqli_fetch_assoc($result);
                                        
                                        ?>
                                        <table class="table">
                                           <tr>
                                                <th>Offer Name</th>
                                                <td><?php echo $row["offer_id"]; ?></td>
                                           </tr>
                                           <tr>
                                                <th>Offer Description</th>
                                                <td><?php echo $row["description"]; ?></td>
                                           </tr>
                                           <tr>
                                                <th>Offer Image</th>
                                                <td><img class="img" src="<?php echo 'uploads/'.$row['img']; ?>"></td>
                                           </tr>
                                           <tr>
                                                <th>Offer Vailidity</th>
                                                <td><?php echo $row["validity"]; ?></td>
                                           </tr>
                                        </table>
                                        
                                    </div>
                                </div>
                              
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- END: Content -->
        </div>
       
        <script>
            function handleedit(offer_id){
                alert (offer_id)
                window.location.href="editOff.php?offer_id="+offer_id;
            }

            function handledel(id){
                if(confirm("Are you sure you want to delete this offer?")){
                    window.location.href="deleteOffer.php?offer_id="+id;
                    }
                }
        </script>
        <!-- BEGIN: JS Assets-->
        <script src="https://developers.google.com/maps/documentation/javascript/examples/markerclusterer/markerclusterer.js"></script>
        <script src="https://maps.googleapis.com/maps/api/js?key=[" your-google-map-api"]&libraries=places"></script>
        <script src="dist/js/app.js"></script>
        <!-- END: JS Assets-->

    </body>
</html>
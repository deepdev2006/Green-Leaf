<?php
include 'session.php';
include "conn.php"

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

    <style>
        .img
        {
            height: 100px;
            width: 100px;
        }
        </style>
    <!-- BEGIN: CSS Assets-->
    <link rel="stylesheet" href="dist/css/app.css" />
    <!-- END: CSS Assets-->
</head>
<!-- END: Head -->

<body class="py-5 md:py-0 bg-black/[0.15] dark:bg-transparent" style="background-color: #003153;">

    <div class="flex mt-[4.7rem] md:mt-0 overflow-hidden">
        <!-- BEGIN: Side Menu -->
        <?php include 'sideMenu.php' ?>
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
                                Plant Table
                            </h2>
                           
                        </div>
                        <div class="p-5" id="basic-table">
                            <div class="preview">
                                <div class="overflow-x-auto">
                                    <table class="table">
                                        <thead>
                                            <tr>
                                                <th class="whitespace-nowrap">Serial No</th>
                                                <th class="whitespace-nowrap">Plant Name</th>
                                                <th class="whitespace-nowrap">Category</th>
                                                <th class="whitespace-nowrap">Image</th>
                                                <th class="whitespace-nowrap">Price</th>
                                                <th class="whitespace-nowrap">Stock</th>
                                                <th class="whitespace-nowrap">Operation</th>
                                                

                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php

                                            $query = "SELECT pl.plant_id,pl.pname,ct.name,pl.img,pl.price,pl.stock FROM plant as pl INNER JOIN cat as ct ON pl.cat_id=ct.cat_id";
                                            $result = mysqli_query($conn, $query);
                                            
                                            $count = 1;
                                            while ($row = mysqli_fetch_assoc($result)) {
                                            ?>
                                                <tr>
                                                    <td><?php echo $count++; ?></td>
                                                    <td><?php echo $row["pname"]; ?></td>
                                                    <td><?php echo $row["name"]; ?></td>
                                                    <td>
                                                        <img class="img" src="uploads/<?php echo $row["img"]; ?>  ">
                                                        <!---<?php echo $row["img"]; ?>-->
                                                    </td>
                                                    <td><?php echo $row["price"]; ?></td>
                                                    <td><?php echo $row["stock"]; ?></td>
                                                    <td>
                                                        <button onclick="handleedit(<?php echo $row['plant_id']; ?>)" class="btn btn-dark w-24 mr-1 mb-2">Edit</button>
                                                        <button onclick="handledel(<?php echo $row['plant_id']; ?>)" class="btn btn-danger w-24 mr-1 mb-2">Delete</button>
                                                    </td>

                                                </tr>
                                            <?php
                                            }
                                            ?>

                                        </tbody>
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
   

    <!-- BEGIN: JS Assets-->
    <script src="https://developers.google.com/maps/documentation/javascript/examples/markerclusterer/markerclusterer.js"></script>
    <script src="https://maps.googleapis.com/maps/api/js?key=[" your-google-map-api"]&libraries=places"></script>
    <script src="dist/js/app.js"></script>

    <script>
        function handleedit(plant_id){
            alert(plant_id)
            window.location.href="editPlants.php?plant_id="+plant_id;
        }
        function handledel(id){
            if(confirm("Are you sure you want to delete this plant?")){
                    window.location.href="deletePlants.php?plant_id="+id;
            }
        }
    </script>
    <!-- END: JS Assets-->
</body>

</html>
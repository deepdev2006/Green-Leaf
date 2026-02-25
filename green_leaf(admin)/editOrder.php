<?php
include 'session.php';
include 'conn.php';

if (isset($_POST["submit"])) {
    $Cvalue = $_POST["name"];
    $Dvalue = $_POST["des"];
    
    $sql="INSERT INTO cat (name, description)
    VALUES ('$Cvalue','$Dvalue')";
    $result= mysqli_query($conn, $sql);

    if($result){
        echo "<script> 
            window.location.href = 'viewCat.php';
        </script>";
    }
}
?>

<html class="light">
<!-- BEGIN: Head -->

<head>
    <meta charset="utf-8">
    <link href="dist/images/logo.svg" rel="shortcut icon">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Tinker admin is super flexible, powerful, clean & modern responsive tailwind admin template with unlimited possibilities.">
    <meta name="keywords" content="admin template, Tinker Admin Template, dashboard template, flat admin template, responsive admin template, web app">
    <meta name="author" content="LEFT4CODE">
    <title>Dashboard - Midone - Tailwind HTML Admin Template</title>
    <!-- BEGIN: CSS Assets-->
    <link rel="stylesheet" href="dist/css/app.css" />
    <!-- END: CSS Assets-->
</head>
<!-- END: Head -->

<body class="py-5 md:py-0">
    
    <div class="flex mt-[4.7rem] md:mt-0 overflow-hidden" style="background-color: #003153;">
        <!-- BEGIN: Side Menu -->
        <?php include 'sideMenu.php' ?>
        <!-- END: Side Menu -->
        <!-- BEGIN: Content -->
        <div class="content">
            <!-- BEGIN: Top Bar -->
            <?php include 'topBar.php' ?>
            <!-- END: Top Bar -->
            <!--container-->

            <div class="intro-y flex items-center mt-8">
                <h2 class="text-lg font-medium mr-auto">
                    Category Form
                </h2>
            </div>
            <div class="grid grid-cols-12 gap-6 mt-5">
                <div class="intro-y col-span-12 lg:col-span-6">
                    <!-- BEGIN: Input -->
                    <div class="intro-y box">
                        <div class="flex flex-col sm:flex-row items-center p-5 border-b border-slate-200/60 dark:border-darkmode-400">
                            <h2 class="font-medium text-base mr-auto">
                                Input
                            </h2>
                            <div class="form-check form-switch w-full sm:w-auto sm:ml-auto mt-3 sm:mt-0">
                                <label class="form-check-label ml-0" for="show-example-1">Show example code</label>
                                <input id="show-example-1" data-target="#input" class="show-code form-check-input mr-0 ml-3" type="checkbox">
                            </div>
                        </div>


                        <form method="POST">
                            <div id="input" class="p-5">
                                <div class="preview">

                                    <!--<div> 
                                        <label for="regular-form-1" class="form-label">Category Id</label> 
                                        <input id="regular-form-1" type="text" class="form-control" placeholder="Enter Category ID"> 
                                    </div>-->

                                    <div class="mb-3">
                                        <label for="category_name" class="form-label">Category Name</label>
                                        <input name="name" id="category_name" type="text" class="form-control" placeholder="Enter Category Name">
                                    </div>

                                    <div class="mb-3">
                                        <label for="description" class="form-label">Description</label>
                                        <textarea name="des" id="description" class="form-control" placeholder="Enter Description"></textarea>
                                    </div>

                                    <div style="text-align:center; margin-top:15px;">
                                        <input type="submit" class="btn btn-primary w-20 mr-1 mb-5" name="submit" value="Submit">
                                    </div>

                                </div>
                            </div>
                        </form>

                        <!-- END: Input -->
                    </div>
                </div>
            </div>
            <!-- END: Content -->
        </div>
        <!-- BEGIN: JS Assets-->
        <script src="https://developers.google.com/maps/documentation/javascript/examples/markerclusterer/markerclusterer.js"></script>
        <script src="https://maps.googleapis.com/maps/api/js?key=["your-google-map-api"]&libraries=places"></script>
        <script src="dist/js/app.js"></script>
        <!-- END: JS Assets-->

</body>

</html>
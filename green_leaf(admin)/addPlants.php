<?php
include 'session.php';
include 'conn.php';

if (isset($_POST["submit"])) {

    
    //print_r($_POST);die; 
    $Nvalue = $_POST["name"];
    $Cvalue = $_POST["catId"];
    $Pvalue = $_POST["price"];
    $Svalue = $_POST["stock"];

    $exe = pathinfo($_FILES["img"]["name"],PATHINFO_EXTENSION);
    $filename = time() . random_int(1111, 9999) . "." . $exe;
    move_uploaded_file($_FILES["img"]["tmp_name"],"./uploads/".$filename);


    $sql = "INSERT INTO plant (pname, cat_id,img, price, stock)
    VALUES ('$Nvalue','$Cvalue','$filename', '$Pvalue', '$Svalue')";
    $result = mysqli_query($conn, $sql);

    if($result){
        echo "<script> alert ('record inserted'); </script>";
        echo "<script> 
            window.location.href='viewPlants.php';
        </script>";
    }
}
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
    <title>Dashboard - Midone - Tailwind HTML Admin Template</title>
    <!-- BEGIN: CSS Assets-->
    <link rel="stylesheet" href="dist/css/app.css" />
    <!-- END: CSS Assets-->
</head>
<!-- END: Head -->
 <style>
    .error
    {
        color: red;
    }
    .star{
        margin-left: 3px;
    }
</style>

<body class="py-5 md:py-0 bg-black/[0.15] dark:bg-transparent">
   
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
                    Plant 
                </h2>
            </div>
            <div class="grid grid-cols-12 gap-6 mt-5">
                <div class="intro-y col-span-12 lg:col-span-12">
                    <!-- BEGIN: Input -->
                    <div class="intro-y box">
                        <div class="flex flex-col sm:flex-row items-center p-5 border-b border-slate-200/60 dark:border-darkmode-400">
                            <h2 class="font-medium text-base mr-auto">
                                Add plants
                            </h2>
                          
                        </div>

                        <form id="form1" method="POST" enctype="multipart/form-data">
                            <div id="input" class="p-5">
                                <div class="preview">


                                    <!-- Category Id -->
                                    <div class="mb-3">
                                        <label for="category" class="form-label">Category Name</label>
                                        <select class="form-control" name="catId">
                                            <?php
                                            $sql = "select * from  cat";
                                            $result = mysqli_query($conn, $sql);
                                            while ($row = mysqli_fetch_assoc($result)) {
                                            ?>
                                                <option value="<?php echo $row['cat_id']; ?>"><?php echo $row['name']; ?></option>
                                            <?php
                                            }
                                            ?>
                                        </select>
                                    </div>

                                    <div class="mb-3">
                                        <label for="plant_name" class="form-label">Plant image</label>
                                            
                                        <input name="img" id="plant_img" type="file" class="form-control">
                                    </div>

                                    <!-- Plant Name -->
                                    <div class="mb-3">
                                        <label for="plant_name" class="form-label"><span class="star"></span>Plant Name</label>
                                        <input name="name" id="plant_name" type="text" class="form-control" placeholder="Enter Plant Name" >
                                    </div>

                                    <!-- Price -->
                                    <div class="mb-3">
                                        <label for="price" class="form-label">Price</label>
                                        <input name="price" id="price" type="number" class="form-control" placeholder="Enter Price" >
                                    </div>

                                    <!-- Stock -->
                                    <div class="mb-3">
                                        <label for="stock" class="form-label">Stock</label>
                                        <input name="stock" id="stock" type="number" class="form-control" placeholder="Enter Stock" >
                                    </div>

                                    <!-- Submit Button -->
                                    <div style="text-align:center; margin-top:15px;">
                                        <input type="submit" class="btn btn-dark w-24 mr-1 mb-2" name="submit" value="Submit" required>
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
        <script src="https://maps.googleapis.com/maps/api/js?key=[" your-google-map-api"]&libraries=places"></script>
        <script src="dist/js/app.js"></script>
        <script src="https://code.jquery.com/jquery-3.7.1.js"></script>
       
        <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.5/jquery.validate.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.5/additional-methods.min.js"></script>
        <!-- END: JS Assets-->
           <script>
            $('#form1').validate({
                rules:
                {
                    "catId":
                    {
                        required:true
                    },
                    "price":
                    {
                        required:true,
                        digits:true,
                        min:1
                       
                    },
                    "name":
                    {
                        required:true
                    }
                },
                messages:
                {
                    "catId":
                    {
                        required:"Please enter name"
                    },
                    "price":
                    {
                        required:"Please Enter Price.",
                        digits:"Enter digit not alphabates"
                    },
                    "name":
                    {
                        required:"Enter the plant name"
                    }

                }

            });
         </script>
</body>

</html>
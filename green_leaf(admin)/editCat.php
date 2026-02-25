<?php
include 'session.php';
include 'conn.php';

    $catidval= $_GET["cat_id"];
    $sql="select * from cat where cat_id=$catidval";

    $result=mysqli_query($conn,$sql);
    $row=mysqli_fetch_assoc($result);
     
    $name_val=$row["name"];
    $des_val=$row["description"];
    $Img_val=$row["img"];

   if (isset($_POST["submit"])) {
    $chnagename = $_POST["name"];
    $chnageDes = $_POST["des"];


   if($_FILES["img"]["name"] != ''){


        $exe = pathinfo($_FILES["img"]["name"],PATHINFO_EXTENSION);
        $filename = time() . random_int(1111, 9999) . "." . $exe;
        move_uploaded_file($_FILES["img"]["tmp_name"],"./uploads/".$filename);

   
        unlink("./uploads/" . $Img_val);

   }else{
        $filename=$Img_val;
   }
   
    $sql="update cat set name='$chnagename' , description='$chnageDes' , img='$filename'  where cat_id='$catidval' ";
    $result= mysqli_query($conn, $sql);

    if($result){
        echo "<script> alert ('Record Updated'); </script>";
        echo "<script> 
            window.location.href='viewCat.php';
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

<body class="py-5 md:py-0 bg-black/[0.15] dark:bg-transparent">
   
    <div class="flex mt-[4.7rem] md:mt-0 overflow-hidden" >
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
                        


                        <form method="POST" enctype="multipart/form-data">
                            <div id="input" class="p-5">
                                <div class="preview">

                                    <!--<div> 
                                        <label for="regular-form-1" class="form-label">Category Id</label> 
                                        <input id="regular-form-1" type="text" class="form-control" placeholder="Enter Category ID"> 
                                    </div>-->

                                    <div class="mb-3">
                                        <label for="category_name" class="form-label">Category Name</label>
                                        <input name="name" value="<?php echo $name_val?>" id="category_name" type="text" class="form-control" placeholder="Enter Category Name">
                                    </div>

                                    <div class="mb-3">
                                        <label for="description" class="form-label">Description</label>
                                        <textarea name="des"  id="description" class="form-control" placeholder="Enter Description">
                                            <?php echo $des_val?>
                                        </textarea>
                                    </div>

                                    <div class="mb-3">
                                        <label for="cat_img" class="form-label">Category Img</label>
                                          <img src="uploads/<?php echo $Img_val  ?>" width="120px">
                                        <input name="img" id="category_img" type="file" class="form-control" >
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
        <script src="https://maps.googleapis.com/maps/api/js?key=[" your-google-map-api"]&libraries=places"></script>
        <script src="dist/js/app.js"></script>
        <!-- END: JS Assets-->

        <script src="https://code.jquery.com/jquery-3.7.1.js"></script>
       
        <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.5/jquery.validate.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.5/additional-methods.min.js"></script>
        <!-- END: JS Assets-->
         <script>
            $('#form1').validate({
                rules:
                {
                    "name":
                    {
                        required:true
                    },
                    "des":
                    {
                        required:true
                    }
                },
                messages:
                {
                    "name":
                    {
                        required:"Please enter name"
                    },
                    "des":
                    {
                        required:"Please Enter Description."
                    }

                }

            });
         </script>
</body>

</html>
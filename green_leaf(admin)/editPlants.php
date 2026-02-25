<?php
include 'session.php';
include 'conn.php';

$plantIdval = $_GET["plant_id"];
$sql = "select * from plant where plant_id=$plantIdval";

$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($result);


$pname_val = $row["pname"];
$catid_val = $row["cat_id"];
$Img_val = $row["img"];
$price_val = $row["price"];
$stock_val = $row["stock"];

if (isset($_POST['submit'])) {
    $changepname = $_POST["name"];
    $changecatid = $_POST["catId"];
    $changeprice = $_POST["price"];
    $changestock = $_POST["stock"];

    if ($_FILES["img"]) {

        $exe = pathinfo($_FILES["img"]["name"], PATHINFO_EXTENSION);
        $filename = time() . random_int(1111, 9999) . "." . $exe;
        move_uploaded_file($_FILES["img"]["tmp_name"], "./uploads/" . $filename);
        unlink("./uploads/" . $Img_val);
    } else {
        $filename = $Img_val;
    }

    $sql = "update plant set pname='$changepname' , cat_id=$changecatid , img='$filename' , price=$changeprice , stock=$changestock where plant_id='$plantIdval' ";
    $result = mysqli_query($conn, $sql);

    if ($result) {
        echo "<script> alert ('Record Updated'); </script>";
        echo "<script> 
            window.location.href='viewPlants.php';
        </script>";
    }
}
?>


<html class="theme-2">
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

    <div class="flex mt-[4.7rem] md:mt-0 overflow-hidden">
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
                    Plant Form
                </h2>
            </div>
            <div class="grid grid-cols-12 gap-6 mt-5">
                <div class="intro-y col-span-12 lg:col-span-6">
                    <!-- BEGIN: Input -->
                    <div class="intro-y box">
                        

                        <form method="POST" enctype="multipart/form-data">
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
                                        <img src="uploads/<?php echo $Img_val  ?>  ">
                                        <input name="img" id="plant_img" type="file" class="form-control">
                                    </div>

                                    <!-- Plant Name -->
                                    <div class="mb-3">
                                        <label for="plant_name" class="form-label">Plant Name</label>
                                        <input name="name" value=<?php echo $pname_val ?> id="plant_name" type="text" class="form-control" placeholder="Enter Plant Name">
                                    </div>

                                    <!-- Price -->
                                    <div class="mb-3">
                                        <label for="price" class="form-label">Price</label>
                                        <input name="price" value=<?php echo $price_val ?> id="price" type="number" class="form-control" placeholder="Enter Price">
                                    </div>

                                    <!-- Stock -->
                                    <div class="mb-3">
                                        <label for="stock" class="form-label">Stock</label>
                                        <input name="stock" value=<?php echo $stock_val ?> id="stock" type="number" class="form-control" placeholder="Enter Stock">
                                    </div>

                                    <!-- Submit Button -->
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
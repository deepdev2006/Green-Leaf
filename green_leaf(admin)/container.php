<?php
include 'conn.php';
?>
<!-- BEGIN: General Report -->
<div class="col-span-12 mt-8">
    <div class="intro-y flex items-center h-10">
        <h2 class="text-lg font-medium truncate mr-5">
            General Report
        </h2>
        <a href="" class="ml-auto flex items-center text-primary"> <i data-lucide="refresh-ccw" class="w-4 h-4 mr-3"></i> Reload Data </a>
    </div>
    <div class="grid grid-cols-12 gap-6 mt-5">
        <div class="col-span-12 sm:col-span-6 xl:col-span-3 intro-y">
            <div class="report-box zoom-in">
                <div class="box p-5">
                    <div class="flex">
                        <i data-lucide="shopping-bag"></i>
                        <div class="ml-auto">
                            <div class="report-box__indicator bg-success tooltip cursor-pointer" title="33% Higher than last month"> 33% <i data-lucide="chevron-up" class="w-4 h-4 ml-0.5"></i> </div>
                        </div>
                    </div>

                    <?php
                    $sql = "SELECT COUNT(*) AS total FROM orders";
                    $result = mysqli_query($conn, $sql);
                    $row = mysqli_fetch_assoc($result);
                    $totalOrders = $row['total'];
                    ?>

                    <div class="text-3xl font-medium leading-8 mt-6"><?php echo $totalOrders; ?></div>
                    <div class="text-base text-slate-500 mt-1">Total Orders</div>
                </div>
            </div>
        </div>
        <div class="col-span-12 sm:col-span-6 xl:col-span-3 intro-y">
            <div class="report-box zoom-in">
                <div class="box p-5">
                    <div class="flex">
                        <i class="fa-solid fa-seedling"></i>
                        <div class="ml-auto">
                            <div class="report-box__indicator bg-danger tooltip cursor-pointer" title="2% Lower than last month"> 2% <i data-lucide="chevron-down" class="w-4 h-4 ml-0.5"></i> </div>
                        </div>
                    </div>

                    <?php
                    $sql = "SELECT COUNT(*) AS total FROM plant";
                    $result = mysqli_query($conn, $sql);
                    $row = mysqli_fetch_assoc($result);
                    $totalPlants = $row['total'];
                    ?>

                    <div class="text-3xl font-medium leading-8 mt-6"><?php echo $totalPlants ?></div>
                    <div class="text-base text-slate-500 mt-1">Total Plants</div>
                </div>
            </div>
        </div>
        <div class="col-span-12 sm:col-span-6 xl:col-span-3 intro-y">
            <div class="report-box zoom-in">
                <div class="box p-5">
                    <div class="flex">
                        <i data-lucide="layers" class="report-box__icon text-warning"></i>
                        <div class="ml-auto">
                            <div class="report-box__indicator bg-success tooltip cursor-pointer" title="12% Higher than last month"> 12% <i data-lucide="chevron-up" class="w-4 h-4 ml-0.5"></i> </div>
                        </div>
                    </div>

                    <?php
                    $sql = "SELECT COUNT(*) AS total FROM cat";
                    $result = mysqli_query($conn, $sql);
                    $row = mysqli_fetch_assoc($result);
                    $totalCategory = $row['total'];
                    ?>
                    <div class="text-3xl font-medium leading-8 mt-6"><?php echo $totalCategory ?></div>
                    <div class="text-base text-slate-500 mt-1">Total Category</div>
                </div>
            </div>
        </div>
        <div class="col-span-12 sm:col-span-6 xl:col-span-3 intro-y">
            <div class="report-box zoom-in">
                <div class="box p-5">
                    <div class="flex">
                        <i class="fa-solid fa-gifts"></i>
                        <div class="ml-auto">
                            <div class="report-box__indicator bg-success tooltip cursor-pointer" title="22% Higher than last month"> 22% <i data-lucide="chevron-up" class="w-4 h-4 ml-0.5"></i> </div>
                        </div>
                    </div>

                    <?php
                    $sql = "SELECT COUNT(*) AS total FROM offer";
                    $result = mysqli_query($conn, $sql);
                    $row = mysqli_fetch_assoc($result);
                    $totalOffer = $row['total'];
                    ?>

                    <div class="text-3xl font-medium leading-8 mt-6"><?php echo $totalCategory ?></div>
                    <div class="text-base text-slate-500 mt-1">Total Offers</div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- END: General Report -->

<!-- BEGIN: Weekly Best Sellers -->
<div class="col-span-12 xl:col-span-4 mt-6">
    <div class="intro-y flex items-center h-10">
        <h2 class="text-lg font-medium truncate mr-5">
            Weekly Best Selling Plants
        </h2>
    </div>

    <div class="mt-5">

        <?php
        $sql = $sql = "SELECT p.pname, p.img, SUM(o.qty) AS total_sold
        FROM orders o
        JOIN plant p ON o.plant_id = p.plant_id
        WHERE o.status = 'approve'
        GROUP BY o.plant_id
        ORDER BY total_sold DESC
        LIMIT 4";


        $result = mysqli_query($conn, $sql);

        while ($row = mysqli_fetch_assoc($result)) {
        ?>
            <div class="intro-y">
                <div class="box px-4 py-4 mb-3 flex items-center zoom-in">

                    <!-- Plant Image -->
                    <div class="w-10 h-10 flex-none image-fit rounded-md overflow-hidden">
                        <img
                            src="uploads/<?php echo $row['img']; ?>"
                            alt="<?php echo $row['pname']; ?>">
                    </div>

                    <!-- Plant Name -->
                    <div class="ml-4 mr-auto">
                        <div class="font-medium">
                            <?php echo $row['pname']; ?>
                        </div>
                        <div class="text-slate-500 text-xs mt-0.5">
                            Approved Orders
                        </div>
                    </div>

                    <!-- Total Sold -->
                    <div class="py-1 px-2 rounded-full text-xs bg-success text-white font-medium">
                        <?php echo $row['total_sold']; ?> Sold
                    </div>

                </div>
            </div>
        <?php } ?>

        <a href="viewOrder.php"
            class="intro-y w-full block text-center rounded-md py-4 border border-dotted border-slate-400 dark:border-darkmode-300 text-slate-500">
            View More
        </a>
    </div>
</div>

<!-- END: Weekly Best Sellers -->

<!-- BEGIN: Important Notes (Offers) -->
<div class="col-span-12 md:col-span-6 xl:col-span-12 xl:col-start-1 xl:row-start-1 2xl:col-start-auto 2xl:row-start-auto mt-3">

    <div class="intro-x flex items-center h-10">
        <h2 class="text-lg font-medium truncate mr-auto">
            Active Offers
        </h2>
        <button data-carousel="important-notes" data-target="prev"
            class="tiny-slider-navigator btn px-2 border-slate-300 text-slate-600 mr-2">
            <i data-lucide="chevron-left" class="w-4 h-4"></i>
        </button>
        <button data-carousel="important-notes" data-target="next"
            class="tiny-slider-navigator btn px-2 border-slate-300 text-slate-600 mr-2">
            <i data-lucide="chevron-right" class="w-4 h-4"></i>
        </button>
    </div>

    <?php
    // Fetch offers from database
    $sql = "SELECT name, description, img, validity 
        FROM offer 
        ORDER BY validity DESC 
        LIMIT 5";
    $result = mysqli_query($conn, $sql);
    ?>

    <div class="mt-5 intro-x">
        <div class="box zoom-in">
            <div class="tiny-slider" id="important-notes">

                <?php while ($row = mysqli_fetch_assoc($result)) { ?>
                    <div class="p-5">

                        <!-- Offer Name -->
                        <div class="text-base font-medium truncate">
                            <?php echo $row['name']; ?>
                        </div>

                        <!-- Offer Validity -->
                        <div class="text-slate-400 mt-1">
                            Valid till: <?php echo date("d M Y", strtotime($row['vailidity'])); ?>
                        </div>

                        <!-- Offer Description -->
                        <div class="text-slate-500 text-justify mt-1">
                            <?php echo $row['description']; ?>
                        </div>

                        <div class="font-medium flex mt-5">
                            <button type="button" class="btn btn-secondary py-1 px-2">
                                View Offer
                            </button>
                            <button type="button" class="btn btn-outline-secondary py-1 px-2 ml-auto">
                                Dismiss
                            </button>
                        </div>

                    </div>
                <?php } ?>

            </div>
        </div>
    </div>
</div>
<!-- END: Important Notes (Offers) -->
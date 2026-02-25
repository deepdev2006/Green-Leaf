<html class="theme-1">
<!-- BEGIN: Head -->
<head>
    <meta charset="utf-8">
    <link href="dist/images/logo.svg" rel="shortcut icon">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Tinker admin is super flexible, powerful, clean & modern responsive tailwind admin template with unlimited possibilities.">
    <meta name="keywords" content="admin template, Tinker Admin Template, dashboard template, flat admin template, responsive admin template, web app">
    <meta name="author" content="LEFT4CODE">
    <title>About Us - Green Leaf</title>
    <!-- BEGIN: CSS Assets-->
    <link rel="stylesheet" href="dist/css/app.css" />
    <!-- END: CSS Assets-->
     <style>
    
    p {
    text-indent: 35px;
}

</style>

</head>
<!-- END: Head -->

<body class="p-0 m-0">
    <div class="flex mt-0 md:mt-0 overflow-hidden" style="background-color: rgba(0, 49, 83, 1);">
        <!-- BEGIN: Side Menu -->
        <?php include 'sideMenu.php' ?>
        <!-- END: Side Menu -->
        
        <!-- BEGIN: Content -->
        <div class="content pt-0"> <!-- Removed top padding -->
            <!-- BEGIN: Top Bar -->
            <?php include 'topBar.php' ?>
            <!-- END: Top Bar -->
            
            <!-- About Green Leaf Section -->
            <div class="intro-y box p-2"> <!-- Removed top margin -->
                <div class="text-center mb-5">
                    <img src="logo1.jpg" alt="Logo" class="w-20 mx-auto">
                    <h2 class="text-2xl font-bold">About Green Leaf</h2>
                    <p class="text-gray-600 mt-2">Growing happiness, one plant at a time.</p>
                </div>

                <p class="text-base leading-relaxed mb-6">
                                Welcome to <strong>Green Leaf Plant Shop</strong>, your trusted destination for healthy,
                    vibrant plants delivered straight to your home. We believe plants bring life, calmness,
                    and happiness to every space — our mission is to make plant shopping easy, enjoyable,
                    and affordable.
                </p>

                <h3 class="text-xl font-semibold mb-5">🌱 Our Story</h3>
                <p class="mb-6">
                                What began as a small nursery has grown into a full online plant shop dedicated to helping
                    people reconnect with nature in their homes and workplaces. Our passion for plants drives
                    us to provide the best quality greenery for every plant lover.
                </p>

                <h3 class="text-xl font-semibold mb-2">🌿 What We Offer</h3>
                <p class="mb-6">
                                Indoor & outdoor plants, pots, gardening tools, and plant-care essentials — each plant is
                    carefully hand-selected, nurtured, and delivered with care to ensure it arrives healthy
                    and thriving.
                </p>

                <h3 class="text-xl font-semibold mb-2">❤️ Our Commitment</h3>
                <ul class="list-none space-y-2 mb-6">
                    <li>✔ High-quality, healthy plants</li>
                    <li>✔ Affordable and transparent pricing</li>
                    <li>✔ Safe & fast delivery</li>
                    <li>✔ Friendly customer support</li>
                </ul>

                <h3 class="text-xl font-semibold mb-2">🌎 Our Mission</h3>
                <p class="mb-4">
                    To inspire a greener lifestyle by making plant ownership easy and joyful. We aim to encourage
                    sustainable living by offering premium plants and caring guidance for every customer.
                </p>
            </div>
            <!-- End About Green Leaf Section -->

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

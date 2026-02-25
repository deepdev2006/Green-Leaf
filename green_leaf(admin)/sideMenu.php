<html>

<head>
    <title></title>
    <style>
        /* Active menu item */
        .side-menu--active {
            background-color: #0d3a6b !important;
        }

        /* Hover on top-level menu */
        .side-menu:hover {
            background-color: #0d3a6b !important;
            /* green */
            color: #fff;
        }

        /* Hover on submenu items */
        .side-menu__sub-open .side-menu:hover {
            background-color: #0d3a6b !important;
            /* green */
        }

        /* Optional: change icon/text color on hover */
        .side-menu:hover .side-menu__title,
        .side-menu:hover i,
        .side-menu:hover img {
            color: #fff !important;
            filter: brightness(1.2);
        }
    </style>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>

<nav class="side-nav" style="background-color: #072135ff;">
    <a href="" class="intro-x flex items-center pl-5 pt-4 mt-3">
        <img alt="not avaialable" width="50"  height="50" src="logo2.png">
        <span class="hidden xl:block text-white text-lg ml-3"> Green Leaf </span>
    </a>
    <div class="side-nav__devider my-6"></div>
    <ul style="background-color: #072135ff;">
        <li>
            <a href="javascript:;.html" style="background-color: #0d3a6b;" class="side-menu side-menu--active">
                <div class="side-menu__icon"> <img src="catlogo.png" alt="category icon" width="32" height="32"> </div>
                <div class="side-menu__title">
                    Category
                    <div class="side-menu__sub-icon transform rotate-180"> <i data-lucide="chevron-down"></i> </div>
                </div>
            </a>
            <ul class="side-menu__sub-open">
                <li>
                    <a href="addCat.php" class="side-menu">
                        <div class="side-menu__icon"> <i class="fa-solid fa-circle-plus"></i>

                        </div>
                        <div class="side-menu__title"> Add Category </div>
                    </a>
                </li>
                <li>
                    <a href="viewCat.php" class="side-menu">
                        <div class="side-menu__icon"> <i class="fa-solid fa-eye"></i>
                        </div>
                        <div class="side-menu__title"> View category </div>
                    </a>
                </li>
            </ul>
        </li>
        <li>
            <a href="javascript:;" class="side-menu">
                <div class="side-menu__icon"> <i class="fa-solid fa-seedling" style="color: #f7f7f8; width:'32'; height:'32';"></i> </div>
                <div class="side-menu__title">
                    Plants
                    <div class="side-menu__sub-icon "> <i data-lucide="chevron-down"></i> </div>
                </div>
            </a>
            <ul class="">
                <li>
                    <a href="addPlants.php" class="side-menu">
                        <div class="side-menu__icon"> <i class="fa-solid fa-circle-plus"></i> </div>
                        <div class="side-menu__title">Add Plants</div>
                    </a>
                </li>
                <li>
                    <a href="viewPlants.php" class="side-menu">
                        <div class="side-menu__icon"> <i class="fa-solid fa-eye"></i> </div>
                        <div class="side-menu__title"> View Plants </div>
                    </a>
                </li>
            </ul>
        </li>
        <li>
            <a href="javascript:;" class="side-menu">
                <div class="side-menu__icon"> <i data-lucide="shopping-bag"></i> </div>
                <div class="side-menu__title">
                    Orders
                    <div class="side-menu__sub-icon "> <i data-lucide="chevron-down"></i> </div>
                </div>
            </a>
            <ul class="">
                <li>
                    <a href="viewOrder.php" class="side-menu">
                        <div class="side-menu__icon"> <i class="fa-solid fa-eye"></i> </div>
                        <div class="side-menu__title"> View Orders </div>
                    </a>
                </li>
            </ul>
        </li>

        <li>
            <a href="javascript:;" class="side-menu">
                <div class="side-menu__icon"> <i class="fa-solid fa-gifts" style="color: #f7f7f8; width:'50'; height:'50';"></i> </div>
                <div class="side-menu__title">
                    Offer
                    <div class="side-menu__sub-icon "> <i data-lucide="chevron-down"></i> </div>
                </div>
            </a>
            <ul class="">
                <li>
                    <a href="addOffer.php" class="side-menu">
                        <div class="side-menu__icon"> <i class="fa-solid fa-circle-plus"></i> </div>
                        <div class="side-menu__title">Add Offer</div>
                    </a>
                </li>
                <li>
                    <a href="viewOffer.php" class="side-menu">
                        <div class="side-menu__icon"> <i class="fa-solid fa-eye"></i> </div>
                        <div class="side-menu__title"> View Offer </div>
                    </a>
                </li>
            </ul>
        </li>

        <li>
            <a href="javascript:;" class="side-menu">
                <div class="side-menu__icon"> <i data-lucide="message-square"></i> </div>
                <div class="side-menu__title">
                    Feedback Category
                    <div class="side-menu__sub-icon "> <i data-lucide="chevron-down"></i> </div>
                </div>
            </a>



            <!--<a href="javascript:;" class="side-menu">
                        <div class="side-menu__icon"> <i data-lucide="folder"></i> </div>
                        <div class="side-menu__title">
                            Category
                            <div class="side-menu__sub-icon "> <i data-lucide="chevron-down"></i> </div>
                        </div>
                    </a>-->
            <ul class="">
                <li>
                    <a href="addfbCat.php" class="side-menu">
                        <div class="side-menu__icon"> <i class="fa-solid fa-circle-plus"></i> </div>
                        <div class="side-menu__title">Add Feedback Category</div>
                    </a>
                </li>
                <li>
                    <a href="viewfbCat.php" class="side-menu">
                        <div class="side-menu__icon"> <i class="fa-solid fa-eye"></i> </div>
                        <div class="side-menu__title">View Feedback Category</div>
                    </a>
                </li>
            </ul>
        </li>

        <li>
            <a href="javascript:;" class="side-menu">
                <div class="side-menu__icon"> <i data-lucide="shopping-bag"></i> </div>
                <div class="side-menu__title">
                     User Feedback
                    <div class="side-menu__sub-icon "> <i data-lucide="chevron-down"></i> </div>
                </div>
            </a>
            <ul class="">
                <li>
                    <a href="viewUserfb.php" class="side-menu">
                        <div class="side-menu__icon"> <i class="fa-solid fa-eye"></i> </div>
                        <div class="side-menu__title"> View User Feedback </div>
                    </a>
                </li>
            </ul>
        </li>

        <li>
            <a href="aboutus.php" class="side-menu">
                <div class="side-menu__icon"> <i data-lucide="info"></i> </div>
                <div class="side-menu__title">
                    About Us
                    <div class="side-menu__sub-icon "></div>
                </div>
            </a>
        </li>

        <li>
            <a href="logout.php" class="side-menu">
                <div class="side-menu__icon"> <i data-lucide="log-out"></i> </div>
                <div class="side-menu__title">
                    Log Out
                    <div class="side-menu__sub-icon "></div>
                </div>
            </a>
        </li>
    </ul>
</nav>
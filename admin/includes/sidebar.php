<?php

$current_page = basename($_SERVER['PHP_SELF']);

$current_folder = basename(dirname($_SERVER['PHP_SELF']));


function activePage($page)
{

    global $current_page;

    return ($current_page == $page) ? "active" : "";
}


function activeFolder($folder)
{

    global $current_folder;

    return ($current_folder == $folder) ? "show" : "";
}

?>


<div class="sidebar" id="sidebar">


    <div class="sidebar-brand">

        <a href="../index.php">

            <i class="fa-solid fa-plane"></i>

            <span>
                AirTicket Admin
            </span>

        </a>

    </div>



    <ul class="sidebar-menu">



        <li>

            <a href="../admin/index.php"
                class="<?= activePage('../admin/index.php') ?>">

                <i class="fa-solid fa-gauge"></i>

                Dashboard

            </a>

        </li>

        <li>

            <a href="../admin/airlines.php">

                <i class="fa-solid fa-building"></i>

                Airlines

            </a>

        </li>

        <li>

            <a href="../admin/airports.php">

                <i class="fa-solid fa-plane-arrival"></i>

                Airports

            </a>

        </li>

        <li>


            <a
                href="../admin/flights.php">


                <i class="fa-solid fa-plane-departure"></i>

                Flights

            </a>


        </li>

        <li>

            <a href="../admin/destinations.php">

                <i class="fa-solid fa-earth-americas"></i>

                Destinations

            </a>

        </li>

        <li>

            <a href="../admin/offers.php">

                <i class="fa-solid fa-gift"></i>

                Offers

            </a>

        </li>

        <li>

            <a href="../admin/bookings.php">

                <i class="fa-solid fa-ticket"></i>

                Bookings

            </a>

        </li>

        <li>

            <a href="../admin/messages.php">

                <i class="fa-solid fa-envelope"></i>

                Messages

            </a>

        </li>

        <li>

            <a href="../index.php">

                <i class="fa-solid fa-globe"></i>

                View Website

            </a>

        </li>

        <li class="logout">


            <a href="logout.php">


                <i class="fa-solid fa-right-from-bracket"></i>

                Logout


            </a>


        </li>



    </ul>


</div>





<style>
    .sidebar {

        position: fixed;

        left: 0;

        top: 0;

        width: 260px;

        height: 100vh;

        background: #111827;

        color: white;

        overflow-y: auto;

    }



    .sidebar-brand {

        padding: 22px;

        font-size: 22px;

        font-weight: bold;

        border-bottom: 1px solid #374151;

    }



    .sidebar-brand a {

        color: white;

        text-decoration: none;

    }



    .sidebar-menu {

        list-style: none;

        padding: 0;

        margin: 0;

    }



    .sidebar-menu li a {

        display: flex;

        align-items: center;

        gap: 12px;

        padding: 15px 20px;

        color: #d1d5db;

        text-decoration: none;

    }



    .sidebar-menu li a:hover,
    .sidebar-menu .active {

        background: #2563eb;

        color: white;

    }



    .sidebar-menu i {

        width: 22px;

    }



    .arrow {

        margin-left: auto;

    }



    .submenu {

        background: #1f2937;

        list-style: none;

    }



    .submenu a {

        padding-left: 55px !important;

        font-size: 14px;

    }



    .logout a {

        color: #ef4444 !important;

    }
</style>
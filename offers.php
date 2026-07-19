<?php

session_start();

include "config/database.php";


// Get Active Offers

$offer_query = $conn->prepare(
    "SELECT * FROM offers 
     WHERE status='Active'
     ORDER BY id DESC"
);

$offer_query->execute();

$offers = $offer_query->fetchAll(PDO::FETCH_ASSOC);





// Destinations

$destination_query = $conn->prepare(
    "SELECT * FROM destinations
     WHERE status='Active'
     LIMIT 6"
);

$destination_query->execute();

$destinations = $destination_query->fetchAll(PDO::FETCH_ASSOC);






// Airlines

$airline_query = $conn->prepare(
    "SELECT * FROM airlines
     WHERE status='Active'
     LIMIT 6"
);


$airline_query->execute();


$airlines = $airline_query->fetchAll(PDO::FETCH_ASSOC);



?>



<!DOCTYPE html>

<html lang="en">


<head>


    <meta charset="UTF-8">


    <meta name="viewport" content="width=device-width, initial-scale=1.0">


    <title>
        Sky Lanka | Offers
    </title>




    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet">



    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">





    <style>
        body {

            font-family: 'Segoe UI', sans-serif;

        }




        .navbar {

            box-shadow: 0 2px 10px rgba(0, 0, 0, .2);

        }





        .hero {


            height: 450px;


            background:

                linear-gradient(rgba(0, 0, 0, .5),
                    rgba(0, 0, 0, .5)),

                url("https://images.unsplash.com/photo-1436491865332-7a61a109cc05?w=1920&q=80");


            background-size: cover;

            background-position: center;

            display: flex;

            align-items: center;

            justify-content: center;

            color: white;


        }






        .offer-card {


            border-radius: 15px;

            overflow: hidden;

            transition: .3s;


        }



        .offer-card:hover {

            transform: translateY(-10px);

        }





        .offer-card img {


            height: 220px;

            width: 100%;

            object-fit: cover;


        }





        .discount {


            position: absolute;

            top: 15px;

            right: 15px;

            background: #dc3545;

            color: white;

            padding: 8px 15px;

            border-radius: 20px;

            font-weight: bold;


        }






        .destination img {


            height: 200px;

            object-fit: cover;


        }





        .airline-box {


            background: white;

            padding: 30px;

            border-radius: 15px;

            box-shadow: 0 5px 15px rgba(0, 0, 0, .1);


        }





        footer {


            background: #111;

            color: white;


        }
    </style>



</head>




<body>




    <!-- NAVBAR -->

    <nav class="navbar navbar-expand-lg navbar-dark bg-primary fixed-top">

        <div class="container">


            <a class="navbar-brand fw-bold" href="index.php">

                <i class="fa fa-plane"></i>
                Sky Lanka

            </a>



            <button class="navbar-toggler"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#menu">

                <span class="navbar-toggler-icon"></span>

            </button>




            <div class="collapse navbar-collapse" id="menu">



                <!-- LEFT MENU -->

                <ul class="navbar-nav ms-auto">



                    <li class="nav-item">

                        <a class="nav-link"
                            href="index.php">

                            Home

                        </a>

                    </li>




                    <li class="nav-item">

                        <a class="nav-link"
                            href="flights.php">

                            Flights

                        </a>

                    </li>




                    <li class="nav-item">

                        <a class="nav-link active"
                            href="offers.php">

                            Offers

                        </a>

                    </li>




                    <li class="nav-item">

                        <a class="nav-link"
                            href="contact.php">

                            Contact

                        </a>

                    </li>



                </ul>






                <!-- USER AREA -->


                <ul class="navbar-nav ms-3">


                    <?php if (isset($_SESSION['user_id'])) { ?>



                        <li class="nav-item dropdown">



                            <a class="nav-link dropdown-toggle text-white"
                                href="#"
                                role="button"
                                data-bs-toggle="dropdown">


                                <i class="fa fa-user-circle"></i>

                                <?= htmlspecialchars($_SESSION['user_name']); ?>


                            </a>




                            <ul class="dropdown-menu dropdown-menu-end">



                                <li>

                                    <a class="dropdown-item"
                                        href="user-dashboard.php">

                                        <i class="fa fa-dashboard"></i>

                                        Dashboard

                                    </a>

                                </li>




                                <li>

                                    <a class="dropdown-item"
                                        href="profile.php">

                                        <i class="fa fa-user-edit"></i>

                                        My Profile

                                    </a>

                                </li>





                                <li>
                                    <hr class="dropdown-divider">
                                </li>





                                <li>

                                    <a class="dropdown-item text-danger"
                                        href="logout.php">


                                        <i class="fa fa-sign-out-alt"></i>

                                        Logout


                                    </a>


                                </li>



                            </ul>



                        </li>





                    <?php } else { ?>



                        <li class="nav-item">


                            <a href="login.php"
                                class="btn btn-light">


                                <i class="fa fa-user"></i>

                                Login


                            </a>


                        </li>





                        <li class="nav-item ms-2">


                            <a href="register.php"
                                class="btn btn-warning">


                                <i class="fa fa-user-plus"></i>

                                Register


                            </a>


                        </li>



                    <?php } ?>



                </ul>




            </div>


        </div>


    </nav>










    <!-- HERO -->


    <section class="hero">


        <div class="text-center">


            <h1 class="display-3 fw-bold">

                Exclusive Flight Offers

            </h1>



            <p class="fs-4">

                Save more on your next journey

            </p>


            <a href="#offers"
                class="btn btn-warning btn-lg">


                View Offers


            </a>



        </div>


    </section>









    <!-- SEARCH -->


    <section class="container py-5">


        <div class="card shadow p-4">


            <h3 class="text-center mb-4">

                Search Offers

            </h3>




            <div class="row">


                <div class="col-md-10">


                    <input type="text"
                        id="searchOffer"
                        class="form-control"
                        placeholder="Search offers...">


                </div>



                <div class="col-md-2">


                    <button class="btn btn-primary w-100">

                        Search

                    </button>


                </div>


            </div>


        </div>


    </section>









    <!-- OFFERS -->


    <section class="container py-5"
        id="offers">


        <h2 class="text-center mb-5">

            Latest Offers

        </h2>



        <div class="row">



            <?php foreach ($offers as $offer) { ?>


                <div class="col-md-4 mb-4 offer-item">


                    <div class="card offer-card shadow position-relative">



                        <img src="../uploads/offers/<?= $offer['image']; ?>">



                        <span class="discount">

                            <?= $offer['discount']; ?>

                            OFF

                        </span>




                        <div class="card-body">


                            <h4>

                                <?= $offer['title']; ?>

                            </h4>



                            <p>

                                <?= $offer['description']; ?>

                            </p>




                            <a href="booking.php"
                                class="btn btn-primary">


                                Book Now


                            </a>



                        </div>


                    </div>


                </div>



            <?php } ?>



        </div>


    </section>








    <!-- DESTINATIONS 


    <section class="bg-light py-5">


        <div class="container">


            <h2 class="text-center mb-5">

                Popular Destinations

            </h2>




            <div class="row">


                <?php foreach ($destinations as $destination) { ?>


                    <div class="col-md-4 mb-4">


                        <div class="card destination shadow">


                            <img src="admin/uploads/destinations/<?= $destination['image']; ?>">



                            <div class="card-body">


                                <h4>

                                    <?= $destination['name']; ?>

                                </h4>


                                <p>

                                    <?= $destination['description']; ?>

                                </p>


                            </div>



                        </div>


                    </div>


                <?php } ?>


            </div>


        </div>


    </section>-->









    <!-- AIRLINES 


    <section class="container py-5">


        <h2 class="text-center mb-5">

            Airline Special Deals

        </h2>



        <div class="row text-center">


            <?php foreach ($airlines as $airline) { ?>


                <div class="col-md-3 mb-3">


                    <div class="airline-box">


                        <h5>

                            <?= $airline['name']; ?>

                        </h5>


                    </div>


                </div>


            <?php } ?>



        </div>


    </section>-->









    <!-- COUPON 


    <section class="bg-primary text-white py-5">


        <div class="container text-center">


            <h2>

                Have a Coupon?

            </h2>


            <p>

                Apply your promo code during booking

            </p>




            <div class="row justify-content-center">


                <div class="col-md-5">


                    <input class="form-control"
                        placeholder="Enter Coupon Code">


                </div>



            </div>


        </div>


    </section>-->








    <!-- NEWSLETTER 


    <section class="container py-5 text-center">


        <h2>

            Get Latest Offers

        </h2>



        <form action="newsletter.php"
            method="POST"
            class="row justify-content-center mt-3">


            <div class="col-md-5">


                <input type="email"
                    name="email"
                    class="form-control"
                    placeholder="Email Address">


            </div>



            <div class="col-md-2">


                <button class="btn btn-primary">

                    Subscribe

                </button>


            </div>


        </form>


    </section>-->








    <!-- FOOTER -->


    <footer class="py-4 text-center">


        <h4>

            Sky Lanka Air Ticket Booking

        </h4>


        <p>

            © 2026 All Rights Reserved

        </p>


    </footer>







    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>



    <script>
        // Offer Search


        document.getElementById("searchOffer")
            .addEventListener("keyup", function() {


                let value = this.value.toLowerCase();



                document.querySelectorAll(".offer-item")
                    .forEach(function(card) {



                        if (card.innerText.toLowerCase().includes(value)) {


                            card.style.display = "block";


                        } else {


                            card.style.display = "none";


                        }



                    });


            });
    </script>



</body>

</html>
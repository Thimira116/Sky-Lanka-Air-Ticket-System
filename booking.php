<?php

session_start();

include "config/database.php";


// ===============================
// CHECK USER LOGIN
// ===============================

if (!isset($_SESSION['user_id'])) {

    header("Location: login.php");
    exit();
}



// ===============================
// GET FLIGHT ID
// ===============================

if (!isset($_GET['flight_id'])) {

    header("Location: index.php");
    exit();
}


$flight_id = $_GET['flight_id'];




// ===============================
// GET FLIGHT DETAILS
// ===============================


$flight_query = $conn->prepare("

SELECT 

flights.*,


airlines.name AS airline_name,
airlines.logo,


a1.city AS departure_city,
a1.code AS departure_code,


a2.city AS arrival_city,
a2.code AS arrival_code


FROM flights


JOIN airlines

ON flights.airline_id = airlines.id



JOIN airports a1

ON flights.departure_airport_id = a1.id



JOIN airports a2

ON flights.arrival_airport_id = a2.id



WHERE flights.id = ?

");


$flight_query->execute([$flight_id]);


$flight = $flight_query->fetch(PDO::FETCH_ASSOC);



if (!$flight) {

    echo "Flight not found";
    exit();
}



?>



<!DOCTYPE html>
<html>

<head>

    <title>
        Flight Booking
    </title>


    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">


    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">


    <style>
        .flight-card {

            border-radius: 15px;

        }


        .airline-logo {

            width: 90px;
            height: 90px;
            object-fit: contain;

        }



        .price-box {

            background: #f8f9fa;
            padding: 20px;
            border-radius: 10px;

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


                <ul class="navbar-nav ms-auto align-items-center">


                    <!-- HOME -->

                    <li class="nav-item">

                        <a class="nav-link"
                            href="index.php">

                            Home

                        </a>

                    </li>




                    <!-- FLIGHTS -->

                    <li class="nav-item">

                        <a class="nav-link"
                            href="flights.php">

                            Flights

                        </a>

                    </li>




                    <!-- OFFERS -->

                    <li class="nav-item">

                        <a class="nav-link"
                            href="offers.php">

                            Offers

                        </a>

                    </li>




                    <!-- CONTACT -->

                    <li class="nav-item">

                        <a class="nav-link"
                            href="contact.php">

                            Contact

                        </a>

                    </li>





                    <?php if (isset($_SESSION['user_id'])) { ?>


                        <!-- USER DROPDOWN -->

                        <li class="nav-item dropdown ms-3">


                            <a class="nav-link dropdown-toggle text-white"
                                href="#"
                                role="button"
                                data-bs-toggle="dropdown"
                                aria-expanded="false">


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



                        <!-- LOGIN BUTTON -->

                        <li class="nav-item ms-3">


                            <a href="login.php"
                                class="btn btn-light">


                                <i class="fa fa-user"></i>

                                Login


                            </a>


                        </li>





                        <!-- REGISTER BUTTON -->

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

    <br>



    <div class="container py-5">


        <h2 class="mb-4">

            <i class="fa fa-plane"></i>

            Flight Booking

        </h2>




        <div class="card shadow flight-card p-4">



            <div class="row align-items-center">



                <!-- AIRLINE -->

                <div class="col-md-3 text-center">


                    <?php if (!empty($flight['logo'])) { ?>


                        <img src="assets/images/<?= htmlspecialchars($flight['logo']); ?>"
                            class="airline-logo mb-3">


                    <?php } ?>


                    <h5>

                        <?= htmlspecialchars($flight['airline_name']); ?>

                    </h5>



                    <h6 class="text-muted">

                        Flight No:

                        <?= htmlspecialchars($flight['flight_number']); ?>


                    </h6>


                </div>






                <!-- ROUTE -->

                <div class="col-md-6 text-center">


                    <div class="row">


                        <div class="col">


                            <h4>

                                <?= $flight['departure_code']; ?>

                            </h4>


                            <p>

                                <?= $flight['departure_city']; ?>

                            </p>


                        </div>



                        <div class="col">


                            <i class="fa fa-arrow-right fa-2x text-primary"></i>


                            <p>

                                <?= $flight['duration']; ?>

                            </p>


                        </div>



                        <div class="col">


                            <h4>

                                <?= $flight['arrival_code']; ?>

                            </h4>


                            <p>

                                <?= $flight['arrival_city']; ?>

                            </p>



                        </div>


                    </div>


                </div>







                <!-- PRICE -->

                <div class="col-md-3">


                    <div class="price-box text-center">


                        <h5>

                            Price

                        </h5>


                        <h3 class="text-primary">

                            Rs.

                            <?= number_format($flight['price']); ?>

                        </h3>


                        <p>

                            <?= $flight['class']; ?>

                            Class

                        </p>



                        <p>

                            Available Seats:

                            <?= $flight['available_seats']; ?>

                        </p>



                    </div>


                </div>



            </div>



            <hr>




            <!-- TIME DETAILS -->


            <div class="row text-center">


                <div class="col-md-6">


                    <h6>

                        Departure

                    </h6>


                    <p>

                        <?= date(
                            "d M Y - h:i A",
                            strtotime($flight['departure_time'])
                        ); ?>

                    </p>


                </div>





                <div class="col-md-6">


                    <h6>

                        Arrival

                    </h6>


                    <p>

                        <?= date(
                            "d M Y - h:i A",
                            strtotime($flight['arrival_time'])
                        ); ?>

                    </p>


                </div>



            </div>




        </div>







        <!-- CONTINUE BUTTON -->


        <div class="text-end mt-4">


            <a href="passenger_details.php?flight_id=<?= $flight_id; ?>"
                class="btn btn-primary btn-lg">


                Continue Booking

                <i class="fa fa-arrow-right"></i>


            </a>


        </div>




    </div>


</body>

</html>
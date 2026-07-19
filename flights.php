<?php

session_start();

include "config/database.php";


// GET AIRPORTS

$airport_query = $conn->prepare(
    "SELECT * FROM airports ORDER BY city ASC"
);

$airport_query->execute();

$airports = $airport_query->fetchAll(PDO::FETCH_ASSOC);



// GET AIRLINES

$airline_query = $conn->prepare(
    "SELECT * FROM airlines 
     WHERE status='Active'
     ORDER BY name ASC"
);

$airline_query->execute();

$airlines = $airline_query->fetchAll(PDO::FETCH_ASSOC);



// SEARCH VARIABLES

$from = $_GET['from'] ?? '';

$to = $_GET['to'] ?? '';

$date = $_GET['date'] ?? '';

$class = $_GET['class'] ?? '';

$passengers = $_GET['passengers'] ?? 1;


// FILTER VARIABLES

$prices = $_GET['price'] ?? [];

$airline_filter = $_GET['airline'] ?? [];

$time_filter = $_GET['time'] ?? [];

$class_filter = $_GET['flight_class'] ?? [];

$sort = $_GET['sort'] ?? '';



$flights = [];



// SEARCH FLIGHTS

if (isset($_GET['search']) || !empty($_GET['sort']) || empty($_GET)) {


    $sql = "

SELECT

flights.*,

airlines.name AS airline_name,

airlines.logo,

a1.city AS from_city,

a1.code AS from_code,

a2.city AS to_city,

a2.code AS to_code

FROM flights

JOIN airlines

ON flights.airline_id = airlines.id

JOIN airports a1

ON flights.departure_airport_id = a1.id

JOIN airports a2

ON flights.arrival_airport_id = a2.id

WHERE flights.status='Scheduled'

";


    $params = [];



    // FROM FILTER

    if (!empty($from)) {

        $sql .= " AND flights.departure_airport_id=? ";

        $params[] = $from;
    }



    // TO FILTER

    if (!empty($to)) {

        $sql .= " AND flights.arrival_airport_id=? ";

        $params[] = $to;
    }



    // DATE FILTER

    if (!empty($date)) {

        $sql .= " AND DATE(flights.departure_time)=? ";

        $params[] = $date;
    }



    // SEARCH CLASS

    if (!empty($class)) {

        $sql .= " AND flights.class=? ";

        $params[] = $class;
    }



    // PRICE FILTER

    if (!empty($prices)) {


        $price_conditions = [];


        foreach ($prices as $price) {


            if ($price == "100000") {

                $price_conditions[] = "flights.price < 100000";
            } elseif ($price == "200000") {

                $price_conditions[] = "flights.price BETWEEN 100000 AND 200000";
            } elseif ($price == "300000") {

                $price_conditions[] = "flights.price > 200000";
            }
        }


        if (count($price_conditions) > 0) {

            $sql .= " AND (" . implode(" OR ", $price_conditions) . ") ";
        }
    }



    // AIRLINE FILTER

    if (!empty($airline_filter)) {


        $placeholders = implode(
            ",",
            array_fill(
                0,
                count($airline_filter),
                "?"
            )
        );


        $sql .= " AND flights.airline_id IN ($placeholders) ";


        foreach ($airline_filter as $airline) {

            $params[] = $airline;
        }
    }



    // DEPARTURE TIME FILTER

    if (!empty($time_filter)) {


        $time_conditions = [];


        foreach ($time_filter as $time) {


            if ($time == "morning") {

                $time_conditions[] = "HOUR(flights.departure_time) BETWEEN 5 AND 11";
            } elseif ($time == "afternoon") {

                $time_conditions[] = "HOUR(flights.departure_time) BETWEEN 12 AND 16";
            } elseif ($time == "night") {

                $time_conditions[] = "HOUR(flights.departure_time) BETWEEN 17 AND 23";
            }
        }


        if (count($time_conditions) > 0) {

            $sql .= " AND (" . implode(" OR ", $time_conditions) . ") ";
        }
    }



    // CLASS FILTER

    if (!empty($class_filter)) {


        $placeholders = implode(
            ",",
            array_fill(
                0,
                count($class_filter),
                "?"
            )
        );


        $sql .= " AND flights.class IN ($placeholders) ";


        foreach ($class_filter as $c) {

            $params[] = $c;
        }
    }



    // SORTING

    if ($sort == "price") {


        $sql .= " ORDER BY flights.price ASC ";
    } elseif ($sort == "duration") {


        $sql .= " ORDER BY flights.duration ASC ";
    } elseif ($sort == "departure") {


        $sql .= " ORDER BY flights.departure_time ASC ";
    } else {


        $sql .= " ORDER BY flights.departure_time ASC ";
    }



    // EXECUTE

    $query = $conn->prepare($sql);

    $query->execute($params);

    $flights = $query->fetchAll(PDO::FETCH_ASSOC);
}


?>



<!DOCTYPE html>

<html lang="en">


<head>


    <meta charset="UTF-8">


    <meta name="viewport" content="width=device-width, initial-scale=1.0">


    <title>

        Sky Lanka | Flights

    </title>



    <!-- Bootstrap -->

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet">



    <!-- Font Awesome -->

    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">





    <style>
        body {

            font-family: 'Segoe UI', sans-serif;

            background: #f8f9fa;

        }




        /* Navbar */


        .navbar {

            box-shadow: 0 2px 10px rgba(0, 0, 0, .2);

        }





        /* Page Banner */


        .flight-banner {


            height: 350px;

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





        /* Search Box */


        .search-box {


            background: white;

            padding: 30px;

            border-radius: 15px;

            box-shadow: 0 5px 20px rgba(0, 0, 0, .2);


            margin-top: -80px;

            position: relative;

            z-index: 10;


        }





        .trip-type label {


            margin-right: 20px;


        }




        .form-label {


            font-weight: 600;


        }





        .btn-search {


            background: #0d6efd;

            color: white;

            height: 45px;


        }





        /* Flight Card */


        .flight-card {


            background: white;

            border-radius: 15px;

            padding: 20px;

            box-shadow: 0 3px 15px rgba(0, 0, 0, .1);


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

                        <a class="nav-link active"
                            href="flights.php">

                            Flights

                        </a>

                    </li>




                    <li class="nav-item">

                        <a class="nav-link"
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







    <!-- BANNER -->


    <section class="flight-banner">


        <div class="text-center">


            <h1 class="display-4 fw-bold">

                Search Flights

            </h1>


            <p class="fs-4">

                Find the best flights worldwide

            </p>


        </div>


    </section>







    <!-- SEARCH FORM -->


    <div class="container">


        <div class="search-box">



            <form method="GET"
                action="flights.php">



                <!-- Trip Type -->


                <div class="trip-type mb-3">


                    <label>

                        <input type="radio"
                            name="trip"
                            checked>

                        One Way

                    </label>



                    <label>

                        <input type="radio"
                            name="trip">

                        Round Trip

                    </label>


                </div>





                <div class="row g-3">



                    <!-- FROM -->


                    <div class="col-md-3">


                        <label class="form-label">

                            From

                        </label>


                        <select name="from"
                            class="form-control">


                            <option value="">

                                Select Airport

                            </option>



                            <?php foreach ($airports as $airport) { ?>


                                <option value="<?= $airport['id']; ?>">


                                    <?= $airport['city']; ?>

                                    (<?= $airport['code']; ?>)


                                </option>


                            <?php } ?>



                        </select>


                    </div>





                    <!-- TO -->


                    <div class="col-md-3">


                        <label class="form-label">

                            To

                        </label>


                        <select name="to"
                            class="form-control">


                            <option value="">

                                Select Airport

                            </option>



                            <?php foreach ($airports as $airport) { ?>


                                <option value="<?= $airport['id']; ?>">


                                    <?= $airport['city']; ?>

                                    (<?= $airport['code']; ?>)


                                </option>


                            <?php } ?>



                        </select>


                    </div>






                    <!-- DATE -->


                    <div class="col-md-2">


                        <label class="form-label">

                            Departure

                        </label>


                        <input type="date"
                            name="date"
                            class="form-control">


                    </div>





                    <!-- PASSENGERS -->


                    <div class="col-md-2">


                        <label class="form-label">

                            Passengers

                        </label>


                        <select name="passengers"
                            class="form-control">


                            <option>

                                1 Adult

                            </option>


                            <option>

                                2 Adults

                            </option>


                            <option>

                                3 Adults

                            </option>


                            <option>

                                4 Adults

                            </option>


                        </select>


                    </div>





                    <!-- CLASS -->


                    <div class="col-md-2">


                        <label class="form-label">

                            Class

                        </label>


                        <select name="class"
                            class="form-control">


                            <option value="Economy">

                                Economy

                            </option>


                            <option value="Business">

                                Business

                            </option>


                            <option value="First Class">

                                First Class

                            </option>



                        </select>


                    </div>




                </div>





                <div class="text-end mt-4">


                    <button class="btn btn-search px-5"
                        name="search">


                        <i class="fa fa-search"></i>

                        Search Flights


                    </button>



                </div>




            </form>



        </div>


    </div>

    <!-- MAIN FLIGHT CONTENT -->


    <section class="container py-5">


        <div class="row g-4">





            <!-- FILTER SIDEBAR -->

            <div class="col-lg-3">


                <div class="card shadow p-3">


                    <h4 class="mb-4">

                        <i class="fa fa-filter"></i>

                        Filters

                    </h4>


                    <form method="GET" action="flights.php">


                        <!-- Keep Search Values -->

                        <input type="hidden" name="from" value="<?= $from ?>">

                        <input type="hidden" name="to" value="<?= $to ?>">

                        <input type="hidden" name="date" value="<?= $date ?>">

                        <input type="hidden" name="search" value="1">



                        <!-- PRICE FILTER -->

                        <h6>

                            Price Range

                        </h6>


                        <?php

                        $prices = $_GET['price'] ?? [];

                        ?>


                        <div class="form-check">


                            <input class="form-check-input"
                                type="checkbox"
                                name="price[]"
                                value="100000"
                                <?= in_array("100000", $prices) ? "checked" : "" ?>>


                            <label class="form-check-label">

                                Below Rs.100,000

                            </label>


                        </div>



                        <div class="form-check">


                            <input class="form-check-input"
                                type="checkbox"
                                name="price[]"
                                value="200000"
                                <?= in_array("200000", $prices) ? "checked" : "" ?>>


                            <label class="form-check-label">

                                Rs.100,000 - Rs.200,000

                            </label>


                        </div>




                        <div class="form-check mb-4">


                            <input class="form-check-input"
                                type="checkbox"
                                name="price[]"
                                value="300000"
                                <?= in_array("300000", $prices) ? "checked" : "" ?>>


                            <label class="form-check-label">

                                Above Rs.200,000

                            </label>


                        </div>





                        <hr>



                        <!-- AIRLINE FILTER -->


                        <h6>

                            Airlines

                        </h6>


                        <?php

                        $selected_airlines = $_GET['airline'] ?? [];

                        ?>


                        <?php foreach ($airlines as $airline) { ?>


                            <div class="form-check">


                                <input class="form-check-input"
                                    type="checkbox"
                                    name="airline[]"
                                    value="<?= $airline['id']; ?>"
                                    <?= in_array($airline['id'], $selected_airlines) ? "checked" : "" ?>>


                                <label class="form-check-label">


                                    <?= htmlspecialchars($airline['name']); ?>


                                </label>


                            </div>



                        <?php } ?>




                        <hr>




                        <!-- DEPARTURE TIME -->


                        <h6>

                            Departure Time

                        </h6>



                        <?php

                        $times = $_GET['time'] ?? [];

                        ?>



                        <div class="form-check">


                            <input class="form-check-input"
                                type="checkbox"
                                name="time[]"
                                value="morning"
                                <?= in_array("morning", $times) ? "checked" : "" ?>>


                            <label class="form-check-label">

                                Morning (5AM - 12PM)

                            </label>


                        </div>





                        <div class="form-check">


                            <input class="form-check-input"
                                type="checkbox"
                                name="time[]"
                                value="afternoon"
                                <?= in_array("afternoon", $times) ? "checked" : "" ?>>


                            <label class="form-check-label">

                                Afternoon (12PM - 5PM)

                            </label>


                        </div>





                        <div class="form-check">


                            <input class="form-check-input"
                                type="checkbox"
                                name="time[]"
                                value="night"
                                <?= in_array("night", $times) ? "checked" : "" ?>>


                            <label class="form-check-label">

                                Night (5PM - 12AM)

                            </label>


                        </div>





                        <hr>




                        <!-- CLASS FILTER -->


                        <h6>

                            Travel Class

                        </h6>



                        <?php

                        $classes = $_GET['flight_class'] ?? [];

                        ?>



                        <div class="form-check">


                            <input class="form-check-input"
                                type="checkbox"
                                name="flight_class[]"
                                value="Economy"
                                <?= in_array("Economy", $classes) ? "checked" : "" ?>>


                            <label class="form-check-label">

                                Economy

                            </label>


                        </div>





                        <div class="form-check">


                            <input class="form-check-input"
                                type="checkbox"
                                name="flight_class[]"
                                value="Business"
                                <?= in_array("Business", $classes) ? "checked" : "" ?>>


                            <label class="form-check-label">

                                Business

                            </label>


                        </div>





                        <div class="form-check">


                            <input class="form-check-input"
                                type="checkbox"
                                name="flight_class[]"
                                value="First Class"
                                <?= in_array("First Class", $classes) ? "checked" : "" ?>>


                            <label class="form-check-label">

                                First Class

                            </label>


                        </div>




                        <button class="btn btn-primary w-100 mt-4">

                            <i class="fa fa-filter"></i>

                            Apply Filters

                        </button>



                    </form>


                </div>


            </div>

            <!-- FLIGHT RESULTS -->


            <div class="col-lg-9">



                <div class="d-flex justify-content-between mb-3">


                    <h3>

                        Available Flights

                    </h3>



                    <form method="GET"
                        action="flights.php">


                        <!-- Keep Search Values -->

                        <input type="hidden"
                            name="from"
                            value="<?= htmlspecialchars($from); ?>">


                        <input type="hidden"
                            name="to"
                            value="<?= htmlspecialchars($to); ?>">


                        <input type="hidden"
                            name="date"
                            value="<?= htmlspecialchars($date); ?>">


                        <input type="hidden"
                            name="search"
                            value="1">



                        <!-- Keep Airline Filters -->

                        <?php foreach ($airline_filter as $airline) { ?>

                            <input type="hidden"
                                name="airline[]"
                                value="<?= $airline; ?>">

                        <?php } ?>



                        <!-- Keep Price Filters -->

                        <?php foreach ($prices as $p) { ?>

                            <input type="hidden"
                                name="price[]"
                                value="<?= $p; ?>">

                        <?php } ?>



                        <!-- Keep Time Filters -->

                        <?php foreach ($time_filter as $time) { ?>

                            <input type="hidden"
                                name="time[]"
                                value="<?= $time; ?>">

                        <?php } ?>



                        <!-- Keep Class Filters -->

                        <?php foreach ($class_filter as $c) { ?>

                            <input type="hidden"
                                name="flight_class[]"
                                value="<?= $c; ?>">

                        <?php } ?>




                        <select name="sort"
                            class="form-control"
                            style="width:220px"
                            onchange="this.form.submit()">



                            <option value="">

                                Sort By

                            </option>



                            <option value="price"
                                <?= ($sort == "price") ? "selected" : "" ?>>

                                Lowest Price

                            </option>




                            <option value="duration"
                                <?= ($sort == "duration") ? "selected" : "" ?>>

                                Shortest Duration

                            </option>





                            <option value="departure"
                                <?= ($sort == "departure") ? "selected" : "" ?>>

                                Early Departure

                            </option>



                        </select>



                    </form>


                </div>






                <?php if (count($flights) > 0) { ?>





                    <?php foreach ($flights as $flight) { ?>





                        <div class="flight-card mb-4">



                            <div class="row align-items-center">





                                <!-- AIRLINE -->


                                <div class="col-md-2 text-center">



                                    <?php if (!empty($flight['logo'])) { ?>


                                        <img src="admin/uploads/airlines/<?= $flight['logo']; ?>"
                                            width="60">


                                    <?php } ?>


                                    <h6 class="mt-2">

                                        <?= $flight['airline_name']; ?>

                                    </h6>



                                </div>








                                <!-- ROUTE -->


                                <div class="col-md-4">


                                    <h5>


                                        <?= $flight['from_city']; ?>

                                        (<?= $flight['from_code']; ?>)


                                        <i class="fa fa-plane text-primary mx-2"></i>


                                        <?= $flight['to_city']; ?>

                                        (<?= $flight['to_code']; ?>)


                                    </h5>



                                    <p>


                                        <strong>

                                            Flight No:

                                        </strong>


                                        <?= $flight['flight_number']; ?>


                                    </p>




                                    <p>


                                        <strong>

                                            Duration:

                                        </strong>


                                        <?= $flight['duration']; ?>


                                    </p>



                                </div>







                                <!-- TIME -->


                                <div class="col-md-3">


                                    <p>


                                        <i class="fa fa-clock"></i>


                                        Departure:


                                        <br>


                                        <strong>


                                            <?= $flight['departure_time']; ?>


                                        </strong>


                                    </p>




                                    <p>


                                        Arrival:


                                        <br>


                                        <strong>


                                            <?= $flight['arrival_time']; ?>


                                        </strong>


                                    </p>



                                </div>







                                <!-- PRICE -->


                                <div class="col-md-3 text-end">


                                    <h4 class="text-primary">


                                        Rs.

                                        <?= number_format($flight['price']); ?>


                                    </h4>



                                    <p>


                                        Class:


                                        <b>

                                            <?= $flight['class']; ?>

                                        </b>


                                    </p>




                                    <button class="btn btn-outline-primary mb-2"
                                        data-bs-toggle="modal"
                                        data-bs-target="#flight<?= $flight['id']; ?>">



                                        <i class="fa fa-info-circle"></i>

                                        Details



                                    </button>





                                    <a href="booking.php?flight_id=<?= $flight['id']; ?>"
                                        class="btn btn-primary w-100">


                                        Select Flight


                                    </a>



                                </div>




                            </div>


                        </div>







                        <!-- FLIGHT DETAILS MODAL -->



                        <div class="modal fade"
                            id="flight<?= $flight['id']; ?>">



                            <div class="modal-dialog">


                                <div class="modal-content">



                                    <div class="modal-header">


                                        <h5 class="modal-title">

                                            Flight Details

                                        </h5>


                                        <button class="btn-close"
                                            data-bs-dismiss="modal">

                                        </button>


                                    </div>





                                    <div class="modal-body">


                                        <h5>

                                            <?= $flight['airline_name']; ?>

                                        </h5>



                                        <hr>



                                        <p>

                                            <strong>

                                                Flight Number:

                                            </strong>


                                            <?= $flight['flight_number']; ?>


                                        </p>



                                        <p>

                                            <strong>

                                                Route:

                                            </strong>


                                            <?= $flight['from_city']; ?>


                                            to


                                            <?= $flight['to_city']; ?>


                                        </p>





                                        <p>

                                            <strong>

                                                Departure:

                                            </strong>


                                            <?= $flight['departure_time']; ?>


                                        </p>





                                        <p>

                                            <strong>

                                                Arrival:

                                            </strong>


                                            <?= $flight['arrival_time']; ?>


                                        </p>





                                        <p>

                                            <strong>

                                                Aircraft:

                                            </strong>


                                            <?= $flight['aircraft'] ?? "Not Available"; ?>


                                        </p>





                                        <p>

                                            <strong>

                                                Baggage:

                                            </strong>


                                            <?= $flight['baggage'] ?? "30KG"; ?>


                                        </p>





                                        <p>

                                            <strong>

                                                Refund:

                                            </strong>


                                            Available


                                        </p>



                                    </div>





                                    <div class="modal-footer">


                                        <a href="booking.php?flight_id=<?= $flight['id']; ?>"
                                            class="btn btn-primary">


                                            Book Now


                                        </a>



                                    </div>




                                </div>


                            </div>


                        </div>







                    <?php } ?>





                <?php } else { ?>





                    <!-- NO RESULT -->


                    <div class="card shadow text-center p-5">


                        <i class="fa fa-plane-slash fa-4x text-danger mb-3"></i>



                        <h3>

                            No Flights Found

                        </h3>



                        <p>

                            Try changing your date, destination or class.

                        </p>



                        <a href="flights.php"
                            class="btn btn-primary">


                            Modify Search


                        </a>



                    </div>





                <?php } ?>





            </div>



        </div>



    </section>
    <!-- POPULAR ROUTES


    <section class="container py-5">


        <h2 class="text-center mb-4">

            Popular Routes

        </h2>



        <div class="row g-4">



            <div class="col-md-4">


                <div class="card shadow p-4 text-center">


                    <i class="fa fa-plane-departure fa-3x text-primary mb-3"></i>


                    <h5>

                        Colombo (CMB)

                    </h5>


                    <p>

                        ↓

                    </p>


                    <h5>

                        Dubai (DXB)

                    </h5>


                    <p>

                        From Rs.120,000

                    </p>


                    <a href="flights.php?from=1&to=2"
                        class="btn btn-outline-primary">

                        Search Flight

                    </a>


                </div>


            </div>







            <div class="col-md-4">


                <div class="card shadow p-4 text-center">


                    <i class="fa fa-plane-departure fa-3x text-primary mb-3"></i>


                    <h5>

                        Colombo (CMB)

                    </h5>


                    <p>

                        ↓

                    </p>


                    <h5>

                        London (LHR)

                    </h5>


                    <p>

                        From Rs.250,000

                    </p>


                    <a href="flights.php?from=1&to=3"
                        class="btn btn-outline-primary">

                        Search Flight

                    </a>


                </div>


            </div>








            <div class="col-md-4">


                <div class="card shadow p-4 text-center">


                    <i class="fa fa-plane-departure fa-3x text-primary mb-3"></i>


                    <h5>

                        Colombo (CMB)

                    </h5>


                    <p>

                        ↓

                    </p>


                    <h5>

                        Singapore (SIN)

                    </h5>


                    <p>

                        From Rs.90,000

                    </p>


                    <a href="flights.php?from=1&to=4"
                        class="btn btn-outline-primary">

                        Search Flight

                    </a>


                </div>


            </div>





        </div>


    </section>-->








    <!-- RECENTLY VIEWED


    <section class="bg-light py-5">


        <div class="container">


            <h2 class="text-center mb-4">

                Recently Viewed Flights

            </h2>




            <div class="row">



                <div class="col-md-4">


                    <div class="card p-3 shadow">


                        <h5>

                            Colombo → Dubai

                        </h5>


                        <p>

                            SriLankan Airlines

                        </p>


                        <p>

                            Rs.120,000

                        </p>


                    </div>


                </div>





                <div class="col-md-4">


                    <div class="card p-3 shadow">


                        <h5>

                            Colombo → London

                        </h5>


                        <p>

                            Emirates

                        </p>


                        <p>

                            Rs.250,000

                        </p>


                    </div>


                </div>






                <div class="col-md-4">


                    <div class="card p-3 shadow">


                        <h5>

                            Colombo → Singapore

                        </h5>


                        <p>

                            Singapore Airlines

                        </p>


                        <p>

                            Rs.90,000

                        </p>


                    </div>


                </div>



            </div>



        </div>


    </section>-->








    <!-- WHY CHOOSE -->


    <section class="container py-5">


        <h2 class="text-center mb-5">

            Why Choose Sky Lanka?

        </h2>




        <div class="row text-center">



            <div class="col-md-4">


                <i class="fa fa-ticket fa-4x text-primary"></i>


                <h4 class="mt-3">

                    Easy Booking

                </h4>


                <p>

                    Book your flight within minutes.

                </p>


            </div>







            <div class="col-md-4">


                <i class="fa fa-lock fa-4x text-primary"></i>


                <h4 class="mt-3">

                    Secure Payment

                </h4>


                <p>

                    Safe and reliable payment system.

                </p>


            </div>







            <div class="col-md-4">


                <i class="fa fa-headset fa-4x text-primary"></i>


                <h4 class="mt-3">

                    24/7 Support

                </h4>


                <p>

                    Customer support anytime.

                </p>


            </div>




        </div>


    </section>








    <!-- NEWSLETTER


    <section class="bg-primary text-white py-5">


        <div class="container text-center">


            <h2>

                Get Latest Flight Offers

            </h2>


            <p>

                Subscribe and receive discounts.

            </p>




            <form action="newsletter.php"
                method="POST"
                class="row justify-content-center">



                <div class="col-md-5">


                    <input type="email"
                        name="email"
                        class="form-control"
                        placeholder="Enter your email"
                        required>


                </div>




                <div class="col-md-2">


                    <button class="btn btn-warning w-100">


                        Subscribe


                    </button>


                </div>




            </form>


        </div>


    </section> -->









    <!-- FOOTER -->


    <footer class="py-5">


        <div class="container">


            <div class="row">



                <div class="col-md-4">


                    <h4>

                        <i class="fa fa-plane"></i>

                        Sky Lanka

                    </h4>


                    <p>

                        Online Air Ticket Booking System

                    </p>


                </div>







                <div class="col-md-4">


                    <h5>

                        Quick Links

                    </h5>


                    <p>

                        <a href="index.php"
                            class="text-white text-decoration-none">

                            Home

                        </a>

                    </p>


                    <p>

                        <a href="flights.php"
                            class="text-white text-decoration-none">

                            Flights

                        </a>

                    </p>



                    <p>

                        <a href="contact.php"
                            class="text-white text-decoration-none">

                            Contact

                        </a>

                    </p>



                </div>







                <div class="col-md-4">


                    <h5>

                        Contact

                    </h5>


                    <p>

                        <i class="fa fa-phone"></i>

                        +94 77 123 4567

                    </p>



                    <p>

                        <i class="fa fa-envelope"></i>

                        support@skylanka.com

                    </p>


                </div>



            </div>





            <hr>



            <div class="text-center">


                <p>

                    © 2026 Sky Lanka Air Ticket Booking. All Rights Reserved.

                </p>


            </div>



        </div>


    </footer>








    <!-- BOOTSTRAP JS -->


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>





    <script>
        // Auto hide navbar on mobile after click


        let navLinks = document.querySelectorAll('.nav-link');


        let menu = document.querySelector('.navbar-collapse');


        navLinks.forEach(function(link) {


            link.addEventListener('click', function() {


                if (menu.classList.contains('show')) {


                    new bootstrap.Collapse(menu).hide();


                }


            });


        });
    </script>






</body>


</html>
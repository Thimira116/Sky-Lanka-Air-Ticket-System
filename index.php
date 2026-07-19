<?php

session_start();

include "config/database.php";


// Airports

$airport_query = $conn->prepare(
    "SELECT * FROM airports ORDER BY city ASC"
);

$airport_query->execute();

$airports = $airport_query->fetchAll(PDO::FETCH_ASSOC);



// Popular Destinations
// Top 6 destinations based on ticket bookings

$destination_query = $conn->prepare("

SELECT 

destinations.*,

COUNT(bookings.id) AS total_bookings


FROM destinations


LEFT JOIN airports

ON destinations.name = airports.city


LEFT JOIN flights

ON flights.arrival_airport_id = airports.id


LEFT JOIN bookings

ON bookings.flight_id = flights.id


WHERE destinations.status='Active'


GROUP BY destinations.id


ORDER BY total_bookings DESC


LIMIT 6

");


$destination_query->execute();

$destinations = $destination_query->fetchAll(PDO::FETCH_ASSOC);



// Airlines

$airline_query = $conn->prepare(
    "SELECT * FROM airlines 
     WHERE status='Active'
     ORDER BY name ASC"
);

$airline_query->execute();

$airlines = $airline_query->fetchAll(PDO::FETCH_ASSOC);



// Offers

$offer_query = $conn->prepare(
    "SELECT * FROM offers
     WHERE status='Active'
     LIMIT 4"
);

$offer_query->execute();

$offers = $offer_query->fetchAll(PDO::FETCH_ASSOC);



// Reviews

$review_query = $conn->prepare(

    "SELECT reviews.*, users.name

    FROM reviews

    JOIN users

    ON reviews.user_id = users.id

    WHERE reviews.status='Approved'

    LIMIT 5"

);

$review_query->execute();

$reviews = $review_query->fetchAll(PDO::FETCH_ASSOC);



?>


<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">


    <title>
        Sky Lanka Air Ticket Booking
    </title>


    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet">


    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">



    <style>
        body {

            font-family: 'Segoe UI', sans-serif;

        }


        /* HERO SECTION */

        .hero {

            height: 90vh;

            position: relative;

            overflow: hidden;

        }



        /* HERO SLIDER IMAGES */

        .carousel-item img {

            height: 90vh;

            width: 100%;

            object-fit: cover;

            filter: brightness(45%);

        }



        /* IMAGE ZOOM EFFECT */

        .carousel-item.active img {

            animation: zoomImage 8s;

        }



        @keyframes zoomImage {


            from {

                transform: scale(1);

            }


            to {

                transform: scale(1.1);

            }


        }



        /* HERO CONTENT ABOVE SLIDER */

        .hero-content {

            position: absolute;

            top: 50%;

            left: 50%;

            transform: translate(-50%, -50%);

            width: 90%;

            color: white;

            text-align: center;

            z-index: 10;

        }



        /* SEARCH BOX */

        .search-box {

            background: white;

            padding: 25px;

            border-radius: 15px;

            position: relative;

            z-index: 20;

            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.3);

        }



        /* SEARCH FORM LABELS */

        .search-box label {

            font-weight: 600;

        }



        /* SECTION TITLES */

        .section-title {

            text-align: center;

            margin-bottom: 40px;

        }



        /* DESTINATION CARDS */

        .destination-card img {

            height: 220px;

            object-fit: cover;

        }



        /* FOOTER */

        footer {

            background: #111;

            color: white;

        }

        /* Featured Airlines */

        .airline-card {
            border: none;
            border-radius: 15px;
            overflow: hidden;
            transition: .3s;
        }

        .airline-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 12px 25px rgba(0, 0, 0, .15);
        }

        .airline-logo {
            height: 180px;
            object-fit: contain;
            padding: 20px;
            background: #fff;
        }

        .airline-placeholder {
            height: 180px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #f8f9fa;
        }

        .airline-card .card-body {
            text-align: center;
        }

        .airline-card .btn {
            border-radius: 30px;
            padding: 8px 20px;
        }



        /* RESPONSIVE HERO */

        @media(max-width:768px) {


            .hero {

                height: 100vh;

            }


            .carousel-item img {

                height: 100vh;

            }


            .hero-content {

                width: 95%;

            }


            .search-box {

                padding: 15px;

            }



        }

        /* OFFER CARDS */

        .offer-card {
            border: none;
            border-radius: 15px;
            overflow: hidden;
            transition: .3s;
        }

        .offer-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 12px 25px rgba(0, 0, 0, .15);
        }

        .offer-image {
            height: 180px;
            object-fit: cover;
        }

        .offer-placeholder {
            height: 180px;
            display: flex;
            justify-content: center;
            align-items: center;
            background: #f8f9fa;
        }

        .offer-card .card-title {
            font-weight: 600;
        }

        .offer-card .card-text {
            min-height: 60px;
        }

        .offer-card .btn {
            border-radius: 30px;
            padding: 8px 22px;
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

                        <a class="nav-link active"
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





    <!-- HERO -->

    <section class="hero">


        <div id="slider"
            class="carousel slide carousel-fade"
            data-bs-ride="carousel"
            data-bs-interval="4000">


            <div class="carousel-inner">


                <!-- Sri Lanka -->

                <div class="carousel-item active">

                    <img src="https://images.unsplash.com/photo-1552465011-b4e21bf6e79a?w=1920&q=80"
                        class="d-block w-100"
                        alt="Sri Lanka">

                </div>



                <!-- Dubai -->

                <div class="carousel-item">

                    <img src="https://images.unsplash.com/photo-1518684079-3c830dcef090?auto=format&fit=crop&w=1920&q=80"
                        class="d-block w-100"
                        alt="Dubai">

                </div>



                <!-- Maldives -->

                <div class="carousel-item">

                    <img src="https://images.unsplash.com/photo-1514282401047-d79a71a590e8?auto=format&fit=crop&w=1920&q=80"
                        class="d-block w-100"
                        alt="Maldives">

                </div>



                <!-- Paris -->

                <div class="carousel-item">

                    <img src="https://images.unsplash.com/photo-1502602898657-3e91760cbb34?auto=format&fit=crop&w=1920&q=80"
                        class="d-block w-100"
                        alt="Paris">

                </div>



                <!-- Japan -->

                <div class="carousel-item">

                    <img src="https://images.unsplash.com/photo-1490806843957-31f4c9a91c65?auto=format&fit=crop&w=1920&q=80"
                        class="d-block w-100"
                        alt="Japan">

                </div>


            </div>

        </div>




        <div class="hero-content">


            <h1 class="display-3 fw-bold">


                <?php if (isset($_SESSION['user_id'])) { ?>

                    Welcome Back,
                    <?= htmlspecialchars($_SESSION['user_name']); ?>
                    ✈️


                <?php } else { ?>


                    Explore The World ✈️


                <?php } ?>


            </h1>


            <p class="fs-4">


                <?php if (isset($_SESSION['user_id'])) { ?>


                    Ready for your next journey?
                    Search and book your flight now.


                <?php } else { ?>


                    Discover amazing destinations and book your flights easily


                <?php } ?>


            </p>



            <div class="search-box mt-4">


                <form action="search-flights.php"
                    method="GET">


                    <div class="row g-3">


                        <div class="col-md-3">


                            <label class="text-dark">

                                From

                            </label>


                            <select name="from"
                                class="form-control">


                                <option>

                                    Select Airport

                                </option>


                                <?php foreach ($airports as $airport) { ?>


                                    <option value="<?= $airport['id'] ?>">


                                        <?= $airport['city'] ?>

                                        (<?= $airport['code'] ?>)


                                    </option>


                                <?php } ?>


                            </select>


                        </div>




                        <div class="col-md-3">


                            <label class="text-dark">

                                To

                            </label>


                            <select name="to"
                                class="form-control">


                                <option>

                                    Select Airport

                                </option>


                                <?php foreach ($airports as $airport) { ?>


                                    <option value="<?= $airport['id'] ?>">


                                        <?= $airport['city'] ?>

                                        (<?= $airport['code'] ?>)


                                    </option>


                                <?php } ?>


                            </select>


                        </div>




                        <div class="col-md-2">


                            <label class="text-dark">

                                Date

                            </label>


                            <input type="date"
                                name="date"
                                class="form-control">


                        </div>




                        <div class="col-md-2">


                            <label class="text-dark">

                                Class

                            </label>


                            <select name="class"
                                class="form-control">


                                <option>
                                    Economy
                                </option>


                                <option>
                                    Business
                                </option>


                                <option>
                                    First Class
                                </option>


                            </select>


                        </div>




                        <div class="col-md-2 d-flex align-items-end">


                            <button class="btn btn-primary w-100">


                                <i class="fa fa-search"></i>

                                Search


                            </button>


                        </div>


                    </div>


                </form>


            </div>



        </div>



    </section>






    <!-- DESTINATIONS -->

    <section class="container py-5">


        <h2 class="section-title">

            Popular Destinations

        </h2>



        <div class="row">


            <?php foreach ($destinations as $destination) { ?>


                <div class="col-md-4 mb-4">


                    <div class="card shadow destination-card">


                        <img src="admin/uploads/destinations/<?= $destination['image'] ?>"
                            class="card-img-top">



                        <div class="card-body">


                            <h4>

                                <?= htmlspecialchars($destination['name']); ?>

                            </h4>



                            <p>

                                <?= htmlspecialchars($destination['description']); ?>

                            </p>



                            <h5>

                                From Rs.
                                <?= number_format($destination['price']); ?>

                            </h5>



                            <span class="badge bg-primary">

                                <i class="fa fa-ticket"></i>

                                <?= $destination['total_bookings'] ?? 0; ?> Bookings

                            </span>



                        </div>


                    </div>


                </div>



            <?php } ?>


        </div>


    </section>




    <!-- AIRLINES -->

    <section class="container py-5">

        <h2 class="section-title">
            Featured Airlines
        </h2>

        <div class="row">

            <?php foreach ($airlines as $airline) { ?>

                <div class="col-lg-3 col-md-4 col-sm-6 mb-4">

                    <div class="card shadow airline-card h-100">

                        <?php if (!empty($airline['logo'])) { ?>

                            <img src="admin/uploads/airlines/<?= htmlspecialchars($airline['logo']); ?>"
                                class="card-img-top airline-logo"
                                alt="<?= htmlspecialchars($airline['name']); ?>">

                        <?php } else { ?>

                            <div class="airline-placeholder">
                                <i class="fa fa-plane fa-3x text-primary"></i>
                            </div>

                        <?php } ?>

                        <div class="card-body text-center">

                            <h5 class="card-title">
                                <?= htmlspecialchars($airline['name']); ?>
                            </h5>

                            <?php if (!empty($airline['country'])) { ?>

                                <p class="text-muted mb-2">
                                    <?= htmlspecialchars($airline['country']); ?>
                                </p>

                            <?php } ?>

                            <a href="flights.php?airline[]=<?= $airline['id']; ?>&search=1"
                                class="btn btn-primary btn-sm">

                                View Flights

                            </a>

                        </div>

                    </div>

                </div>

            <?php } ?>

        </div>

    </section>


    <!-- OFFERS -->

    <section class="container py-5">

        <h2 class="section-title">
            Special Offers
        </h2>

        <div class="row">

            <?php if (count($offers) > 0) { ?>

                <?php foreach ($offers as $offer) { ?>

                    <div class="col-lg-3 col-md-6 mb-4">

                        <div class="card shadow offer-card h-100">

                            <?php if (!empty($offer['image'])) { ?>

                                <img src="../uploads/offers/<?= htmlspecialchars($offer['image']); ?>"
                                    class="card-img-top offer-image"
                                    alt="<?= htmlspecialchars($offer['title']); ?>">

                            <?php } else { ?>

                                <div class="offer-placeholder">
                                    <i class="fa fa-tags fa-4x text-primary"></i>
                                </div>

                            <?php } ?>

                            <div class="card-body text-center">

                                <h5 class="card-title">
                                    <?= htmlspecialchars($offer['title']); ?>
                                </h5>

                                <p class="card-text text-muted">
                                    <?= htmlspecialchars($offer['description']); ?>
                                </p>

                                <span class="badge bg-danger fs-6 mb-3">
                                    <?= htmlspecialchars($offer['discount']); ?> OFF
                                </span>

                                <?php if (!empty($offer['end_date'])) { ?>

                                    <p class="small text-muted mb-3">
                                        <i class="fa fa-calendar"></i>
                                        Valid until
                                        <?= date('d M Y', strtotime($offer['end_date'])); ?>
                                    </p>

                                <?php } ?>

                                <a href="flights.php?search=1"
                                    class="btn btn-primary rounded-pill px-4">

                                    <i class="fa fa-ticket-alt"></i>
                                    Book Now

                                </a>

                            </div>

                        </div>

                    </div>

                <?php } ?>

            <?php } else { ?>

                <div class="col-12">

                    <div class="alert alert-info text-center">

                        <i class="fa fa-info-circle"></i>

                        No special offers available at the moment.

                    </div>

                </div>

            <?php } ?>

        </div>

    </section>







    <!-- WHY CHOOSE -->


    <section class="bg-light py-5">


        <div class="container">


            <h2 class="section-title">

                Why Choose Us?

            </h2>


            <div class="row text-center">


                <div class="col-md-4">

                    <i class="fa fa-ticket fa-3x text-primary"></i>

                    <h4>
                        Easy Booking
                    </h4>


                </div>



                <div class="col-md-4">

                    <i class="fa fa-lock fa-3x text-primary"></i>

                    <h4>
                        Secure Payment
                    </h4>


                </div>



                <div class="col-md-4">

                    <i class="fa fa-headset fa-3x text-primary"></i>

                    <h4>
                        24/7 Support
                    </h4>


                </div>


            </div>


        </div>


    </section>







    <!-- CUSTOMER REVIEWS

<section class="bg-light py-5">

    <div class="container">

        <h2 class="section-title text-center mb-5">

            Customer Reviews

        </h2>


        <div class="row g-4">


            <?php if (count($reviews) > 0) { ?>


                <?php foreach ($reviews as $review) { ?>


                    <div class="col-md-4">


                        <div class="card shadow h-100 p-4">


                            <div class="text-center">


                                <i class="fa fa-user-circle fa-4x text-primary mb-3"></i>


                                <h5>

                                    <?= htmlspecialchars($review['name']); ?>

                                </h5>


                            </div> -->




    <!-- Rating


                            <div class="text-center mb-3">


                                <?php

                                $rating = $review['rating'];

                                for ($i = 1; $i <= 5; $i++) {

                                    if ($i <= $rating) {

                                        echo '<i class="fa fa-star text-warning"></i>';
                                    } else {

                                        echo '<i class="fa fa-star text-secondary"></i>';
                                    }
                                }

                                ?>


                            </div> -->





    <!-- Comment


                            <p class="text-center">


                                "<?= htmlspecialchars($review['comment']); ?>"


                            </p>




                            <small class="text-muted text-center">


                                Verified Customer


                            </small>



                        </div>


                    </div> -->



<?php } ?>



<?php } else { ?>



    <!-- <div class="text-center">


                    <p>

                        No customer reviews available yet.

                    </p>


                </div>



            <?php } ?>



        </div>


    </div>


</section>-->







    <!-- NEWSLETTER


    <section class="container py-5 text-center">


        <h2>

            Subscribe For Latest Offers

        </h2>


        <form action="newsletter.php"
            method="POST"
            class="row justify-content-center">


            <div class="col-md-5">

                <input type="email"
                    name="email"
                    class="form-control"
                    placeholder="Enter email">


            </div>


            <div class="col-md-2">

                <button class="btn btn-primary">

                    Subscribe

                </button>

            </div>


        </form>


    </section>-->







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




    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>


    <script>
        const heroSlider = document.querySelector('#slider');


        const carousel = new bootstrap.Carousel(heroSlider, {

            interval: 4000,

            ride: 'carousel',

            wrap: true,

            pause: false

        });
    </script>

</body>

</html>
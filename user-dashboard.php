<?php

session_start();

include "config/database.php";


// Check login

if (!isset($_SESSION['user_id'])) {

    header("Location:login.php");
    exit;
}


$user_id = $_SESSION['user_id'];



// Get user details

$user_query = $conn->prepare(

    "SELECT * FROM users WHERE id=?"

);

$user_query->execute([$user_id]);

$user = $user_query->fetch(PDO::FETCH_ASSOC);




// Total bookings

$booking_count = $conn->prepare(

    "SELECT COUNT(*) FROM bookings 
WHERE user_id=?"

);

$booking_count->execute([$user_id]);

$total_bookings = $booking_count->fetchColumn();




// Upcoming flights

$upcoming = $conn->prepare(

    "SELECT COUNT(*) 

FROM bookings b

JOIN flights f

ON b.flight_id=f.id

WHERE b.user_id=?

AND f.departure_time >= CURDATE()"

);

$upcoming->execute([$user_id]);

$upcoming_count = $upcoming->fetchColumn();




// Completed flights

$completed = $conn->prepare(

    "SELECT COUNT(*)

FROM bookings b

JOIN flights f

ON b.flight_id=f.id

WHERE b.user_id=?

AND f.departure_time < CURDATE()"

);

$completed->execute([$user_id]);

$completed_count = $completed->fetchColumn();





// Messages

$message_count = $conn->prepare(

    "SELECT COUNT(*)

FROM contact_messages

WHERE user_id=?"

);

$message_count->execute([$user_id]);

$message_total = $message_count->fetchColumn();





// Recent bookings


$bookings = $conn->prepare(

    "SELECT 

b.*,

f.flight_number,

f.departure_time,

a1.city AS from_city,

a2.city AS to_city


FROM bookings b


JOIN flights f

ON b.flight_id=f.id


JOIN airports a1
ON f.departure_airport_id = a1.id


JOIN airports a2
ON f.arrival_airport_id = a2.id


WHERE b.user_id=?

ORDER BY b.id DESC

LIMIT 5"

);


$bookings->execute([$user_id]);

$recent_bookings = $bookings->fetchAll(PDO::FETCH_ASSOC);






// Notifications


$notifications = $conn->prepare(

    "SELECT *

FROM notifications

ORDER BY id DESC

LIMIT 5"

);


$notifications->execute();


$notification_data = $notifications->fetchAll(PDO::FETCH_ASSOC);






// Messages


$messages = $conn->prepare(

    "SELECT *

FROM contact_messages

WHERE user_id=?

ORDER BY id DESC

LIMIT 5"

);


$messages->execute([$user_id]);


$user_messages = $messages->fetchAll(PDO::FETCH_ASSOC);



?>



<!DOCTYPE html>

<html lang="en">


<head>


    <meta charset="UTF-8">


    <meta name="viewport" content="width=device-width, initial-scale=1.0">


    <title>
        Sky Lanka User Dashboard
    </title>




    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet">



    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">





    <style>
        body {

            font-family: 'Segoe UI', sans-serif;

            background: #f5f7fb;

        }



        .navbar {

            box-shadow: 0 3px 10px rgba(0, 0, 0, .2);

        }



        .profile-card {


            background: white;

            border-radius: 15px;

            padding: 25px;

        }



        .profile-image {


            width: 90px;

            height: 90px;

            border-radius: 50%;

            object-fit: cover;

        }





        .dashboard-card {


            border-radius: 15px;

            padding: 25px;

            color: white;

        }



        .card-blue {

            background: #0d6efd;

        }



        .card-green {

            background: #198754;

        }



        .card-warning {

            background: #ffc107;

        }



        .card-danger {

            background: #dc3545;

        }



        .section-box {


            background: white;

            border-radius: 15px;

            padding: 25px;

            margin-top: 25px;

            box-shadow: 0 5px 15px rgba(0, 0, 0, .08);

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


<br>




    <div class="container py-5">





        <h2 class="mb-4">

            Welcome Back,

            <?= $user['name']; ?>

            👋

        </h2>








        <!-- PROFILE -->


        <div class="profile-card">


            <div class="row align-items-center">


                <div class="col-md-2">


                    <img src="assets/images/user.png"

                        class="profile-image">


                </div>


                <div class="col-md-7">


                    <h4>

                        <?= $user['name']; ?>

                    </h4>


                    <p>

                        <?= $user['email']; ?>

                    </p>


                    <p>

                        <?= $user['phone']; ?>

                    </p>


                </div>


                <div class="col-md-3">


                    <a href="profile.php"

                        class="btn btn-primary">

                        Edit Profile

                    </a>


                </div>


            </div>


        </div>









        <!-- SUMMARY CARDS -->


        <div class="row mt-4">


            <div class="col-md-3">


                <div class="dashboard-card card-blue">


                    <h2>

                        <?= $total_bookings ?>

                    </h2>


                    <p>

                        Total Bookings

                    </p>


                </div>


            </div>





            <div class="col-md-3">


                <div class="dashboard-card card-green">


                    <h2>

                        <?= $upcoming_count ?>

                    </h2>


                    <p>

                        Upcoming Flights

                    </p>


                </div>


            </div>






            <div class="col-md-3">


                <div class="dashboard-card card-warning">


                    <h2>

                        <?= $completed_count ?>

                    </h2>


                    <p>

                        Completed Trips

                    </p>


                </div>


            </div>





            <div class="col-md-3">


                <div class="dashboard-card card-danger">


                    <h2>

                        <?= $message_total ?>

                    </h2>


                    <p>

                        Messages

                    </p>


                </div>


            </div>


        </div>








        <!-- SEARCH FLIGHT -->


        <div class="section-box">


            <h3>

                <i class="fa fa-search"></i>

                Search Flights

            </h3>



            <form action="search-flights.php"
                method="GET">


                <div class="row g-3">


                    <div class="col-md-3">

                        <input type="text"

                            name="from"

                            class="form-control"

                            placeholder="From">

                    </div>


                    <div class="col-md-3">

                        <input type="text"

                            name="to"

                            class="form-control"

                            placeholder="To">

                    </div>


                    <div class="col-md-3">

                        <input type="date"

                            name="date"

                            class="form-control">

                    </div>


                    <div class="col-md-3">


                        <button class="btn btn-primary w-100">

                            Search

                        </button>


                    </div>


                </div>


            </form>


        </div>








        <!-- BOOKINGS -->


        <div class="section-box">


            <h3>

                Recent Bookings

            </h3>



            <table class="table table-striped">


                <tr>

                    <th>Flight</th>

                    <th>Route</th>

                    <th>Date</th>

                    <th>Status</th>

                </tr>



                <?php foreach ($recent_bookings as $booking) { ?>


                    <tr>


                        <td>

                            <?= $booking['flight_number']; ?>

                        </td>


                        <td>

                            <?= $booking['from_city']; ?>

                            -

                            <?= $booking['to_city']; ?>

                        </td>


                        <td>

                            <?= $booking['departure_time']; ?>

                        </td>


                        <td>

                            <?= $booking['status']; ?>

                        </td>


                    </tr>


                <?php } ?>



            </table>


        </div>








        <!-- NOTIFICATIONS 


        <div class="section-box">


            <h3>

                Notifications

            </h3>


            <?php foreach ($notification_data as $n) { ?>


                <div class="alert alert-info">


                    <?= $n['message']; ?>


                </div>


            <?php } ?>


        </div>-->







        <!-- MESSAGES -->


        <div class="section-box">


            <h3>

                Support Messages

            </h3>



            <?php foreach ($user_messages as $msg) { ?>


                <div class="card mb-2 p-3">


                    <b>

                        <?= $msg['subject']; ?>

                    </b>


                    <p>

                        <?= $msg['message']; ?>

                    </p>


                    <p>

                        Reply:

                        <?= $msg['reply'] ?? "Pending"; ?>

                    </p>


                </div>


            <?php } ?>



        </div>





    </div>








    <footer class="text-center py-3">


        © 2026 Sky Lanka Air Ticket Booking


    </footer>






    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>


</body>

</html>
<?php

session_start();

include "config/database.php";


// ===============================
// LOGIN CHECK
// ===============================

if (!isset($_SESSION['user_id'])) {

    header("Location: login.php");
    exit();
}



// ===============================
// CHECK BOOKING ID
// ===============================

if (!isset($_GET['booking_id'])) {

    header("Location:index.php");
    exit();
}


$booking_id = $_GET['booking_id'];

$user_id = $_SESSION['user_id'];




// ===============================
// GET TICKET DETAILS
// ===============================


$query = $conn->prepare("

SELECT

tickets.ticket_number,
tickets.qr_code,
tickets.created_at,


bookings.booking_reference,
bookings.booking_date,
bookings.status,
bookings.total_amount,


flights.flight_number,
flights.departure_time,
flights.arrival_time,
flights.duration,
flights.class,


airlines.name AS airline_name,
airlines.logo,


a1.city AS departure_city,
a1.code AS departure_code,


a2.city AS arrival_city,
a2.code AS arrival_code


FROM tickets


JOIN bookings

ON tickets.booking_id=bookings.id


JOIN flights

ON bookings.flight_id=flights.id


JOIN airlines

ON flights.airline_id=airlines.id


JOIN airports a1

ON flights.departure_airport_id=a1.id


JOIN airports a2

ON flights.arrival_airport_id=a2.id



WHERE tickets.booking_id=?

AND bookings.user_id=?

");


$query->execute([

    $booking_id,

    $user_id

]);


$ticket = $query->fetch(PDO::FETCH_ASSOC);



if (!$ticket) {

    die("Ticket not found");
}





// ===============================
// PASSENGERS
// ===============================


$passenger_query = $conn->prepare("

SELECT *

FROM passengers

WHERE booking_id=?

");


$passenger_query->execute([

    $booking_id

]);


$passengers = $passenger_query->fetchAll(PDO::FETCH_ASSOC);







// ===============================
// SEATS
// ===============================


$seat_query = $conn->prepare("

SELECT seats.seat_number

FROM booking_seats


JOIN seats

ON booking_seats.seat_id=seats.id


WHERE booking_seats.booking_id=?


");


$seat_query->execute([

    $booking_id

]);


$seats = $seat_query->fetchAll(PDO::FETCH_ASSOC);








// ===============================
// PAYMENT DETAILS
// ===============================


$payment_query = $conn->prepare("

SELECT *

FROM payments

WHERE booking_id=?

");


$payment_query->execute([

    $booking_id

]);


$payment = $payment_query->fetch(PDO::FETCH_ASSOC);



?>



<!DOCTYPE html>

<html>

<head>


    <title>Flight Ticket</title>


    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">


    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">



    <style>
        .ticket {

            max-width: 900px;

            margin: auto;

            border-radius: 20px;

        }



        .ticket-header {

            background: #0d6efd;

            color: white;

            padding: 25px;

            border-radius: 20px 20px 0 0;

        }



        .qr {

            width: 120px;

        }



        @media print {


            .no-print {

                display: none;

            }


        }
    </style>



</head>



<body class="bg-light">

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
    <br><br>





    <div class="container py-5">



        <div class="ticket card shadow">





            <!-- HEADER -->

            <div class="ticket-header">



                <div class="row align-items-center">


                    <div class="col-md-8">


                        <h2>

                            ✈ Flight Ticket

                        </h2>



                        <h5>

                            <?= htmlspecialchars($ticket['airline_name']); ?>

                        </h5>


                    </div>




                    <div class="col-md-4 text-center">


                        <?php if (!empty($ticket['logo'])) { ?>

                            <img src="assets/images/<?= $ticket['logo']; ?>"

                                width="100">


                        <?php } ?>


                    </div>


                </div>


            </div>









            <div class="card-body p-4">






                <div class="row mb-4">



                    <div class="col-md-6">


                        <h5>

                            Ticket Number

                        </h5>


                        <p>

                            <?= $ticket['ticket_number']; ?>

                        </p>



                    </div>



                    <div class="col-md-6">


                        <h5>

                            Booking Reference

                        </h5>


                        <p>

                            <?= $ticket['booking_reference']; ?>

                        </p>



                    </div>



                </div>








                <hr>







                <!-- FLIGHT -->


                <h4>

                    <i class="fa fa-plane"></i>

                    Flight Details

                </h4>


                <div class="row mt-3">



                    <div class="col-md-6">


                        <h5>

                            <?= $ticket['departure_city']; ?>

                            (<?= $ticket['departure_code']; ?>)

                        </h5>


                        <p>

                            Departure

                            <br>

                            <?= $ticket['departure_time']; ?>

                        </p>


                    </div>





                    <div class="col-md-6">


                        <h5>

                            <?= $ticket['arrival_city']; ?>

                            (<?= $ticket['arrival_code']; ?>)

                        </h5>


                        <p>

                            Arrival

                            <br>

                            <?= $ticket['arrival_time']; ?>

                        </p>


                    </div>



                </div>






                <hr>





                <p>

                    <b>Flight Number:</b>

                    <?= $ticket['flight_number']; ?>

                </p>



                <p>

                    <b>Duration:</b>

                    <?= $ticket['duration']; ?>

                </p>




                <p>

                    <b>Class:</b>

                    <?= $ticket['class']; ?>

                </p>







                <hr>







                <!-- PASSENGERS -->


                <h4>

                    <i class="fa fa-users"></i>

                    Passengers

                </h4>



                <?php foreach ($passengers as $p) { ?>



                    <div class="border rounded p-3 mb-2">


                        <b>

                            <?= $p['full_name']; ?>

                        </b>


                        <br>


                        Passport:

                        <?= $p['passport_number']; ?>


                        <br>


                        Gender:

                        <?= $p['gender']; ?>



                    </div>



                <?php } ?>







                <hr>







                <!-- SEATS -->


                <h4>

                    <i class="fa fa-chair"></i>

                    Seats

                </h4>



                <?php foreach ($seats as $seat) { ?>


                    <span class="badge bg-primary p-2">

                        <?= $seat['seat_number']; ?>

                    </span>



                <?php } ?>







                <hr>







                <!-- PAYMENT -->


                <h4>

                    <i class="fa fa-credit-card"></i>

                    Payment

                </h4>



                <p>

                    Amount:

                    Rs.

                    <?= number_format($ticket['total_amount']); ?>

                </p>



                <p>

                    Method:

                    <?= $payment['payment_method']; ?>

                </p>



                <p>

                    Transaction:

                    <?= $payment['transaction_id']; ?>

                </p>



                <p>

                    Status:

                    <span class="badge bg-success">

                        <?= $payment['payment_status']; ?>

                    </span>

                </p>








                <hr>






                <!-- QR -->

                <div class="text-center">


                    <h5>

                        Scan Ticket

                    </h5>



                    <?php if (!empty($ticket['qr_code'])) { ?>


                        <img class="qr"

                            src="assets/qrcode/<?= $ticket['qr_code']; ?>">


                    <?php } else { ?>


                        <p>

                            QR Not Generated

                        </p>


                    <?php } ?>


                </div>







            </div>





        </div>







        <div class="text-center mt-4 no-print">


            <button onclick="window.print()"

                class="btn btn-primary">


                <i class="fa fa-print"></i>

                Print Ticket


            </button>





            <a href="download_ticket.php?booking_id=<?= $booking_id; ?>"

                class="btn btn-success">


                <i class="fa fa-download"></i>

                Download PDF


            </a>



        </div>





    </div>






</body>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>

</html>
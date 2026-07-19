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
// CHECK REQUIRED DATA
// ===============================

if (
    !isset($_SESSION['booking_flight_id']) ||
    !isset($_SESSION['selected_seats']) ||
    !isset($_SESSION['passengers'])
) {

    header("Location:index.php");
    exit();
}



$flight_id = $_SESSION['booking_flight_id'];

$selected_seats = $_SESSION['selected_seats'];

$passengers = $_SESSION['passengers'];

$user_id = $_SESSION['user_id'];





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

ON flights.departure_airport_id=a1.id


JOIN airports a2

ON flights.arrival_airport_id=a2.id



WHERE flights.id=?

");


$flight_query->execute([$flight_id]);


$flight = $flight_query->fetch(PDO::FETCH_ASSOC);



if (!$flight) {

    die("Flight not found");
}




// ===============================
// GET SELECTED SEATS
// ===============================


$seat_placeholders =
    implode(',', array_fill(0, count($selected_seats), '?'));



$seat_query = $conn->prepare("

SELECT *

FROM seats

WHERE id IN ($seat_placeholders)

");



$seat_query->execute($selected_seats);


$seats = $seat_query->fetchAll(PDO::FETCH_ASSOC);





// ===============================
// PRICE CALCULATION
// ===============================


$total_amount =
    $flight['price'] * count($passengers);





$error = "";

$success = "";



// ===============================
// PAYMENT PROCESS
// ===============================


if (isset($_POST['pay'])) {


    $method = $_POST['payment_method'];


    $card = $_POST['card_number'] ?? '';





    // DEMO VALIDATION


    if ($method == "Card" && empty($card)) {


        $error = "Please enter card details";
    } else {


        try {


            $conn->beginTransaction();





            // ===============================
            // CREATE BOOKING
            // ===============================


            $reference =
                "BK" . date("YmdHis");



            $booking_query = $conn->prepare("

INSERT INTO bookings

(

user_id,

flight_id,

booking_reference,

booking_date,

total_amount,

status

)


VALUES

(?,?,?,?,?,?)

");


            $booking_query->execute([


                $user_id,

                $flight_id,

                $reference,

                date("Y-m-d"),

                $total_amount,

                "Confirmed"


            ]);



            $booking_id = $conn->lastInsertId();







            // ===============================
            // SAVE SEATS
            // ===============================


            $seat_insert = $conn->prepare("

INSERT INTO booking_seats

(

booking_id,

seat_id

)

VALUES(?,?)

");



            foreach ($selected_seats as $seat) {


                $seat_insert->execute([

                    $booking_id,

                    $seat

                ]);
            }








            // ===============================
            // PAYMENT RECORD
            // ===============================


            $transaction =

                "TXN" . rand(100000, 999999);



            $payment_query = $conn->prepare("

INSERT INTO payments

(

booking_id,

amount,

payment_method,

transaction_id,

payment_status

)


VALUES(?,?,?,?,?)

");



            $payment_query->execute([


                $booking_id,

                $total_amount,

                $method,

                $transaction,

                "Completed"


            ]);








            // ===============================
            // CREATE TICKET
            // ===============================


            $ticket_number =

                "TKT" . date("Y") . rand(10000, 99999);



            $ticket_query = $conn->prepare("

INSERT INTO tickets

(

booking_id,

ticket_number,

qr_code

)


VALUES(?,?,?)

");


            $ticket_query->execute([


                $booking_id,

                $ticket_number,

                "qr_" . $ticket_number . ".png"


            ]);






            $conn->commit();




            header(

                "Location:ticket.php?booking_id=" . $booking_id

            );


            exit();
        } catch (Exception $e) {


            $conn->rollBack();


            $error = "Payment failed";
        }
    }
}



?>



<!DOCTYPE html>

<html>

<head>


    <title>Payment</title>


    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">


    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">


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
    <br>



    <div class="container py-5">


        <h2 class="text-center mb-4">

            <i class="fa fa-credit-card"></i>

            Payment Checkout

        </h2>





        <?php if ($error) { ?>

            <div class="alert alert-danger">

                <?= $error ?>

            </div>

        <?php } ?>





        <form method="POST">



            <div class="row">





                <!-- SUMMARY -->


                <div class="col-md-7">



                    <div class="card shadow p-4 mb-4">


                        <h4>

                            Flight Details

                        </h4>



                        <hr>


                        <h5>

                            <?= $flight['airline_name']; ?>

                        </h5>


                        <p>

                            Flight:
                            <?= $flight['flight_number']; ?>

                        </p>


                        <p>

                            <?= $flight['departure_city']; ?>

                            (<?= $flight['departure_code']; ?>)

                            ➜

                            <?= $flight['arrival_city']; ?>

                            (<?= $flight['arrival_code']; ?>)

                        </p>



                        <p>

                            Departure:

                            <?= $flight['departure_time']; ?>

                        </p>



                        <p>

                            Class:

                            <?= $flight['class']; ?>

                        </p>



                    </div>






                    <div class="card shadow p-4 mb-4">


                        <h4>

                            Passengers

                        </h4>


                        <?php foreach ($passengers as $p) { ?>


                            <p>

                                <i class="fa fa-user"></i>

                                <?= $p['name']; ?>

                            </p>


                        <?php } ?>


                    </div>







                    <div class="card shadow p-4">


                        <h4>

                            Selected Seats

                        </h4>


                        <?php foreach ($seats as $seat) { ?>


                            <span class="badge bg-primary p-2">

                                <?= $seat['seat_number']; ?>

                            </span>


                        <?php } ?>


                    </div>




                </div>







                <!-- PAYMENT -->
                <div class="col-md-5">

                    <div class="card shadow-lg border-0 rounded-4 p-4">

                        <h4 class="fw-bold">
                            <i class="fa fa-credit-card text-primary"></i>
                            Payment
                        </h4>

                        <hr>

                        <h6 class="text-muted">
                            Total Amount
                        </h6>

                        <h2 class="fw-bold text-success">
                            Rs. <?= number_format($total_amount); ?>
                        </h2>

                        <div class="text-center my-3">

                            <i class="fab fa-cc-visa fa-2x"></i>
                                

                            <i class="fab fa-cc-mastercard fa-2x"></i>

                            <i class="fab fa-cc-amex fa-2x"></i>

                            <i class="fab fa-cc-paypal fa-2x"></i>

                            <!-- <i class="fab fa-cc-apple-pay fa-2x"></i>

                            <i class="fab fa-cc-google-pay fa-2x"></i> -->

                        </div>

                        <label class="fw-bold">
                            Payment Method
                        </label>

                        <select
                            name="payment_method"
                            class="form-control mb-3"
                            required>

                            <option value="">Select Payment Method</option>

                            <option value="Visa">Visa</option>

                            <option value="Mastercard">Mastercard</option>

                            <option value="American Express">American Express</option>

                            <option value="PayPal">PayPal</option>

                            <!-- <option value="Apple Pay">Apple Pay</option>

                            <option value="Google Pay">Google Pay</option> -->

                        </select>

                        <label class="fw-bold">
                            Card Holder Name
                        </label>

                        <input
                            type="text"
                            name="card_holder"
                            class="form-control mb-3"
                            placeholder="John Smith">

                        <label class="fw-bold">
                            Card Number
                        </label>

                        <input
                            type="text"
                            name="card_number"
                            class="form-control mb-3"
                            placeholder="1234 5678 9012 3456">

                        <div class="row">

                            <div class="col-6">

                                <label class="fw-bold">
                                    Expiry Date
                                </label>

                                <input
                                    type="text"
                                    name="expiry_date"
                                    class="form-control"
                                    placeholder="MM/YY">

                            </div>

                            <div class="col-6">

                                <label class="fw-bold">
                                    CVV
                                </label>

                                <input
                                    type="password"
                                    name="cvv"
                                    class="form-control"
                                    placeholder="123">

                            </div>

                        </div>

                        <button
                            name="pay"
                            class="btn btn-primary btn-lg w-100 mt-4">

                            <i class="fa fa-lock"></i>

                            Secure Payment

                        </button>

                    </div>

                </div>



            </div>



        </form>


    </div>



</body>

</html>
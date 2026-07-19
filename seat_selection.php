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
// CHECK FLIGHT ID
// ===============================

if (!isset($_GET['flight_id'])) {

    header("Location:index.php");
    exit();
}


$flight_id = $_GET['flight_id'];




// ===============================
// PASSENGER COUNT
// ===============================

$passenger_count = 1;


if (isset($_SESSION['passengers']) && !empty($_SESSION['passengers'])) {

    $passenger_count = count($_SESSION['passengers']);
}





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


WHERE flights.id=?


");


$flight_query->execute([$flight_id]);


$flight = $flight_query->fetch(PDO::FETCH_ASSOC);



if (!$flight) {

    die("Flight not found");
}





// ===============================
// GET SEATS
// ===============================


$seat_query = $conn->prepare("

SELECT *

FROM seats

WHERE aircraft_id=?

ORDER BY 

CAST(
SUBSTRING_INDEX(seat_number,'A',1)
AS UNSIGNED
),
seat_number ASC


");



$seat_query->execute([

    $flight['aircraft_id']

]);



$seats = $seat_query->fetchAll(PDO::FETCH_ASSOC);





// ===============================
// CHECK SEAT EXIST
// ===============================


if (empty($seats)) {


    die("No seats available for this aircraft. Please add seats in database.");
}







// ===============================
// GET BOOKED SEATS
// ===============================


$booked_query = $conn->prepare("

SELECT 

booking_seats.seat_id


FROM booking_seats


INNER JOIN bookings

ON booking_seats.booking_id = bookings.id


WHERE bookings.flight_id=?


AND bookings.status != 'Cancelled'


");



$booked_query->execute([

    $flight_id

]);



$booked_seats = $booked_query->fetchAll(PDO::FETCH_COLUMN);








$error = "";





// ===============================
// SAVE SELECTED SEATS
// ===============================


if (isset($_POST['continue'])) {


    if (!isset($_POST['seats'])) {


        $error = "Please select seats";
    } elseif (count($_POST['seats']) != $passenger_count) {


        $error = "Please select " . $passenger_count . " seats";
    } else {


        $_SESSION['selected_seats'] = $_POST['seats'];


        $_SESSION['booking_flight_id'] = $flight_id;



        header(

            "Location:payment.php?flight_id=" . $flight_id

        );


        exit();
    }
}




?>

<!DOCTYPE html>

<html>

<head>

    <title>
        Seat Selection
    </title>


    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css"
        rel="stylesheet">


    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">



    <style>
        .seat-box {
            display: inline-block;
            margin: 8px;
            cursor: pointer;
        }


        .seat {
            display: flex;
            width: 45px;
            height: 45px;
            align-items: center;
            justify-content: center;
            border-radius: 8px;
            font-size: 14px;
            color: white;
        }


        .available {

            background: #198754;

        }


        .booked {

            background: #dc3545;
            cursor: not-allowed;

        }



        .seat-input:checked+.seat {

            background: #0d6efd;

        }



        .available {

            background: #28a745;

            color: white;

        }



        .booked {

            background: #dc3545;

            color: white;

            cursor: not-allowed;

        }



        .selected {

            background: #0d6efd;

            color: white;

        }



        .airplane {

            background: #f8f9fa;

            padding: 30px;

            border-radius: 30px;

        }



        .aisle {

            margin-right: 40px;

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



        <h2>

            <i class="fa fa-chair"></i>

            Select Seats

        </h2>





        <!-- FLIGHT SUMMARY -->


        <div class="card shadow p-4 mb-4">


            <div class="row text-center">


                <div class="col-md-4">


                    <h5>

                        <?= $flight['airline_name']; ?>

                    </h5>


                    <p>

                        <?= $flight['flight_number']; ?>

                    </p>


                </div>



                <div class="col-md-4">


                    <h4>

                        <?= $flight['departure_code']; ?>

                        <i class="fa fa-arrow-right"></i>

                        <?= $flight['arrival_code']; ?>

                    </h4>


                </div>




                <div class="col-md-4">


                    <h4 class="text-primary">

                        Rs.
                        <?= number_format($flight['price']); ?>

                    </h4>


                </div>


            </div>


        </div>





        <?php if ($error) { ?>


            <div class="alert alert-danger">

                <?= $error; ?>

            </div>


        <?php } ?>






        <form method="POST">



            <div class="row">



                <div class="airplane text-center">


                    <?php foreach ($seats as $seat) { ?>


                        <?php

                        $isBooked = in_array(
                            $seat['id'],
                            $booked_seats
                        );

                        ?>


                        <label class="seat-box">


                            <input type="checkbox"

                                name="seats[]"

                                value="<?= $seat['id']; ?>"

                                class="seat-input"

                                <?= $isBooked ? "disabled" : ""; ?>>


                            <span class="seat 
<?= $isBooked ? 'booked' : 'available'; ?>">

                                <?= htmlspecialchars($seat['seat_number']); ?>

                            </span>


                        </label>



                    <?php } ?>


                </div>







                <!-- SUMMARY -->


                <div class="col-md-4">



                    <div class="card shadow p-4">


                        <h4>

                            Summary

                        </h4>



                        <hr>



                        <p>

                            Flight:

                            <?= $flight['flight_number']; ?>

                        </p>


                        <p>

                            Passengers:

                            <?= $passenger_count; ?>

                        </p>



                        <p>

                            Selected Seats:

                            <span id="selectedText">

                                None

                            </span>

                        </p>



                        <p>

                            Amount:

                        </p>


                        <h4 class="text-primary">

                            Rs.
                            <?= number_format($flight['price'] * $passenger_count); ?>

                        </h4>





                        <button class="btn btn-primary w-100 mt-3"
                            name="continue">


                            Continue Payment

                            <i class="fa fa-arrow-right"></i>


                        </button>



                    </div>


                </div>



            </div>



        </form>



    </div>






    <script>
        let seats = document.querySelectorAll(".seat-input");


        let selectedText = document.getElementById("selectedText");



        seats.forEach(function(seat) {


            seat.nextElementSibling.onclick = function() {


                if (!seat.disabled) {


                    seat.nextElementSibling.classList.toggle("selected");


                    updateSeats();


                }


            }


        });




        function updateSeats() {


            let selected = [];


            seats.forEach(function(seat) {


                if (seat.checked) {

                    selected.push(
                        seat.nextElementSibling.innerText
                    );

                }


            });


            selectedText.innerHTML =
                selected.length ? selected.join(", ") : "None";


        }
    </script>




</body>

</html>
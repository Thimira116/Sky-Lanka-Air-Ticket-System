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


WHERE flights.id=?


");


$flight_query->execute([$flight_id]);


$flight = $flight_query->fetch(PDO::FETCH_ASSOC);



if (!$flight) {

    echo "Flight not found";
    exit();
}



// ===============================
// SAVE PASSENGERS SESSION
// ===============================


$error = "";


if (isset($_POST['continue'])) {


    $passengers = $_POST['passenger'];



    foreach ($passengers as $p) {


        if (
            empty($p['name']) ||
            empty($p['passport']) ||
            empty($p['dob']) ||
            empty($p['gender'])
        ) {

            $error = "Please fill all passenger details";

            break;
        }
    }



    if (empty($error)) {


        $_SESSION['booking_flight_id'] = $flight_id;


        $_SESSION['passengers'] = $passengers;



        header(
            "Location: seat_selection.php?flight_id=" . $flight_id
        );

        exit();
    }
}


?>



<!DOCTYPE html>
<html>

<head>

    <title>
        Passenger Details
    </title>


    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css"
        rel="stylesheet">


    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">


    <style>
        .flight-summary {

            border-radius: 15px;

        }


        .passenger-card {

            border-radius: 15px;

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

            <i class="fa fa-user"></i>

            Passenger Details

        </h2>





        <!-- FLIGHT SUMMARY -->


        <div class="card shadow p-4 mb-4 flight-summary">


            <div class="row align-items-center">


                <div class="col-md-3 text-center">


                    <?php if (!empty($flight['logo'])) { ?>


                        <img src="assets/images/<?= $flight['logo']; ?>"
                            width="80">


                    <?php } ?>


                    <h5>

                        <?= htmlspecialchars($flight['airline_name']); ?>

                    </h5>


                    <p>

                        <?= $flight['flight_number']; ?>

                    </p>


                </div>





                <div class="col-md-6 text-center">


                    <h4>

                        <?= $flight['departure_code']; ?>



                        <i class="fa fa-arrow-right text-primary"></i>



                        <?= $flight['arrival_code']; ?>


                    </h4>


                    <p>

                        <?= $flight['departure_city']; ?>

                        to

                        <?= $flight['arrival_city']; ?>

                    </p>


                    <p>

                        <?= date(
                            "d M Y",
                            strtotime($flight['departure_time'])
                        ); ?>

                    </p>


                </div>





                <div class="col-md-3 text-center">


                    <h4 class="text-primary">

                        Rs.
                        <?= number_format($flight['price']); ?>

                    </h4>


                    <p>

                        <?= $flight['class']; ?>

                        Class

                    </p>


                </div>



            </div>


        </div>







        <?php if (!empty($error)) { ?>


            <div class="alert alert-danger">

                <?= $error; ?>

            </div>


        <?php } ?>







        <form method="POST">



            <div id="passenger-container">





                <div class="card shadow p-4 mb-3 passenger-card">



                    <h5>

                        Passenger 1

                    </h5>



                    <div class="row">



                        <div class="col-md-6 mb-3">


                            <label>

                                Full Name

                            </label>


                            <input type="text"
                                class="form-control"
                                name="passenger[0][name]">


                        </div>





                        <div class="col-md-6 mb-3">


                            <label>

                                Passport Number

                            </label>


                            <input type="text"
                                class="form-control"
                                name="passenger[0][passport]">


                        </div>





                        <div class="col-md-6 mb-3">


                            <label>

                                Date of Birth

                            </label>


                            <input type="date"
                                class="form-control"
                                name="passenger[0][dob]">


                        </div>





                        <div class="col-md-6 mb-3">


                            <label>

                                Gender

                            </label>


                            <select class="form-control"
                                name="passenger[0][gender]">


                                <option value="">
                                    Select
                                </option>


                                <option>
                                    Male
                                </option>


                                <option>
                                    Female
                                </option>


                                <option>
                                    Other
                                </option>


                            </select>


                        </div>



                    </div>


                </div>



            </div>







            <button type="button"
                class="btn btn-secondary mb-4"
                onclick="addPassenger()">


                <i class="fa fa-plus"></i>

                Add Passenger


            </button>







            <div class="text-end">


                <button name="continue"
                    class="btn btn-primary btn-lg">


                    Continue to Seat Selection

                    <i class="fa fa-arrow-right"></i>


                </button>


            </div>




        </form>



    </div>







    <script>
        let passengerCount = 1;



        function addPassenger() {


            let container =
                document.getElementById("passenger-container");



            let html = `

<div class="card shadow p-4 mb-3 passenger-card">


<h5>

Passenger ${passengerCount + 1}

</h5>


<div class="row">


<div class="col-md-6 mb-3">

<label>
Full Name
</label>

<input type="text"
class="form-control"
name="passenger[${passengerCount}][name]">

</div>



<div class="col-md-6 mb-3">

<label>
Passport Number
</label>

<input type="text"
class="form-control"
name="passenger[${passengerCount}][passport]">

</div>




<div class="col-md-6 mb-3">

<label>
Date of Birth
</label>

<input type="date"
class="form-control"
name="passenger[${passengerCount}][dob]">

</div>




<div class="col-md-6 mb-3">

<label>
Gender
</label>

<select class="form-control"
name="passenger[${passengerCount}][gender]">


<option value="">
Select
</option>


<option>
Male
</option>


<option>
Female
</option>


<option>
Other
</option>


</select>


</div>


</div>


<button type="button"
class="btn btn-danger"
onclick="this.parentElement.remove()">

Remove

</button>



</div>

`;



            container.innerHTML += html;


            passengerCount++;


        }
    </script>


</body>

</html>
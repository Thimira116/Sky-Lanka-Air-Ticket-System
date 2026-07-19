<?php

session_start();

include "config/database.php";


// Check Login

if (!isset($_SESSION['user_id'])) {

    header("Location:login.php");
    exit;
}


$user_id = $_SESSION['user_id'];

$message = "";
$error = "";




// GET USER DATA

$user_query = $conn->prepare(

    "SELECT * FROM users WHERE id=?"

);

$user_query->execute([$user_id]);

$user = $user_query->fetch(PDO::FETCH_ASSOC);





// UPDATE PROFILE


if (isset($_POST['update_profile'])) {


    $name = trim($_POST['name']);
    $phone = trim($_POST['phone']);

    $image = $user['profile_image'];



    // IMAGE UPLOAD

    if (!empty($_FILES['profile_image']['name'])) {


        $folder = "assets/uploads/profiles/";

        $file_name = time() . "_" . $_FILES['profile_image']['name'];

        $path = $folder . $file_name;


        move_uploaded_file(
            $_FILES['profile_image']['tmp_name'],
            $path
        );


        $image = $file_name;
    }



    $update = $conn->prepare(

        "UPDATE users SET

    name=?,
    phone=?,
    profile_image=?

    WHERE id=?"

    );


    $update->execute([

        $name,
        $phone,
        $image,
        $user_id

    ]);



    $message = "Profile updated successfully";


    header("Refresh:1");
}





// CHANGE PASSWORD


if (isset($_POST['change_password'])) {


    $current = $_POST['current_password'];

    $new = $_POST['new_password'];

    $confirm = $_POST['confirm_password'];




    if (!password_verify($current, $user['password'])) {


        $error = "Current password incorrect";
    } elseif ($new != $confirm) {


        $error = "Password confirmation does not match";
    } else {


        $hash = password_hash($new, PASSWORD_DEFAULT);



        $update = $conn->prepare(

            "UPDATE users SET password=? WHERE id=?"

        );


        $update->execute([

            $hash,
            $user_id

        ]);



        $message = "Password changed successfully";
    }
}




// BOOKING COUNT


$total_booking = $conn->prepare(

    "SELECT COUNT(*) FROM bookings WHERE user_id=?"

);

$total_booking->execute([$user_id]);

$total_booking = $total_booking->fetchColumn();





$confirmed = $conn->prepare(

    "SELECT COUNT(*) FROM bookings 
WHERE user_id=? 
AND status='Confirmed'"

);

$confirmed->execute([$user_id]);

$confirmed = $confirmed->fetchColumn();





$pending = $conn->prepare(

    "SELECT COUNT(*) FROM bookings 
WHERE user_id=? 
AND status='Pending'"

);

$pending->execute([$user_id]);

$pending = $pending->fetchColumn();





$cancelled = $conn->prepare(

    "SELECT COUNT(*) FROM bookings 
WHERE user_id=? 
AND status='Cancelled'"

);

$cancelled->execute([$user_id]);

$cancelled = $cancelled->fetchColumn();






// RECENT BOOKINGS


$booking_query = $conn->prepare(

    "
SELECT 

b.*,

f.flight_number,

f.departure_time,

f.arrival_time,

f.price,


a1.city AS from_city,

a2.city AS to_city


FROM bookings b


JOIN flights f

ON b.flight_id=f.id



JOIN airports a1

ON f.departure_airport_id=a1.id



JOIN airports a2

ON f.arrival_airport_id=a2.id



WHERE b.user_id=?

ORDER BY b.id DESC

LIMIT 5

"

);


$booking_query->execute([$user_id]);


$bookings = $booking_query->fetchAll(PDO::FETCH_ASSOC);




?>



<!DOCTYPE html>

<html>

<head>

    <title>
        My Profile - Sky Lanka
    </title>


    <meta name="viewport" content="width=device-width,initial-scale=1">


    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet">


    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">


    <style>
        body {

            font-family: 'Segoe UI', sans-serif;

            background: #f5f5f5;

        }



        .navbar {

            box-shadow: 0 2px 10px rgba(0, 0, 0, .2);

        }



        .profile-card {

            border-radius: 20px;

            box-shadow: 0 5px 20px rgba(0, 0, 0, .15);

        }



        .profile-image {

            width: 130px;

            height: 130px;

            border-radius: 50%;

            object-fit: cover;

            border: 5px solid white;

        }



        .stat-card {

            border-radius: 15px;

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



        <?php if ($message != "") { ?>

            <div class="alert alert-success">

                <?= $message ?>

            </div>

        <?php } ?>



        <?php if ($error != "") { ?>

            <div class="alert alert-danger">

                <?= $error ?>

            </div>

        <?php } ?>






        <div class="card profile-card p-4 mb-4">


            <div class="text-center">


                <?php if ($user['profile_image']) { ?>


                    <img src="assets/uploads/profiles/<?= $user['profile_image'] ?>"
                        class="profile-image">


                <?php } else { ?>


                    <img src="https://cdn-icons-png.flaticon.com/512/149/149071.png"
                        class="profile-image">


                <?php } ?>



                <h3 class="mt-3">

                    <?= $user['name'] ?>

                </h3>


                <p>

                    <?= $user['email'] ?>

                </p>



            </div>


        </div>







        <!-- UPDATE PROFILE -->


        <div class="card profile-card p-4 mb-4">


            <h4>

                <i class="fa fa-user-edit"></i>

                Update Profile

            </h4>



            <form method="POST"
                enctype="multipart/form-data">


                <div class="mb-3">

                    <label>Name</label>

                    <input type="text"
                        name="name"
                        class="form-control"
                        value="<?= $user['name'] ?>">

                </div>



                <div class="mb-3">

                    <label>Phone</label>

                    <input type="text"
                        name="phone"
                        class="form-control"
                        value="<?= $user['phone'] ?>">

                </div>



                <div class="mb-3">

                    <label>Profile Image</label>

                    <input type="file"
                        name="profile_image"
                        class="form-control">

                </div>



                <button class="btn btn-primary"
                    name="update_profile">

                    Update Profile

                </button>


            </form>


        </div>







        <!-- PASSWORD -->


        <div class="card profile-card p-4 mb-4">


            <h4>

                <i class="fa fa-lock"></i>

                Change Password

            </h4>



            <form method="POST">


                <input type="password"
                    name="current_password"
                    class="form-control mb-3"
                    placeholder="Current Password">


                <input type="password"
                    name="new_password"
                    class="form-control mb-3"
                    placeholder="New Password">


                <input type="password"
                    name="confirm_password"
                    class="form-control mb-3"
                    placeholder="Confirm Password">


                <button class="btn btn-danger"
                    name="change_password">

                    Change Password

                </button>


            </form>


        </div>








        <!-- STATISTICS -->


        <div class="row mb-4">


            <div class="col-md-3">

                <div class="card stat-card text-center p-3">

                    <h2><?= $total_booking ?></h2>

                    Total

                </div>

            </div>



            <div class="col-md-3">

                <div class="card stat-card text-center p-3">

                    <h2><?= $confirmed ?></h2>

                    Confirmed

                </div>

            </div>




            <div class="col-md-3">

                <div class="card stat-card text-center p-3">

                    <h2><?= $pending ?></h2>

                    Pending

                </div>

            </div>



            <div class="col-md-3">

                <div class="card stat-card text-center p-3">

                    <h2><?= $cancelled ?></h2>

                    Cancelled

                </div>

            </div>



        </div>







        <!-- BOOKINGS -->


        <div class="card profile-card p-4">


            <h4>

                <i class="fa fa-ticket"></i>

                Recent Bookings

            </h4>



            <div class="table-responsive">


                <table class="table table-striped">


                    <tr>

                        <th>Reference</th>

                        <th>Flight</th>

                        <th>Route</th>

                        <th>Date</th>

                        <th>Status</th>


                    </tr>



                    <?php foreach ($bookings as $b) { ?>


                        <tr>


                            <td>

                                <?= $b['booking_reference'] ?>

                            </td>



                            <td>

                                <?= $b['flight_number'] ?>

                            </td>


                            <td>

                                <?= $b['from_city'] ?>

                                -

                                <?= $b['to_city'] ?>

                            </td>



                            <td>

                                <?= $b['booking_date'] ?>

                            </td>



                            <td>

                                <span class="badge bg-success">

                                    <?= $b['status'] ?>

                                </span>

                            </td>


                        </tr>


                    <?php } ?>



                </table>


            </div>



        </div>






    </div>





    <footer class="text-center py-4">


        Sky Lanka Air Ticket Booking

        <br>

        © 2026


    </footer>




    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>


</body>


</html>
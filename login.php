<?php

session_start();

include "config/database.php";


$error = "";



if (isset($_POST['login'])) {


    $email = trim($_POST['email']);

    $password = trim($_POST['password']);



    if (empty($email) || empty($password)) {


        $error = "Please fill all fields";
    } else {


        $query = $conn->prepare(

            "SELECT * FROM users

        WHERE email=?

        AND role='customer'

        AND status='Active'"

        );


        $query->execute([$email]);


        $user = $query->fetch(PDO::FETCH_ASSOC);



        if ($user) {


            /*
            For future secure version:

            password_verify()

            should be used after changing
            database passwords to hashes.

            */


            if (password_verify($password, $user['password'])) {


                session_regenerate_id(true);


                $_SESSION['user_id'] = $user['id'];

                $_SESSION['user_name'] = $user['name'];

                $_SESSION['user_email'] = $user['email'];

                $_SESSION['user_role'] = $user['role'];


                header("Location:index.php");

                exit;
            } else {


                $error = "Invalid password";
            }
        } else {


            $error = "Invalid email or account not found";
        }
    }
}



?>



<!DOCTYPE html>

<html lang="en">


<head>


    <meta charset="UTF-8">


    <meta name="viewport" content="width=device-width, initial-scale=1.0">


    <title>
        Sky Lanka User Login
    </title>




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





        .hero {


            height: 100vh;


            background:


                linear-gradient(rgba(0, 0, 0, .55),

                    rgba(0, 0, 0, .55)),


                url("https://images.unsplash.com/photo-1436491865332-7a61a109cc05?w=1920&q=80");



            background-size: cover;


            background-position: center;


            display: flex;


            align-items: center;


            justify-content: center;



        }





        .login-card {


            background: white;


            padding: 35px;


            border-radius: 20px;


            width: 420px;


            box-shadow: 0 10px 30px rgba(0, 0, 0, .3);


        }





        .login-icon {


            font-size: 55px;


            color: #0d6efd;


        }




        .form-control {


            height: 45px;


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
                data-bs-toggle="collapse"
                data-bs-target="#menu">

                <span class="navbar-toggler-icon"></span>

            </button>



            <div class="collapse navbar-collapse"
                id="menu">


                <ul class="navbar-nav ms-auto">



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



                </ul>




                <?php if (isset($_SESSION['user_id'])) { ?>


                    <!-- USER DROPDOWN -->

                    <li class="nav-item dropdown ms-3">


                        <a class="nav-link dropdown-toggle text-white"
                            href="#"
                            role="button"
                            data-bs-toggle="dropdown">


                            <i class="fa fa-user-circle"></i>

                            <?= $_SESSION['user_name']; ?>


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



                    <a href="login.php"
                        class="btn btn-light ms-3">

                        <i class="fa fa-user"></i>

                        Login

                    </a>




                    <a href="register.php"
                        class="btn btn-warning ms-2">

                        <i class="fa fa-user-plus"></i>

                        Register

                    </a>



                <?php } ?>



            </div>


        </div>

    </nav>









    <!-- LOGIN SECTION -->


    <section class="hero">



        <div class="login-card text-center">



            <i class="fa fa-user-circle login-icon"></i>



            <h2 class="mt-3">

                Customer Login

            </h2>



            <p class="text-muted">

                Login to manage your flight bookings

            </p>




            <?php if ($error != "") { ?>


                <div class="alert alert-danger">

                    <?= $error ?>

                </div>


            <?php } ?>






            <form method="POST">





                <div class="text-start mb-3">


                    <label>

                        Email Address

                    </label>


                    <div class="input-group">


                        <span class="input-group-text">

                            <i class="fa fa-envelope"></i>

                        </span>


                        <input type="email"

                            name="email"

                            class="form-control"

                            placeholder="Enter email"

                            required>


                    </div>


                </div>






                <div class="text-start mb-3">


                    <label>

                        Password

                    </label>



                    <div class="input-group">


                        <span class="input-group-text">

                            <i class="fa fa-lock"></i>

                        </span>



                        <input type="password"

                            name="password"

                            class="form-control"

                            placeholder="Enter password"

                            required>



                    </div>



                </div>








                <div class="d-flex justify-content-between mb-3">


                    <div>


                        <input type="checkbox">

                        Remember Me


                    </div>



                    <a href="forgot-password.php">

                        Forgot Password?

                    </a>



                </div>







                <button name="login"

                    class="btn btn-primary w-100">


                    <i class="fa fa-right-to-bracket"></i>

                    Login


                </button>






            </form>







            <p class="mt-4">


                Don't have an account?


                <a href="register.php">

                    Create Account

                </a>



            </p>





        </div>



    </section>









    <footer class="py-3 text-center">


        <p>

            © 2026 Sky Lanka Air Ticket Booking

        </p>


    </footer>






    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>


</body>


</html>
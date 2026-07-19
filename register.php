<?php

session_start();

include "config/database.php";


$message = "";



if (isset($_POST['register'])) {


    $name = trim($_POST['name']);

    $email = trim($_POST['email']);

    $phone = trim($_POST['phone']);

    $password = trim($_POST['password']);

    $confirm_password = trim($_POST['confirm_password']);




    if (empty($name) || empty($email) || empty($phone) || empty($password)) {


        $message = "

        <div class='alert alert-danger'>

        Please fill all fields.

        </div>

        ";
    } elseif ($password != $confirm_password) {


        $message = "

        <div class='alert alert-danger'>

        Passwords do not match.

        </div>

        ";
    } else {


        // Check email already exists


        $check = $conn->prepare(

            "SELECT id FROM users WHERE email=?"

        );


        $check->execute([$email]);



        if ($check->rowCount() > 0) {


            $message = "

            <div class='alert alert-danger'>

            Email already registered.

            </div>

            ";
        } else {


            // Secure password


            $hashed_password = password_hash(

                $password,

                PASSWORD_DEFAULT

            );





            $insert = $conn->prepare(

                "INSERT INTO users

            (

            name,

            email,

            password,

            phone,

            profile_image,

            role,

            status

            )

            VALUES

            (

            ?,

            ?,

            ?,

            ?,

            NULL,

            'customer',

            'Active'

            )"

            );





            $insert->execute([

                $name,

                $email,

                $hashed_password,

                $phone

            ]);





            $message = "

            <div class='alert alert-success'>

            Registration successful.

            <br>

            You can now login.

            </div>

            ";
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

        Sky Lanka | Register

    </title>





    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"

        rel="stylesheet">



    <link rel="stylesheet"

        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">





    <style>
        body {


            font-family: 'Segoe UI', sans-serif;
           

        }




        .hero {

            min-height: 100vh;

            padding-top: 100px;
            padding-bottom: 50px;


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





        .register-card {


            background: white;


            width: 450px;


            max-width: 95%;


            padding: 25px;


            border-radius: 20px;


            box-shadow: 0 10px 30px rgba(0, 0, 0, .3);


        }





        .register-icon {


            font-size: 60px;


            color: #0d6efd;


        }





        .form-control {


            height: 45px;


        }




        .navbar {


            box-shadow: 0 2px 10px rgba(0, 0, 0, .2);


        }




        footer {


            background: #111;

            color: white;

            position: relative;

            z-index: 10;


        }

        @media(max-width:768px) {


            .register-card {

                width: 95%;

                padding: 20px;

            }


            .hero {

                padding-top: 80px;

                padding-bottom: 30px;

            }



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




                <!-- LOGIN BUTTON -->

                <a href="login.php"
                    class="btn btn-light ms-3">

                    <i class="fa fa-user"></i>
                    Login

                </a>




                <!-- REGISTER BUTTON -->

                <a href="register.php"
                    class="btn btn-warning ms-2">

                    <i class="fa fa-user-plus"></i>
                    Register

                </a>



            </div>


        </div>

    </nav>









    <!-- REGISTER -->


    <section class="hero">



        <div class="register-card">



            <div class="text-center">


                <i class="fa fa-user-plus register-icon"></i>


                <h2 class="mt-3">

                    Create Account

                </h2>


                <p class="text-muted">

                    Join Sky Lanka and book your flights easily

                </p>



            </div>






            <?= $message ?>







            <form method="POST">





                <label>

                    Full Name

                </label>


                <div class="input-group mb-3">


                    <span class="input-group-text">

                        <i class="fa fa-user"></i>

                    </span>


                    <input type="text"

                        name="name"

                        class="form-control"

                        placeholder="Enter your name"

                        required>



                </div>









                <label>

                    Email Address

                </label>


                <div class="input-group mb-3">


                    <span class="input-group-text">

                        <i class="fa fa-envelope"></i>

                    </span>


                    <input type="email"

                        name="email"

                        class="form-control"

                        placeholder="Enter email"

                        required>



                </div>









                <label>

                    Phone Number

                </label>


                <div class="input-group mb-3">


                    <span class="input-group-text">

                        <i class="fa fa-phone"></i>

                    </span>


                    <input type="text"

                        name="phone"

                        class="form-control"

                        placeholder="Enter phone number"

                        required>



                </div>









                <label>

                    Password

                </label>


                <div class="input-group mb-3">


                    <span class="input-group-text">

                        <i class="fa fa-lock"></i>

                    </span>


                    <input type="password"

                        name="password"

                        class="form-control"

                        placeholder="Create password"

                        required>



                </div>









                <label>

                    Confirm Password

                </label>


                <div class="input-group mb-3">


                    <span class="input-group-text">

                        <i class="fa fa-lock"></i>

                    </span>


                    <input type="password"

                        name="confirm_password"

                        class="form-control"

                        placeholder="Confirm password"

                        required>



                </div>









                <button name="register"

                    class="btn btn-primary w-100">


                    <i class="fa fa-user-plus"></i>


                    Register


                </button>





            </form>






            <p class="text-center mt-4">


                Already have an account?


                <a href="login.php">

                    Login

                </a>


            </p>




        </div>



    </section>








    <footer class="text-center py-3">


        <p>

            © 2026 Sky Lanka Air Ticket Booking

        </p>


    </footer>







    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>


</body>

</html>
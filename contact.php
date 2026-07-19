<?php

session_start();

include "config/database.php";




// SEND CONTACT MESSAGE


$message_success = "";



if (isset($_POST['send_message'])) {


    $user_id = null;



    if (isset($_SESSION['user_id'])) {

        $user_id = $_SESSION['user_id'];
    }




    $subject = $_POST['subject'];

    $message = $_POST['message'];





    $insert = $conn->prepare(

        "INSERT INTO contact_messages

        (user_id,subject,message,status)

        VALUES

        (?,?,?,'Pending')"

    );



    $insert->execute([

        $user_id,

        $subject,

        $message

    ]);




    $message_success = "Your message has been sent successfully.";
}





// GET REVIEWS


$review_query = $conn->prepare(

    "SELECT 

reviews.*,

users.name


FROM reviews


JOIN users

ON reviews.user_id = users.id


WHERE reviews.status='Approved'


LIMIT 6"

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

        Sky Lanka | Contact Us

    </title>





    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet">



    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">






    <style>
        body {

            font-family: 'Segoe UI', sans-serif;

        }





        .navbar {

            box-shadow: 0 2px 10px rgba(0, 0, 0, .2);

        }




        .hero {


            height: 400px;


            background:

                linear-gradient(rgba(0, 0, 0, .5),

                    rgba(0, 0, 0, .5)),

                url("https://images.unsplash.com/photo-1527631746610-bca00a040d60?w=1920&q=80");


            background-size: cover;

            background-position: center;


            display: flex;

            align-items: center;

            justify-content: center;


            color: white;


        }





        .contact-card {


            padding: 30px;

            border-radius: 15px;

            box-shadow: 0 5px 20px rgba(0, 0, 0, .1);

            height: 100%;


        }




        .contact-icon {


            font-size: 40px;

            color: #0d6efd;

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

                        <a class="nav-link active"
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


        <div class="text-center">


            <h1 class="display-3 fw-bold">

                Contact Sky Lanka

            </h1>


            <p class="fs-4">

                We are here to help you anytime

            </p>



        </div>


    </section>








    <!-- CONTACT INFORMATION -->


    <section class="container py-5">


        <div class="row g-4">



            <div class="col-md-4">


                <div class="contact-card text-center">


                    <i class="fa fa-location-dot contact-icon"></i>


                    <h4>

                        Office Address

                    </h4>


                    <p>

                        Colombo, Sri Lanka

                    </p>


                </div>


            </div>







            <div class="col-md-4">


                <div class="contact-card text-center">


                    <i class="fa fa-phone contact-icon"></i>


                    <h4>

                        Phone

                    </h4>


                    <p>

                        +94 77 1234567

                    </p>


                </div>


            </div>







            <div class="col-md-4">


                <div class="contact-card text-center">


                    <i class="fa fa-envelope contact-icon"></i>


                    <h4>

                        Email

                    </h4>


                    <p>

                        support@skylanka.com

                    </p>


                </div>


            </div>




        </div>


    </section>








    <!-- CONTACT FORM -->


    <section class="container py-5">


        <div class="row">



            <div class="col-md-7">


                <div class="card shadow p-4">



                    <h2>

                        Send Message

                    </h2>



                    <?php if ($message_success != "") { ?>


                        <div class="alert alert-success">

                            <?= $message_success; ?>

                        </div>


                    <?php } ?>





                    <form method="POST">



                        <label>

                            Subject

                        </label>


                        <input type="text"
                            name="subject"
                            class="form-control mb-3"
                            required>





                        <label>

                            Message

                        </label>


                        <textarea name="message"
                            class="form-control mb-3"
                            rows="5"
                            required></textarea>




                        <button name="send_message"
                            class="btn btn-primary">


                            <i class="fa fa-paper-plane"></i>

                            Send Message


                        </button>




                    </form>



                </div>


            </div>
            <!-- GOOGLE MAP + EMERGENCY SUPPORT -->


            <div class="col-md-5">


                <div class="card shadow p-4 mb-4">


                    <h3>

                        <i class="fa fa-headset text-primary"></i>

                        24/7 Emergency Support

                    </h3>


                    <p>

                        Need urgent help with your flight booking?

                    </p>


                    <h4>

                        📞 +94 77 1234567

                    </h4>


                    <a href="tel:+94771234567"
                        class="btn btn-success">


                        <i class="fa fa-phone"></i>

                        Call Now


                    </a>


                </div>





                <div class="card shadow">


                    <iframe

                        src="https://maps.google.com/maps?q=Colombo%20Sri%20Lanka&t=&z=13&ie=UTF8&iwloc=&output=embed"

                        width="100%"

                        height="300"

                        style="border:0;"

                        allowfullscreen=""

                        loading="lazy">


                    </iframe>


                </div>


            </div>



        </div>


    </section>









    <!-- FAQ SECTION -->


    <section class="bg-light py-5">


        <div class="container">


            <h2 class="text-center mb-5">

                Frequently Asked Questions

            </h2>




            <div class="accordion"
                id="faq">






                <div class="accordion-item">


                    <h2 class="accordion-header">


                        <button class="accordion-button collapsed"

                            data-bs-toggle="collapse"

                            data-bs-target="#faq1">


                            How can I book a flight?


                        </button>


                    </h2>



                    <div id="faq1"

                        class="accordion-collapse collapse"

                        data-bs-parent="#faq">


                        <div class="accordion-body">


                            Search your destination, select a flight,
                            complete payment and receive your electronic ticket.


                        </div>


                    </div>


                </div>








                <div class="accordion-item">


                    <h2 class="accordion-header">


                        <button class="accordion-button collapsed"

                            data-bs-toggle="collapse"

                            data-bs-target="#faq2">


                            Can I cancel my ticket?


                        </button>


                    </h2>



                    <div id="faq2"

                        class="accordion-collapse collapse"

                        data-bs-parent="#faq">


                        <div class="accordion-body">


                            Yes. Ticket cancellation depends on airline
                            rules and booking conditions.


                        </div>


                    </div>


                </div>








                <div class="accordion-item">


                    <h2 class="accordion-header">


                        <button class="accordion-button collapsed"

                            data-bs-toggle="collapse"

                            data-bs-target="#faq3">


                            How will I receive my ticket?


                        </button>


                    </h2>



                    <div id="faq3"

                        class="accordion-collapse collapse"

                        data-bs-parent="#faq">


                        <div class="accordion-body">


                            After successful payment, your ticket will
                            be available in your account and email.


                        </div>


                    </div>


                </div>






                <div class="accordion-item">


                    <h2 class="accordion-header">


                        <button class="accordion-button collapsed"

                            data-bs-toggle="collapse"

                            data-bs-target="#faq4">


                            How can I contact customer support?


                        </button>


                    </h2>



                    <div id="faq4"

                        class="accordion-collapse collapse"

                        data-bs-parent="#faq">


                        <div class="accordion-body">


                            You can contact us through this page or
                            call our 24/7 support hotline.


                        </div>


                    </div>


                </div>





            </div>


        </div>


    </section>









    <!-- CUSTOMER REVIEWS 


    <section class="container py-5">


        <h2 class="text-center mb-5">

            What Our Customers Say

        </h2>





        <div class="row">



            <?php foreach ($reviews as $review) { ?>



                <div class="col-md-4 mb-4">


                    <div class="card shadow p-4 h-100">



                        <h5>

                            <i class="fa fa-user text-primary"></i>

                            <?= $review['name']; ?>


                        </h5>




                        <p class="text-warning">


                            <?= str_repeat("⭐", $review['rating']); ?>


                        </p>





                        <p>

                            <?= $review['comment']; ?>

                        </p>



                    </div>


                </div>



            <?php } ?>



        </div>



    </section>-->









    <!-- NEWSLETTER 


    <section class="bg-primary text-white py-5">


        <div class="container text-center">


            <h2>

                Get Latest Travel Offers

            </h2>


            <p>

                Subscribe and receive special flight deals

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


    </section>-->









    <!-- SOCIAL MEDIA -->


    <section class="container py-4 text-center">


        <h4>

            Follow Sky Lanka

        </h4>




        <a href="#"
            class="btn btn-primary m-1">


            <i class="fab fa-facebook"></i>

            Facebook


        </a>




        <a href="#"
            class="btn btn-danger m-1">


            <i class="fab fa-instagram"></i>

            Instagram


        </a>




        <a href="#"
            class="btn btn-info m-1">


            <i class="fab fa-twitter"></i>

            Twitter


        </a>




        <a href="#"
            class="btn btn-dark m-1">


            <i class="fab fa-linkedin"></i>

            LinkedIn


        </a>



    </section>









    <!-- FOOTER -->


    <footer class="py-4 text-center">


        <div class="container">


            <h4>

                <i class="fa fa-plane"></i>

                Sky Lanka Air Ticket Booking

            </h4>



            <p>

                Your trusted online flight booking partner

            </p>



            <p>

                © 2026 Sky Lanka. All Rights Reserved.

            </p>



        </div>


    </footer>









    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>



</body>


</html>
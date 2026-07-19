<?php

session_start();

include "../config/database.php";


// Admin Login Check

if (!isset($_SESSION['admin_id'])) {

    header("Location:login.php");
    exit();
}


// =======================
// Dashboard Statistics
// =======================



// Total Flights

$flight_query = $conn->query("
SELECT COUNT(*) AS total 
FROM flights
");

$total_flights = $flight_query->fetch()['total'];




// Total Bookings

$booking_query = $conn->query("
SELECT COUNT(*) AS total 
FROM bookings
");

$total_bookings = $booking_query->fetch()['total'];




// Total Customers

$customer_query = $conn->query("
SELECT COUNT(*) AS total 
FROM users
WHERE role='customer'
");

$total_customers = $customer_query->fetch()['total'];





// Revenue

$revenue_query = $conn->query("
SELECT SUM(amount) AS total
FROM payments
WHERE payment_status='Success'
");


$total_revenue = $revenue_query->fetch()['total'];


if (!$total_revenue) {

    $total_revenue = 0;
}




// Pending Bookings

$pending_query = $conn->query("
SELECT COUNT(*) AS total
FROM bookings
WHERE status='Pending'
");


$pending_bookings = $pending_query->fetch()['total'];






// Scheduled Flights

$active_query = $conn->query("
SELECT COUNT(*) AS total
FROM flights
WHERE status='Scheduled'
");


$active_flights = $active_query->fetch()['total'];






// =======================
// CHART DATA
// =======================


// Flight Status Chart


$flight_chart_query = $conn->query("

SELECT 

status,
COUNT(*) AS total

FROM flights

GROUP BY status

");



$flight_labels = [];

$flight_values = [];



while ($row = $flight_chart_query->fetch(PDO::FETCH_ASSOC)) {


    $flight_labels[] = $row['status'];

    $flight_values[] = $row['total'];
}






// Booking Status Chart



$booking_chart_query = $conn->query("

SELECT

status,
COUNT(*) AS total

FROM bookings

GROUP BY status

");



$booking_labels = [];

$booking_values = [];



while ($row = $booking_chart_query->fetch(PDO::FETCH_ASSOC)) {


    $booking_labels[] = $row['status'];

    $booking_values[] = $row['total'];
}








// Recent Bookings


$recent_bookings = $conn->query("

SELECT 

b.id,
b.booking_reference,
u.name,
f.flight_number,
b.booking_date,
b.status


FROM bookings b


LEFT JOIN users u

ON b.user_id=u.id



LEFT JOIN flights f

ON b.flight_id=f.id



ORDER BY b.id DESC


LIMIT 5

");







// Recent Customers


$recent_customers = $conn->query("

SELECT *

FROM users

WHERE role='customer'

ORDER BY id DESC

LIMIT 5

");



?>



<!DOCTYPE html>

<html>

<head>


    <title>
        Admin Dashboard
    </title>



    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">


    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">


    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>




    <style>
        body {

            background: #f3f4f6;

            margin-left: 260px;

        }



        .content {

            padding: 25px;

        }



        .card-box {

            border-radius: 15px;

            padding: 25px;

            color: white;

        }



        .blue {

            background: #2563eb;

        }



        .green {

            background: #16a34a;

        }



        .orange {

            background: #ea580c;

        }



        .red {

            background: #dc2626;

        }



        .table-card {

            background: white;

            padding: 20px;

            border-radius: 15px;

        }
    </style>



</head>



<body>



    <?php include "includes/sidebar.php"; ?>





    <div class="content">



        <h2 class="mb-4">

            <i class="fa-solid fa-chart-line"></i>

            Dashboard

        </h2>





        <div class="row g-4">



            <div class="col-md-3">

                <div class="card-box blue">

                    <h6>
                        Total Flights
                    </h6>


                    <h2>
                        <?= $total_flights ?>
                    </h2>


                    <i class="fa-solid fa-plane fa-2x"></i>


                </div>

            </div>





            <div class="col-md-3">

                <div class="card-box green">


                    <h6>
                        Bookings
                    </h6>


                    <h2>
                        <?= $total_bookings ?>
                    </h2>


                    <i class="fa-solid fa-ticket fa-2x"></i>


                </div>


            </div>







            <div class="col-md-3">


                <div class="card-box orange">


                    <h6>
                        Customers
                    </h6>


                    <h2>
                        <?= $total_customers ?>
                    </h2>


                    <i class="fa-solid fa-users fa-2x"></i>


                </div>


            </div>







            <div class="col-md-3">


                <div class="card-box red">


                    <h6>
                        Revenue
                    </h6>


                    <h2>

                        Rs <?= number_format($total_revenue) ?>

                    </h2>


                    <i class="fa-solid fa-money-bill fa-2x"></i>


                </div>


            </div>


        </div>







        <br>






        <div class="row">


            <div class="col-md-6">


                <div class="table-card">


                    <h5>
                        Flight Overview
                    </h5>


                    <canvas id="flightChart"></canvas>


                </div>


            </div>





            <div class="col-md-6">


                <div class="table-card">


                    <h5>
                        Booking Status
                    </h5>


                    <canvas id="bookingChart"></canvas>


                </div>


            </div>


        </div>







        <br>





        <div class="table-card">


            <h4>
                Recent Bookings
            </h4>



            <table class="table table-striped">


                <tr>

                    <th>ID</th>

                    <th>Reference</th>

                    <th>Customer</th>

                    <th>Flight</th>

                    <th>Date</th>

                    <th>Status</th>


                </tr>



                <?php while ($row = $recent_bookings->fetch()) { ?>


                    <tr>


                        <td><?= $row['id'] ?></td>


                        <td><?= $row['booking_reference'] ?></td>


                        <td><?= $row['name'] ?></td>


                        <td><?= $row['flight_number'] ?></td>


                        <td><?= $row['booking_date'] ?></td>


                        <td>

                            <span class="badge bg-success">

                                <?= $row['status'] ?>

                            </span>

                        </td>


                    </tr>


                <?php } ?>


            </table>



        </div>








        <br>





        <div class="table-card">


            <h4>
                Recent Customers
            </h4>



            <table class="table">


                <tr>

                    <th>Name</th>

                    <th>Email</th>

                    <th>Phone</th>


                </tr>




                <?php while ($row = $recent_customers->fetch()) { ?>


                    <tr>


                        <td>
                            <?= $row['name'] ?>
                        </td>


                        <td>
                            <?= $row['email'] ?>
                        </td>


                        <td>
                            <?= $row['phone'] ?>
                        </td>


                    </tr>


                <?php } ?>



            </table>


        </div>





    </div>









    <script>
        // Flight Chart


        new Chart(

            document.getElementById('flightChart'),

            {


                type: 'doughnut',


                data: {


                    labels:

                        <?= json_encode($flight_labels) ?>,


                    datasets: [{

                        label: 'Flights',

                        data:

                            <?= json_encode($flight_values) ?>

                    }]


                },


                options: {


                    responsive: true


                }



            }

        );







        // Booking Chart



        new Chart(

            document.getElementById('bookingChart'),

            {


                type: 'pie',


                data: {


                    labels:

                        <?= json_encode($booking_labels) ?>,


                    datasets: [{


                        label: 'Bookings',

                        data:

                            <?= json_encode($booking_values) ?>

                    }]


                },


                options: {


                    responsive: true


                }



            }

        );
    </script>





    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>



</body>

</html>
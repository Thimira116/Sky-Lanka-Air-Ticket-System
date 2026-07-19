<?php

session_start();

include "../config/database.php";


// =================================
// ADMIN LOGIN CHECK
// =================================

if (!isset($_SESSION['admin_id'])) {

    header("Location: login.php");
    exit();
}





// =================================
// DELETE BOOKING
// =================================


if (isset($_GET['delete'])) {


    $id = $_GET['delete'];



    $stmt = $conn->prepare("

        DELETE FROM bookings

        WHERE id=?

    ");



    $stmt->execute([$id]);



    $_SESSION['success'] = "Booking deleted successfully";


    header("Location: bookings.php");

    exit();
}









// =================================
// UPDATE BOOKING STATUS
// =================================


if (isset($_POST['update_status'])) {


    $id = $_POST['booking_id'];

    $status = $_POST['status'];




    $stmt = $conn->prepare("


        UPDATE bookings

        SET status=?

        WHERE id=?


    ");



    $stmt->execute([

        $status,

        $id

    ]);




    $_SESSION['success'] = "Booking status updated successfully";


    header("Location: bookings.php");


    exit();
}









// =================================
// DASHBOARD COUNTS
// =================================



$total_bookings = $conn->query("


SELECT COUNT(*)

FROM bookings


")->fetchColumn();







$confirmed = $conn->query("


SELECT COUNT(*)

FROM bookings

WHERE status='Confirmed'


")->fetchColumn();







$pending = $conn->query("


SELECT COUNT(*)

FROM bookings

WHERE status='Pending'


")->fetchColumn();







$cancelled = $conn->query("


SELECT COUNT(*)

FROM bookings

WHERE status='Cancelled'


")->fetchColumn();








$total_revenue = $conn->query("


SELECT SUM(total_amount)

FROM bookings

WHERE status='Confirmed'


")->fetchColumn();



if (!$total_revenue) {

    $total_revenue = 0;
}









// =================================
// SEARCH AND FILTER
// =================================



$search = $_GET['search'] ?? "";

$status_filter = $_GET['status'] ?? "";







$sql = "


SELECT


b.*,


u.name AS user_name,

u.email,

u.phone,



f.flight_number,

f.departure_time,

f.arrival_time,

f.price,



da.name AS departure_airport,



aa.name AS arrival_airport



FROM bookings b





LEFT JOIN users u

ON b.user_id=u.id





LEFT JOIN flights f

ON b.flight_id=f.id






LEFT JOIN airports da

ON f.departure_airport_id=da.id






LEFT JOIN airports aa

ON f.arrival_airport_id=aa.id





WHERE 1



";







$params = [];









// SEARCH


if ($search != "") {



    $sql .= "


AND

(

b.booking_reference LIKE ?

OR u.name LIKE ?

OR u.email LIKE ?

OR f.flight_number LIKE ?

)


";



    $key = "%" . $search . "%";



    $params[] = $key;

    $params[] = $key;

    $params[] = $key;

    $params[] = $key;
}










// STATUS FILTER


if ($status_filter != "") {



    $sql .= "


AND b.status=?


";



    $params[] = $status_filter;
}









$sql .= "


ORDER BY b.id DESC


";










$stmt = $conn->prepare($sql);



$stmt->execute($params);





$bookings = $stmt->fetchAll(PDO::FETCH_ASSOC);







?>



<!DOCTYPE html>

<html>

<head>


    <title>
        Manage Bookings
    </title>



    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">



    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">





    <style>
        body {

            background: #f3f4f6;

            margin-left: 260px;

        }



        .content {

            padding: 25px;

        }



        .card {

            border-radius: 15px;

        }



        .modal-content {

            border-radius: 15px;

        }
    </style>




</head>



<body>




    <?php include "includes/sidebar.php"; ?>





    <div class="content">






        <h2 class="mb-4">


            <i class="fa-solid fa-ticket"></i>


            Manage Bookings


        </h2>







        <?php


        if (isset($_SESSION['success'])) {


            echo '


<div class="alert alert-success">


' . $_SESSION['success'] . '


</div>


';



            unset($_SESSION['success']);
        }



        ?>









        <!-- =========================
DASHBOARD CARDS
========================= -->



        <div class="row mb-4">






            <div class="col-md-3">


                <div class="card shadow p-3">


                    <h6>Total Bookings</h6>


                    <h2>

                        <?= $total_bookings ?>

                    </h2>


                </div>


            </div>








            <div class="col-md-3">


                <div class="card shadow p-3">


                    <h6>Confirmed</h6>


                    <h2 class="text-success">


                        <?= $confirmed ?>


                    </h2>


                </div>


            </div>








            <div class="col-md-3">


                <div class="card shadow p-3">


                    <h6>Pending</h6>


                    <h2 class="text-warning">


                        <?= $pending ?>


                    </h2>


                </div>


            </div>








            <div class="col-md-3">


                <div class="card shadow p-3">


                    <h6>Revenue</h6>


                    <h4 class="text-primary">


                        Rs <?= number_format($total_revenue) ?>

                    </h4>


                </div>


            </div>







        </div>













        <!-- =========================
SEARCH AREA
========================= -->



        <div class="card shadow p-4 mb-4">



            <form method="GET" class="row g-3">






                <div class="col-md-5">


                    <input


                        type="text"


                        name="search"


                        class="form-control"


                        placeholder="Search booking / customer / flight"


                        value="<?= htmlspecialchars($search) ?>">


                </div>









                <div class="col-md-3">



                    <select name="status" class="form-select">



                        <option value="">


                            All Status


                        </option>




                        <option value="Pending"

                            <?= ($status_filter == "Pending") ? 'selected' : '' ?>>

                            Pending

                        </option>





                        <option value="Confirmed"

                            <?= ($status_filter == "Confirmed") ? 'selected' : '' ?>>

                            Confirmed

                        </option>





                        <option value="Cancelled"

                            <?= ($status_filter == "Cancelled") ? 'selected' : '' ?>>

                            Cancelled

                        </option>





                        <option value="Completed"

                            <?= ($status_filter == "Completed") ? 'selected' : '' ?>>

                            Completed

                        </option>





                    </select>



                </div>







                <div class="col-md-2">


                    <button class="btn btn-primary w-100">


                        <i class="fa fa-search"></i>


                        Search


                    </button>


                </div>







                <div class="col-md-2">


                    <a href="bookings.php"

                        class="btn btn-secondary w-100">


                        Reset


                    </a>


                </div>







            </form>


        </div>
        <!-- ===============================
BOOKING LIST
================================ -->


        <div class="card shadow p-4">


            <div class="d-flex justify-content-between mb-3">


                <h4>

                    Booking List

                </h4>



            </div>







            <div class="table-responsive">


                <table class="table table-striped table-hover">


                    <thead>


                        <tr>


                            <th>ID</th>

                            <th>Reference</th>

                            <th>Customer</th>

                            <th>Flight</th>

                            <th>Route</th>

                            <th>Date</th>

                            <th>Amount</th>

                            <th>Status</th>

                            <th>Action</th>


                        </tr>


                    </thead>






                    <tbody>



                        <?php foreach ($bookings as $booking) { ?>



                            <tr>


                                <td>

                                    <?= $booking['id'] ?>

                                </td>







                                <td>


                                    <strong>

                                        <?= $booking['booking_reference'] ?>

                                    </strong>


                                </td>








                                <td>


                                    <?= $booking['user_name'] ?>


                                    <br>


                                    <small class="text-muted">

                                        <?= $booking['email'] ?>

                                    </small>


                                </td>







                                <td>


                                    <span class="badge bg-info">

                                        <?= $booking['flight_number'] ?>

                                    </span>


                                </td>








                                <td>


                                    <?= $booking['departure_airport'] ?>


                                    <br>


                                    <i class="fa fa-arrow-down"></i>


                                    <br>


                                    <?= $booking['arrival_airport'] ?>


                                </td>








                                <td>


                                    <?= date("Y-m-d", strtotime($booking['booking_date'])) ?>


                                </td>








                                <td>


                                    Rs <?= number_format($booking['total_amount']) ?>


                                </td>








                                <td>



                                    <?php


                                    $badge = "secondary";



                                    if ($booking['status'] == "Confirmed") {

                                        $badge = "success";
                                    } elseif ($booking['status'] == "Pending") {

                                        $badge = "warning";
                                    } elseif ($booking['status'] == "Cancelled") {

                                        $badge = "danger";
                                    } elseif ($booking['status'] == "Completed") {

                                        $badge = "primary";
                                    }


                                    ?>



                                    <span class="badge bg-<?= $badge ?>">


                                        <?= $booking['status'] ?>


                                    </span>




                                </td>









                                <td>



                                    <button

                                        class="btn btn-info btn-sm"

                                        onclick='viewBooking(<?= json_encode($booking) ?>)'>



                                        <i class="fa fa-eye"></i>



                                    </button>

                                    <a href="bookings.php?delete=<?= $booking['id'] ?>"

                                        onclick="return confirm('Delete this booking?')"

                                        class="btn btn-danger btn-sm">


                                        <i class="fa fa-trash"></i>


                                    </a>

                                </td>

                            </tr>

                        <?php } ?>

                    </tbody>


                </table>


            </div>



        </div>













        <!-- ===============================
VIEW BOOKING MODAL
================================ -->



        <div class="modal fade" id="viewModal">


            <div class="modal-dialog modal-lg">


                <div class="modal-content">





                    <div class="modal-header">


                        <h5 class="modal-title">

                            Booking Details

                        </h5>



                        <button

                            class="btn-close"

                            data-bs-dismiss="modal">

                        </button>



                    </div>







                    <div class="modal-body">





                        <div class="row">





                            <div class="col-md-6">



                                <h5 class="text-primary">

                                    Customer Details

                                </h5>



                                <p>

                                    <b>Name:</b>

                                    <span id="v_name"></span>

                                </p>



                                <p>

                                    <b>Email:</b>

                                    <span id="v_email"></span>

                                </p>




                                <p>

                                    <b>Phone:</b>

                                    <span id="v_phone"></span>

                                </p>



                            </div>









                            <div class="col-md-6">



                                <h5 class="text-primary">

                                    Flight Details

                                </h5>



                                <p>

                                    <b>Flight:</b>

                                    <span id="v_flight"></span>

                                </p>



                                <p>

                                    <b>Route:</b>

                                    <span id="v_route"></span>

                                </p>



                                <p>

                                    <b>Booking Reference:</b>

                                    <span id="v_reference"></span>

                                </p>



                            </div>





                        </div>








                        <hr>






                        <div class="row">



                            <div class="col-md-6">


                                <h5>

                                    Payment Details

                                </h5>



                                <p>

                                    <b>Total Amount:</b>

                                    Rs <span id="v_amount"></span>


                                </p>



                            </div>







                            <div class="col-md-6">


                                <h5>

                                    Booking Status

                                </h5>


                                <span id="v_status"></span>


                            </div>



                        </div>






                    </div>





                </div>


            </div>


        </div>

        <!-- ===============================
UPDATE STATUS MODAL
================================ -->



        <div class="modal fade" id="statusModal">



            <div class="modal-dialog">



                <div class="modal-content">






                    <form method="POST">





                        <div class="modal-header">


                            <h5>

                                Update Booking Status

                            </h5>



                            <button

                                type="button"

                                class="btn-close"

                                data-bs-dismiss="modal">

                            </button>


                        </div>







                        <div class="modal-body">



                            <input

                                type="hidden"

                                name="booking_id"

                                id="booking_id">





                            <label>

                                Status

                            </label>



                            <select

                                name="status"

                                id="booking_status"

                                class="form-select">



                                <option value="Pending">

                                    Pending

                                </option>



                                <option value="Confirmed">

                                    Confirmed

                                </option>



                                <option value="Cancelled">

                                    Cancelled

                                </option>



                                <option value="Completed">

                                    Completed

                                </option>



                            </select>





                        </div>







                        <div class="modal-footer">



                            <button

                                name="update_status"

                                class="btn btn-primary">


                                Update


                            </button>



                        </div>






                    </form>




                </div>


            </div>



        </div>

        <script>
            // ============================
            // VIEW BOOKING
            // ============================


            function viewBooking(data) {



                document.getElementById("v_name").innerHTML = data.user_name;



                document.getElementById("v_email").innerHTML = data.email;



                document.getElementById("v_phone").innerHTML = data.phone ?? "N/A";



                document.getElementById("v_flight").innerHTML = data.flight_number;



                document.getElementById("v_route").innerHTML =

                    data.departure_airport + " → " + data.arrival_airport;



                document.getElementById("v_reference").innerHTML = data.booking_reference;



                document.getElementById("v_amount").innerHTML =

                    Number(data.total_amount).toLocaleString();



                document.getElementById("v_status").innerHTML = data.status;





                let modal = new bootstrap.Modal(

                    document.getElementById("viewModal")

                );


                modal.show();


            }







            // ============================
            // UPDATE BOOKING
            // ============================



            function updateBooking(data) {



                document.getElementById("booking_id").value = data.id;



                document.getElementById("booking_status").value = data.status;



                let modal = new bootstrap.Modal(

                    document.getElementById("statusModal")

                );



                modal.show();



            }
        </script>






        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>



</body>


</html>
<?php

session_start();

include "../config/database.php";


// ===============================
// ADMIN LOGIN CHECK
// ===============================

if (!isset($_SESSION['admin_id'])) {

    header("Location: login.php");
    exit();
}


// ===============================
// DELETE FLIGHT
// ===============================

if (isset($_GET['delete'])) {

    $id = $_GET['delete'];

    $stmt = $conn->prepare("
        DELETE FROM flights
        WHERE id=?
    ");

    $stmt->execute([$id]);

    $_SESSION['success'] = "Flight deleted successfully";

    header("Location: flights.php");
    exit();
}




// ===============================
// ADD / UPDATE FLIGHT
// ===============================

if (isset($_POST['save_flight'])) {


    $id = $_POST['id'] ?? '';

    $data = [

        $_POST['airline_id'],
        $_POST['aircraft_id'],
        $_POST['departure_airport_id'],
        $_POST['arrival_airport_id'],
        $_POST['flight_number'],
        $_POST['departure_time'],
        $_POST['arrival_time'],
        $_POST['duration'],
        $_POST['price'],
        $_POST['available_seats'],
        $_POST['class'],
        $_POST['status']

    ];




    // UPDATE

    if (!empty($id)) {


        $sql = "

        UPDATE flights SET

        airline_id=?,
        aircraft_id=?,
        departure_airport_id=?,
        arrival_airport_id=?,
        flight_number=?,
        departure_time=?,
        arrival_time=?,
        duration=?,
        price=?,
        available_seats=?,
        class=?,
        status=?

        WHERE id=?

        ";


        $data[] = $id;
    }


    // INSERT

    else {


        $sql = "

        INSERT INTO flights

        (

        airline_id,
        aircraft_id,
        departure_airport_id,
        arrival_airport_id,
        flight_number,
        departure_time,
        arrival_time,
        duration,
        price,
        available_seats,
        class,
        status

        )

        VALUES

        (?,?,?,?,?,?,?,?,?,?,?,?)

        ";
    }



    $stmt = $conn->prepare($sql);

    $stmt->execute($data);



    $_SESSION['success'] = "Flight saved successfully";


    header("Location: flights.php");

    exit();
}






// ===============================
// GET EDIT DATA
// ===============================

$edit_flight = null;


if (isset($_GET['edit'])) {


    $stmt = $conn->prepare("
        SELECT *
        FROM flights
        WHERE id=?
    ");


    $stmt->execute([
        $_GET['edit']
    ]);


    $edit_flight = $stmt->fetch(PDO::FETCH_ASSOC);
}





// ===============================
// DASHBOARD COUNTS
// ===============================


$total_flights = $conn->query("
SELECT COUNT(*)
FROM flights
")->fetchColumn();



$scheduled = $conn->query("
SELECT COUNT(*)
FROM flights
WHERE status='Scheduled'
")->fetchColumn();



$delayed = $conn->query("
SELECT COUNT(*)
FROM flights
WHERE status='Delayed'
")->fetchColumn();



$cancelled = $conn->query("
SELECT COUNT(*)
FROM flights
WHERE status='Cancelled'
")->fetchColumn();






// ===============================
// DROPDOWN DATA
// ===============================


$airlines = $conn->query("
SELECT *
FROM airlines
ORDER BY name
")->fetchAll(PDO::FETCH_ASSOC);



$aircrafts = $conn->query("
SELECT *
FROM aircrafts
ORDER BY model
")->fetchAll(PDO::FETCH_ASSOC);



$airports = $conn->query("
SELECT *
FROM airports
ORDER BY name
")->fetchAll(PDO::FETCH_ASSOC);








// ===============================
// SEARCH AND FILTER
// ===============================

$search = $_GET['search'] ?? '';

$status_filter = $_GET['status'] ?? '';

$class_filter = $_GET['class'] ?? '';



$sql = "

SELECT

f.*,

a.name AS airline_name,

ac.model AS aircraft_model,

d.name AS departure_name,

d.code AS departure_code,

ar.name AS arrival_name,

ar.code AS arrival_code


FROM flights f



LEFT JOIN airlines a

ON f.airline_id = a.id



LEFT JOIN aircrafts ac

ON f.aircraft_id = ac.id



LEFT JOIN airports d

ON f.departure_airport_id = d.id



LEFT JOIN airports ar

ON f.arrival_airport_id = ar.id



WHERE 1

";



$params = [];





// SEARCH

if ($search != "") {


    $sql .= "

AND (

f.flight_number LIKE ?

OR a.name LIKE ?

OR d.name LIKE ?

OR d.code LIKE ?

OR ar.name LIKE ?

OR ar.code LIKE ?

)

";


    $key = "%" . $search . "%";


    $params[] = $key;

    $params[] = $key;

    $params[] = $key;

    $params[] = $key;

    $params[] = $key;

    $params[] = $key;
}





// STATUS FILTER

if ($status_filter != "") {


    $sql .= "

AND f.status = ?

";


    $params[] = $status_filter;
}





// CLASS FILTER

if ($class_filter != "") {


    $sql .= "

AND f.class = ?

";


    $params[] = $class_filter;
}





$sql .= "

ORDER BY f.id DESC

";





$stmt = $conn->prepare($sql);


$stmt->execute($params);



$flights = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html>

<head>

    <title>Manage Flights</title>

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

            <i class="fa-solid fa-plane"></i>

            Manage Flights

        </h2>




        <?php

        if (isset($_SESSION['success'])) {

            echo '

<div class="alert alert-success">

' . $_SESSION['success'] . '

</div>';

            unset($_SESSION['success']);
        }

        ?>






        <div class="card p-4 mb-4">


            <form method="GET" class="row g-3">


                <div class="col-md-5">

                    <input
                        type="text"
                        name="search"
                        class="form-control"
                        placeholder="Search flight / airline / airport"
                        value="<?= htmlspecialchars($search) ?>">

                </div>



                <div class="col-md-3">


                    <select name="status" class="form-select">


                        <option value="">
                            All Status
                        </option>


                        <option value="Scheduled"
                            <?= ($status_filter == "Scheduled") ? 'selected' : '' ?>>
                            Scheduled
                        </option>


                        <option value="Delayed"
                            <?= ($status_filter == "Delayed") ? 'selected' : '' ?>>
                            Delayed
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

                    <a href="flights.php" class="btn btn-secondary w-100">

                        Reset

                    </a>

                </div>



            </form>


        </div>









        <div class="card p-4">


            <div class="d-flex justify-content-between mb-3">


                <h4>

                    Flight List

                </h4>


                <button class="btn btn-success"
                    data-bs-toggle="modal"
                    data-bs-target="#flightModal">

                    <i class="fa fa-plus"></i>

                    Add Flight

                </button>


            </div>









            <table class="table table-striped table-hover">


                <thead>

                    <tr>

                        <th>ID</th>
                        <th>Flight</th>
                        <th>Airline</th>
                        <th>Route</th>
                        <th>Departure</th>
                        <th>Arrival</th>
                        <th>Price</th>
                        <th>Seats</th>
                        <th>Status</th>
                        <th>Action</th>

                    </tr>


                </thead>



                <tbody>



                    <?php foreach ($flights as $flight) { ?>


                        <tr>


                            <td>
                                <?= $flight['id'] ?>
                            </td>



                            <td>
                                <strong><?= $flight['flight_number'] ?></strong>
                            </td>



                            <td>
                                <?= $flight['airline_name'] ?>
                            </td>



                            <td>

                                <?= $flight['departure_name'] ?>

                                →

                                <?= $flight['arrival_name'] ?>

                            </td>



                            <td>
                                <?= $flight['departure_time'] ?>
                            </td>


                            <td>
                                <?= $flight['arrival_time'] ?>
                            </td>



                            <td>

                                Rs <?= number_format($flight['price']) ?>

                            </td>



                            <td>
                                <?= $flight['available_seats'] ?>
                            </td>



                            <td>


                                <?php

                                $badge = "primary";


                                if ($flight['status'] == "Scheduled")
                                    $badge = "success";

                                elseif ($flight['status'] == "Delayed")
                                    $badge = "warning";

                                elseif ($flight['status'] == "Cancelled")
                                    $badge = "danger";

                                ?>


                                <span class="badge bg-<?= $badge ?>">

                                    <?= $flight['status'] ?>

                                </span>


                            </td>




                            <td>


                                <button
                                    class="btn btn-warning btn-sm"
                                    onclick='editFlight(<?= json_encode($flight) ?>)'>

                                    <i class="fa fa-edit"></i>

                                </button>





                                <a href="flights.php?delete=<?= $flight['id'] ?>"
                                    onclick="return confirm('Delete this flight?')"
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









    <!-- ADD / EDIT FLIGHT MODAL -->


    <div class="modal fade" id="flightModal">


        <div class="modal-dialog modal-lg">


            <div class="modal-content">



                <form method="POST">



                    <div class="modal-header">


                        <h5 class="modal-title">

                            Add Flight

                        </h5>


                        <button
                            type="button"
                            class="btn-close"
                            data-bs-dismiss="modal">

                        </button>


                    </div>





                    <div class="modal-body">


                        <input type="hidden" name="id" id="flight_id">



                        <div class="row g-3">



                            <div class="col-md-4">


                                <label>Airline</label>


                                <select name="airline_id"
                                    id="airline_id"
                                    class="form-select"
                                    required>


                                    <?php foreach ($airlines as $a) { ?>

                                        <option value="<?= $a['id'] ?>">

                                            <?= $a['name'] ?>

                                        </option>


                                    <?php } ?>


                                </select>


                            </div>

                            <div class="col-md-4">


                                <label>Flight Number</label>


                                <input
                                    type="text"
                                    name="flight_number"
                                    id="flight_number"
                                    class="form-control"
                                    required>


                            </div>








                            <div class="col-md-6">


                                <label>Departure Airport</label>


                                <select
                                    name="departure_airport_id"
                                    id="departure_airport_id"
                                    class="form-select">


                                    <?php foreach ($airports as $a) { ?>


                                        <option value="<?= $a['id'] ?>">

                                            <?= $a['name'] ?> (<?= $a['code'] ?>)

                                        </option>


                                    <?php } ?>


                                </select>


                            </div>







                            <div class="col-md-6">


                                <label>Arrival Airport</label>


                                <select
                                    name="arrival_airport_id"
                                    id="arrival_airport_id"
                                    class="form-select">


                                    <?php foreach ($airports as $a) { ?>


                                        <option value="<?= $a['id'] ?>">

                                            <?= $a['name'] ?> (<?= $a['code'] ?>)

                                        </option>


                                    <?php } ?>


                                </select>


                            </div>







                            <div class="col-md-6">

                                <label>Departure Time</label>

                                <input
                                    type="datetime-local"
                                    name="departure_time"
                                    id="departure_time"
                                    class="form-control">

                            </div>




                            <div class="col-md-6">

                                <label>Arrival Time</label>

                                <input
                                    type="datetime-local"
                                    name="arrival_time"
                                    id="arrival_time"
                                    class="form-control">

                            </div>





                            <div class="col-md-4">

                                <label>Duration</label>

                                <input
                                    name="duration"
                                    id="duration"
                                    class="form-control">

                            </div>





                            <div class="col-md-4">

                                <label>Price</label>

                                <input
                                    type="number"
                                    name="price"
                                    id="price"
                                    class="form-control">

                            </div>




                            <div class="col-md-4">

                                <label>Seats</label>

                                <input
                                    type="number"
                                    name="available_seats"
                                    id="available_seats"
                                    class="form-control">

                            </div>





                            <div class="col-md-6">


                                <label>Class</label>


                                <select name="class"
                                    id="class"
                                    class="form-select">


                                    <option>Economy</option>

                                    <option>Business</option>

                                    <option>First Class</option>


                                </select>


                            </div>





                            <div class="col-md-6">


                                <label>Status</label>


                                <select name="status"
                                    id="status"
                                    class="form-select">


                                    <option>Scheduled</option>

                                    <option>Delayed</option>

                                    <option>Cancelled</option>

                                    <option>Completed</option>


                                </select>


                            </div>



                        </div>


                    </div>





                    <div class="modal-footer">


                        <button
                            name="save_flight"
                            class="btn btn-primary">

                            Save Flight

                        </button>


                    </div>



                </form>


            </div>


        </div>


    </div>









    <script>
        function editFlight(data) {


            document.getElementById("flight_id").value = data.id;

            document.getElementById("airline_id").value = data.airline_id;

            document.getElementById("aircraft_id").value = data.aircraft_id;

            document.getElementById("departure_airport_id").value = data.departure_airport_id;

            document.getElementById("arrival_airport_id").value = data.arrival_airport_id;

            document.getElementById("flight_number").value = data.flight_number;

            document.getElementById("departure_time").value = data.departure_time.replace(" ", "T");

            document.getElementById("arrival_time").value = data.arrival_time.replace(" ", "T");

            document.getElementById("duration").value = data.duration;

            document.getElementById("price").value = data.price;

            document.getElementById("available_seats").value = data.available_seats;

            document.getElementById("class").value = data.class;

            document.getElementById("status").value = data.status;



            var modal = new bootstrap.Modal(document.getElementById('flightModal'));

            modal.show();


        }
    </script>





    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>


</body>

</html>
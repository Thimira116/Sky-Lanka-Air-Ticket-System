<?php

session_start();

include "../config/database.php";


// ADMIN LOGIN CHECK

if (!isset($_SESSION['admin_id'])) {

    header("Location:login.php");
    exit();

}



// DELETE AIRPORT

if (isset($_GET['delete'])) {


    $id = $_GET['delete'];


    $stmt = $conn->prepare("
        DELETE FROM airports
        WHERE id=?
    ");


    $stmt->execute([$id]);


    $_SESSION['success'] = "Airport deleted successfully";


    header("Location:airports.php");
    exit();

}





// ADD / UPDATE AIRPORT

if (isset($_POST['save_airport'])) {


    $id = $_POST['id'] ?? "";

    $name = $_POST['name'];
    $code = $_POST['code'];
    $city = $_POST['city'];
    $country = $_POST['country'];
    $status = $_POST['status'];





    // UPDATE AIRPORT

    if (!empty($id)) {


        $stmt = $conn->prepare("

        UPDATE airports SET

        name=?,
        code=?,
        city=?,
        country=?,
        status=?

        WHERE id=?

        ");



        $stmt->execute([

            $name,
            $code,
            $city,
            $country,
            $status,
            $id

        ]);



        $_SESSION['success'] = "Airport updated successfully";



    }




    // ADD AIRPORT

    else {


        $stmt = $conn->prepare("

        INSERT INTO airports

        (
        name,
        code,
        city,
        country,
        status
        )

        VALUES

        (?,?,?,?,?)

        ");



        $stmt->execute([

            $name,
            $code,
            $city,
            $country,
            $status

        ]);



        $_SESSION['success'] = "Airport added successfully";


    }





    header("Location:airports.php");
    exit();

}







// EDIT DATA

$edit_airport = null;



if (isset($_GET['edit'])) {


    $stmt = $conn->prepare("

    SELECT *

    FROM airports

    WHERE id=?

    ");



    $stmt->execute([

        $_GET['edit']

    ]);



    $edit_airport = $stmt->fetch(PDO::FETCH_ASSOC);


}









// DASHBOARD COUNTS



$total_airports = $conn->query("

SELECT COUNT(*)

FROM airports

")->fetchColumn();






$total_countries = $conn->query("

SELECT COUNT(DISTINCT country)

FROM airports

")->fetchColumn();






$total_cities = $conn->query("

SELECT COUNT(DISTINCT city)

FROM airports

")->fetchColumn();







$active_airports = $conn->query("

SELECT COUNT(*)

FROM airports

WHERE status='Active'

")->fetchColumn();






$inactive_airports = $conn->query("

SELECT COUNT(*)

FROM airports

WHERE status='Inactive'

")->fetchColumn();









// SEARCH


$search = $_GET['search'] ?? "";



$sql = "

SELECT *

FROM airports

WHERE 1

";



$params = [];





if ($search != "") {


    $sql .= "

    AND

    (

    name LIKE ?

    OR code LIKE ?

    OR city LIKE ?

    OR country LIKE ?

    )

    ";



    $key = "%" . $search . "%";



    $params[] = $key;
    $params[] = $key;
    $params[] = $key;
    $params[] = $key;


}





$sql .= "

ORDER BY id DESC

";





$stmt = $conn->prepare($sql);



$stmt->execute($params);





$airports = $stmt->fetchAll(PDO::FETCH_ASSOC);



?>
<!DOCTYPE html>
<html>

<head>

    <title>
        Manage Airports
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

            border: none;

        }



        .card-box {

            padding: 25px;

            color: white;

            border-radius: 15px;

        }



        .blue {

            background: #2563eb;

        }



        .green {

            background: #16a34a;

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

            <i class="fa-solid fa-building"></i>

            Manage Airports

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









        <!-- ==========================
AIRPORT STATISTICS
=========================== -->


        <div class="row g-4 mb-4">



            <div class="col-md-4">


                <div class="card-box blue">


                    <h6>
                        Total Airports
                    </h6>


                    <h2>
                        <?= $total_airports ?>
                    </h2>


                    <i class="fa-solid fa-plane-departure fa-2x"></i>


                </div>


            </div>









            <!-- ==========================
SEARCH FILTER
=========================== -->


            <div class="table-card mb-4">



                <form method="GET" class="row g-3">



                    <div class="col-md-5">


                        <input

                            type="text"

                            name="search"

                            class="form-control"

                            placeholder="Search airport / code / city / country"

                            value="<?= htmlspecialchars($search) ?>">


                    </div>







                    <div class="col-md-2">


                        <button class="btn btn-primary w-100">


                            <i class="fa fa-search"></i>

                            Search


                        </button>


                    </div>








                    <div class="col-md-2">


                        <a href="airports.php"

                            class="btn btn-secondary w-100">


                            Reset


                        </a>


                    </div>





                </form>



            </div>














            <!-- ==========================
AIRPORT LIST
=========================== -->



            <div class="table-card">



                <div class="d-flex justify-content-between mb-3">


                    <h4>

                        Airport List

                    </h4>




                    <button

                        class="btn btn-success"

                        data-bs-toggle="modal"

                        data-bs-target="#airportModal">


                        <i class="fa fa-plus"></i>


                        Add Airport


                    </button>



                </div>









                <table class="table table-striped table-hover">



                    <thead>


                        <tr>


                            <th>ID</th>

                            <th>Name</th>

                            <th>Code</th>

                            <th>City</th>

                            <th>Country</th>

                            <th>Status</th>

                            <th>Created</th>

                            <th>Action</th>


                        </tr>



                    </thead>





                    <tbody>



                        <?php foreach ($airports as $airport) { ?>



                            <tr>



                                <td>

                                    <?= $airport['id'] ?>

                                </td>




                                <td>

                                    <strong>

                                        <?= $airport['name'] ?>

                                    </strong>


                                </td>






                                <td>


                                    <span class="badge bg-dark">


                                        <?= $airport['code'] ?>


                                    </span>


                                </td>








                                <td>

                                    <?= $airport['city'] ?>

                                </td>







                                <td>

                                    <?= $airport['country'] ?>

                                </td>








                                <td>


                                    <?php


                                    $badge = "success";


                                    if ($airport['status'] == "Inactive") {

                                        $badge = "danger";
                                    }


                                    ?>



                                    <span class="badge bg-<?= $badge ?>">


                                        <?= $airport['status'] ?>


                                    </span>


                                </td>








                                <td>

                                    <?= $airport['created_at'] ?>


                                </td>









                                <td>


                                    <button

                                        class="btn btn-warning btn-sm"

                                        onclick='editAirport(<?= json_encode($airport) ?>)'>


                                        <i class="fa fa-edit"></i>


                                    </button>








                                    <a

                                        href="airports.php?delete=<?= $airport['id'] ?>"

                                        onclick="return confirm('Delete this airport?')"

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

        <!-- ==========================
ADD / EDIT AIRPORT MODAL
=========================== -->


        <div class="modal fade" id="airportModal">


            <div class="modal-dialog">


                <div class="modal-content">



                    <form method="POST">



                        <div class="modal-header">


                            <h5 class="modal-title">

                                Add Airport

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

                                name="id"

                                id="airport_id">





                            <div class="mb-3">


                                <label class="form-label">

                                    Airport Name

                                </label>



                                <input

                                    type="text"

                                    name="name"

                                    id="airport_name"

                                    class="form-control"

                                    placeholder="Enter airport name"

                                    required>


                            </div>







                            <div class="mb-3">


                                <label class="form-label">

                                    Airport Code

                                </label>



                                <input

                                    type="text"

                                    name="code"

                                    id="airport_code"

                                    class="form-control"

                                    placeholder="Example: CMB"

                                    maxlength="5"

                                    required>


                            </div>








                            <div class="row">



                                <div class="col-md-6">


                                    <label class="form-label">

                                        City

                                    </label>



                                    <input

                                        type="text"

                                        name="city"

                                        id="airport_city"

                                        class="form-control"

                                        required>



                                </div>







                                <div class="col-md-6">


                                    <label class="form-label">

                                        Country

                                    </label>



                                    <input

                                        type="text"

                                        name="country"

                                        id="airport_country"

                                        class="form-control"

                                        required>



                                </div>



                            </div>










                            <div class="mt-3">


                                <label class="form-label">

                                    Status

                                </label>



                                <select

                                    name="status"

                                    id="airport_status"

                                    class="form-select">



                                    <option value="Active">

                                        Active

                                    </option>



                                    <option value="Inactive">

                                        Inactive

                                    </option>



                                </select>



                            </div>








                        </div>









                        <div class="modal-footer">



                            <button

                                type="button"

                                class="btn btn-secondary"

                                data-bs-dismiss="modal">

                                Close

                            </button>







                            <button

                                name="save_airport"

                                class="btn btn-primary">


                                <i class="fa fa-save"></i>

                                Save Airport


                            </button>





                        </div>






                    </form>




                </div>


            </div>


        </div>












        <script>
            // ==========================
            // EDIT AIRPORT
            // ==========================


            function editAirport(data) {



                document.getElementById("airport_id").value = data.id;


                document.getElementById("airport_name").value = data.name;


                document.getElementById("airport_code").value = data.code;


                document.getElementById("airport_city").value = data.city;


                document.getElementById("airport_country").value = data.country;


                document.getElementById("airport_status").value = data.status;





                document.querySelector(".modal-title").innerHTML = "Edit Airport";





                let modal = new bootstrap.Modal(

                    document.getElementById("airportModal")

                );



                modal.show();



            }
        </script>








        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>




</body>


</html>
<?php

session_start();

include "../config/database.php";


// =====================================
// ADMIN LOGIN CHECK
// =====================================

if (!isset($_SESSION['admin_id'])) {

    header("Location: login.php");
    exit();
}



// =====================================
// CREATE UPLOAD DIRECTORY
// =====================================

$upload_dir = "uploads/airlines/";

if (!is_dir($upload_dir)) {

    mkdir($upload_dir, 0777, true);
}




// =====================================
// DELETE AIRLINE
// =====================================

if (isset($_GET['delete'])) {


    $id = $_GET['delete'];



    // Get old logo

    $stmt = $conn->prepare("
        SELECT logo
        FROM airlines
        WHERE id=?
    ");

    $stmt->execute([$id]);

    $airline = $stmt->fetch(PDO::FETCH_ASSOC);



    if ($airline && !empty($airline['logo'])) {


        $file = $upload_dir . $airline['logo'];


        if (file_exists($file)) {

            unlink($file);
        }
    }




    $delete = $conn->prepare("
        DELETE FROM airlines
        WHERE id=?
    ");


    $delete->execute([$id]);



    $_SESSION['success'] = "Airline deleted successfully";


    header("Location: airlines.php");

    exit();
}





// =====================================
// ADD / UPDATE AIRLINE
// =====================================


if (isset($_POST['save_airline'])) {


    $id = $_POST['id'] ?? '';

    $name = $_POST['name'];

    $code = $_POST['code'];

    $country = $_POST['country'];

    $status = $_POST['status'];



    $logo = "";



    // ===============================
    // IMAGE UPLOAD
    // ===============================


    if (!empty($_FILES['logo']['name'])) {


        $filename = time() . "_" . $_FILES['logo']['name'];


        $target = $upload_dir . $filename;



        move_uploaded_file(
            $_FILES['logo']['tmp_name'],
            $target
        );


        $logo = $filename;
    }







    // ===============================
    // UPDATE
    // ===============================


    if (!empty($id)) {



        // Get old logo

        $old = $conn->prepare("
            SELECT logo
            FROM airlines
            WHERE id=?
        ");

        $old->execute([$id]);

        $old_logo = $old->fetchColumn();




        if ($logo != "") {



            if (!empty($old_logo) && file_exists($upload_dir . $old_logo)) {

                unlink($upload_dir . $old_logo);
            }



            $sql = "

            UPDATE airlines SET

            name=?,
            code=?,
            country=?,
            logo=?,
            status=?

            WHERE id=?

            ";



            $data = [

                $name,
                $code,
                $country,
                $logo,
                $status,
                $id

            ];
        } else {


            $sql = "

            UPDATE airlines SET

            name=?,
            code=?,
            country=?,
            status=?

            WHERE id=?

            ";



            $data = [

                $name,
                $code,
                $country,
                $status,
                $id

            ];
        }
    }





    // ===============================
    // INSERT
    // ===============================


    else {


        $sql = "

        INSERT INTO airlines

        (

        name,
        code,
        country,
        logo,
        status

        )

        VALUES

        (?,?,?,?,?)

        ";



        $data = [

            $name,
            $code,
            $country,
            $logo,
            $status

        ];
    }






    $stmt = $conn->prepare($sql);

    $stmt->execute($data);



    $_SESSION['success'] = "Airline saved successfully";


    header("Location: airlines.php");

    exit();
}








// =====================================
// EDIT DATA
// =====================================


$edit_airline = null;



if (isset($_GET['edit'])) {


    $stmt = $conn->prepare("

        SELECT *

        FROM airlines

        WHERE id=?

    ");



    $stmt->execute([

        $_GET['edit']

    ]);



    $edit_airline = $stmt->fetch(PDO::FETCH_ASSOC);
}








// =====================================
// DASHBOARD COUNTS
// =====================================



$total_airlines = $conn->query("

SELECT COUNT(*)

FROM airlines

")->fetchColumn();






$active_airlines = $conn->query("

SELECT COUNT(*)

FROM airlines

WHERE status='Active'

")->fetchColumn();






$inactive_airlines = $conn->query("

SELECT COUNT(*)

FROM airlines

WHERE status='Inactive'

")->fetchColumn();








$total_flights = $conn->query("

SELECT COUNT(*)

FROM flights

")->fetchColumn();









// =====================================
// SEARCH FILTER
// =====================================


$search = $_GET['search'] ?? '';

$status = $_GET['status'] ?? '';

$country = $_GET['country'] ?? '';





$sql = "

SELECT *

FROM airlines

WHERE 1

";



$params = [];





if ($search != "") {


    $sql .= "

    AND

    (

    name LIKE ?

    OR code LIKE ?

    OR country LIKE ?

    )

    ";


    $key = "%" . $search . "%";


    $params[] = $key;

    $params[] = $key;

    $params[] = $key;
}






if ($status != "") {


    $sql .= "

    AND status=?

    ";


    $params[] = $status;
}






if ($country != "") {


    $sql .= "

    AND country=?

    ";


    $params[] = $country;
}





$sql .= "

ORDER BY id DESC

";






$stmt = $conn->prepare($sql);


$stmt->execute($params);



$airlines = $stmt->fetchAll(PDO::FETCH_ASSOC);






// Countries for filter

$countries = $conn->query("

SELECT DISTINCT country

FROM airlines

ORDER BY country

")->fetchAll(PDO::FETCH_ASSOC);



?>

<!DOCTYPE html>
<html>

<head>

    <title>
        Manage Airlines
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



        .stat-card {

            color: white;

            padding: 25px;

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


        .orange {

            background: #ea580c;

        }



        .logo {

            width: 55px;

            height: 55px;

            object-fit: contain;

            border-radius: 10px;

            background: #eee;

            padding: 5px;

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

            Manage Airlines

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
 DASHBOARD CARDS
=========================== -->



        <div class="row g-4 mb-4">



            <div class="col-md-3">


                <div class="stat-card blue">


                    <h6>

                        Total Airlines

                    </h6>


                    <h2>

                        <?= $total_airlines ?>

                    </h2>


                    <i class="fa-solid fa-plane fa-2x"></i>


                </div>


            </div>







            <div class="col-md-3">


                <div class="stat-card green">


                    <h6>

                        Active Airlines

                    </h6>


                    <h2>

                        <?= $active_airlines ?>

                    </h2>


                    <i class="fa-solid fa-circle-check fa-2x"></i>


                </div>


            </div>







            <div class="col-md-3">


                <div class="stat-card red">


                    <h6>

                        Inactive Airlines

                    </h6>


                    <h2>

                        <?= $inactive_airlines ?>

                    </h2>


                    <i class="fa-solid fa-ban fa-2x"></i>


                </div>


            </div>







            <div class="col-md-3">


                <div class="stat-card orange">


                    <h6>

                        Total Flights

                    </h6>


                    <h2>

                        <?= $total_flights ?>

                    </h2>


                    <i class="fa-solid fa-plane-departure fa-2x"></i>


                </div>


            </div>




        </div>









        <!-- ==========================
 SEARCH FILTER
=========================== -->



        <div class="table-card mb-4">



            <form method="GET" class="row g-3">



                <div class="col-md-4">


                    <input

                        type="text"

                        name="search"

                        class="form-control"

                        placeholder="Search airline name / code / country"

                        value="<?= htmlspecialchars($search) ?>">


                </div>






                <div class="col-md-2">


                    <select name="status" class="form-select">


                        <option value="">

                            All Status

                        </option>



                        <option value="Active"

                            <?= ($status == "Active") ? 'selected' : '' ?>>

                            Active

                        </option>




                        <option value="Inactive"

                            <?= ($status == "Inactive") ? 'selected' : '' ?>>

                            Inactive

                        </option>




                    </select>



                </div>








                <div class="col-md-3">


                    <select name="country" class="form-select">


                        <option value="">

                            All Countries

                        </option>



                        <?php foreach ($countries as $c) { ?>



                            <option value="<?= $c['country'] ?>"

                                <?= ($country == $c['country']) ? 'selected' : '' ?>>


                                <?= $c['country'] ?>


                            </option>



                        <?php } ?>



                    </select>



                </div>








                <div class="col-md-1">


                    <button class="btn btn-primary w-100">


                        <i class="fa fa-search"></i>


                    </button>


                </div>






                <div class="col-md-2">


                    <a href="airlines.php"

                        class="btn btn-secondary w-100">

                        Reset

                    </a>


                </div>






            </form>



        </div>









        <!-- ==========================
 AIRLINE LIST
=========================== -->



        <div class="table-card">





            <div class="d-flex justify-content-between mb-3">



                <h4>

                    Airline List

                </h4>





                <button

                    class="btn btn-success"

                    data-bs-toggle="modal"

                    data-bs-target="#airlineModal">


                    <i class="fa fa-plus"></i>

                    Add Airline


                </button>



            </div>








            <table class="table table-hover table-striped">



                <thead>


                    <tr>


                        <th>ID</th>

                        <th>Logo</th>

                        <th>Name</th>

                        <th>Code</th>

                        <th>Country</th>

                        <th>Status</th>

                        <th>Created</th>

                        <th>Action</th>



                    </tr>


                </thead>






                <tbody>



                    <?php foreach ($airlines as $airline) { ?>



                        <tr>



                            <td>

                                <?= $airline['id'] ?>

                            </td>





                            <td>


                                <?php if (!empty($airline['logo'])) { ?>


                                    <img

                                        src="uploads/airlines/<?= $airline['logo'] ?>"

                                        class="logo">


                                <?php } else { ?>


                                    <i class="fa fa-image fa-2x text-secondary"></i>


                                <?php } ?>



                            </td>







                            <td>


                                <strong>

                                    <?= $airline['name'] ?>

                                </strong>


                            </td>







                            <td>

                                <span class="badge bg-dark">

                                    <?= $airline['code'] ?>

                                </span>


                            </td>







                            <td>

                                <?= $airline['country'] ?>

                            </td>







                            <td>



                                <?php


                                $badge = "secondary";


                                if ($airline['status'] == "Active") {

                                    $badge = "success";
                                } else {

                                    $badge = "danger";
                                }



                                ?>



                                <span class="badge bg-<?= $badge ?>">


                                    <?= $airline['status'] ?>


                                </span>



                            </td>







                            <td>

                                <?= $airline['created_at'] ?>


                            </td>








                            <td>




                                <button

                                    class="btn btn-info btn-sm text-white"

                                    onclick='viewAirline(<?= json_encode($airline) ?>)'>


                                    <i class="fa fa-eye"></i>


                                </button>







                                <button

                                    class="btn btn-warning btn-sm"

                                    onclick='editAirline(<?= json_encode($airline) ?>)'>


                                    <i class="fa fa-edit"></i>


                                </button>







                                <a

                                    href="airlines.php?delete=<?= $airline['id'] ?>"

                                    onclick="return confirm('Delete this airline?')"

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

    <!-- ==============================
ADD / EDIT AIRLINE MODAL
================================ -->


    <div class="modal fade" id="airlineModal">


        <div class="modal-dialog">


            <div class="modal-content">


                <form method="POST" enctype="multipart/form-data">



                    <div class="modal-header">


                        <h5 class="modal-title" id="modalTitle">

                            Add Airline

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
                            id="airline_id">





                        <div class="mb-3">


                            <label class="form-label">

                                Airline Name

                            </label>


                            <input

                                type="text"

                                name="name"

                                id="airline_name"

                                class="form-control"

                                required>


                        </div>






                        <div class="row">



                            <div class="col-md-6 mb-3">


                                <label>

                                    Airline Code

                                </label>


                                <input

                                    type="text"

                                    name="code"

                                    id="airline_code"

                                    class="form-control"

                                    placeholder="Example: UL"

                                    required>


                            </div>






                            <div class="col-md-6 mb-3">


                                <label>

                                    Country

                                </label>


                                <input

                                    type="text"

                                    name="country"

                                    id="airline_country"

                                    class="form-control"

                                    required>


                            </div>



                        </div>








                        <div class="mb-3">


                            <label>

                                Airline Logo

                            </label>


                            <input

                                type="file"

                                name="logo"

                                class="form-control"

                                accept="image/*"

                                onchange="previewLogo(event)">


                            <br>


                            <img

                                id="logoPreview"

                                src=""

                                width="100"

                                style="display:none"

                                class="rounded border p-2">


                        </div>







                        <div class="mb-3">


                            <label>

                                Status

                            </label>


                            <select

                                name="status"

                                id="airline_status"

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

                            type="submit"

                            name="save_airline"

                            class="btn btn-primary">


                            Save Airline


                        </button>



                    </div>





                </form>


            </div>


        </div>


    </div>









    <!-- ==============================
VIEW AIRLINE MODAL
================================ -->


    <div class="modal fade" id="viewModal">


        <div class="modal-dialog">


            <div class="modal-content">



                <div class="modal-header">


                    <h5 class="modal-title">

                        Airline Details

                    </h5>


                    <button

                        class="btn-close"

                        data-bs-dismiss="modal">

                    </button>


                </div>





                <div class="modal-body">



                    <div class="text-center mb-3">


                        <img

                            id="viewLogo"

                            width="120"

                            class="rounded border p-2">


                    </div>







                    <table class="table">


                        <tr>

                            <th>Name</th>

                            <td id="viewName"></td>

                        </tr>



                        <tr>

                            <th>Code</th>

                            <td id="viewCode"></td>

                        </tr>



                        <tr>

                            <th>Country</th>

                            <td id="viewCountry"></td>

                        </tr>



                        <tr>

                            <th>Status</th>

                            <td id="viewStatus"></td>

                        </tr>



                        <tr>

                            <th>Created</th>

                            <td id="viewCreated"></td>

                        </tr>



                    </table>



                </div>




            </div>


        </div>


    </div>









    <script>
        // ===============================
        // EDIT AIRLINE
        // ===============================


        function editAirline(data) {



            document.getElementById("modalTitle").innerHTML =
                "Edit Airline";



            document.getElementById("airline_id").value = data.id;


            document.getElementById("airline_name").value = data.name;


            document.getElementById("airline_code").value = data.code;


            document.getElementById("airline_country").value = data.country;


            document.getElementById("airline_status").value = data.status;




            if (data.logo) {


                document.getElementById("logoPreview").src =
                    "uploads/airlines/" + data.logo;


                document.getElementById("logoPreview").style.display = "block";


            } else {


                document.getElementById("logoPreview").style.display = "none";


            }




            var modal = new bootstrap.Modal(

                document.getElementById('airlineModal')

            );


            modal.show();


        }








        // ===============================
        // VIEW AIRLINE
        // ===============================


        function viewAirline(data) {



            document.getElementById("viewName").innerHTML = data.name;


            document.getElementById("viewCode").innerHTML = data.code;


            document.getElementById("viewCountry").innerHTML = data.country;


            document.getElementById("viewStatus").innerHTML = data.status;


            document.getElementById("viewCreated").innerHTML = data.created_at;





            if (data.logo) {


                document.getElementById("viewLogo").src =

                    "uploads/airlines/" + data.logo;


            } else {


                document.getElementById("viewLogo").src = "";


            }




            var modal = new bootstrap.Modal(

                document.getElementById('viewModal')

            );


            modal.show();



        }










        // ===============================
        // LOGO PREVIEW
        // ===============================


        function previewLogo(event) {



            let image = document.getElementById("logoPreview");



            image.src = URL.createObjectURL(

                event.target.files[0]

            );



            image.style.display = "block";



        }
    </script>





    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>




</body>

</html>
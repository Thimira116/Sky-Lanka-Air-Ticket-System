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
// DELETE DESTINATION
// ===============================

if (isset($_GET['delete'])) {


    $id = $_GET['delete'];


    // get image before delete

    $stmt = $conn->prepare("
        SELECT image
        FROM destinations
        WHERE id=?
    ");

    $stmt->execute([$id]);

    $destination = $stmt->fetch(PDO::FETCH_ASSOC);



    if ($destination && $destination['image'] != "") {


        $file = "../uploads/destinations/" . $destination['image'];


        if (file_exists($file)) {

            unlink($file);
        }
    }



    $stmt = $conn->prepare("
        DELETE FROM destinations
        WHERE id=?
    ");


    $stmt->execute([$id]);



    $_SESSION['success'] = "Destination deleted successfully";


    header("Location: destinations.php");

    exit();
}





// ===============================
// ADD / UPDATE DESTINATION
// ===============================


if (isset($_POST['save_destination'])) {


    $id = $_POST['id'] ?? "";

    $name = $_POST['name'];

    $city = $_POST['city'];

    $country = $_POST['country'];

    $description = $_POST['description'];

    $price = $_POST['price'];

    $status = $_POST['status'];





    // IMAGE UPLOAD

$image_name="";


if(isset($_FILES['image']) && $_FILES['image']['error']==0){


    $upload_dir="uploads/destinations/";


    // Create folder if not exists

    if(!is_dir($upload_dir)){

        mkdir($upload_dir,0777,true);

    }



    $extension = pathinfo(
        $_FILES['image']['name'],
        PATHINFO_EXTENSION
    );


    $image_name = time().".".$extension;



    $target = $upload_dir.$image_name;



    move_uploaded_file(
        $_FILES['image']['tmp_name'],
        $target
    );


}
    // UPDATE


    if (!empty($id)) {



        if ($image_name != "") {


            $sql = "

            UPDATE destinations SET

            name=?,
            city=?,
            country=?,
            image=?,
            description=?,
            price=?,
            status=?

            WHERE id=?

            ";


            $data = [

                $name,
                $city,
                $country,
                $image_name,
                $description,
                $price,
                $status,
                $id

            ];
        } else {


            $sql = "

            UPDATE destinations SET

            name=?,
            city=?,
            country=?,
            description=?,
            price=?,
            status=?

            WHERE id=?

            ";



            $data = [

                $name,
                $city,
                $country,
                $description,
                $price,
                $status,
                $id

            ];
        }
    }



    // INSERT


    else {



        $sql = "

        INSERT INTO destinations

        (

        name,
        city,
        country,
        image,
        description,
        price,
        status

        )

        VALUES

        (?,?,?,?,?,?,?)

        ";



        $data = [

            $name,
            $city,
            $country,
            $image_name,
            $description,
            $price,
            $status

        ];
    }





    $stmt = $conn->prepare($sql);

    $stmt->execute($data);



    $_SESSION['success'] = "Destination saved successfully";


    header("Location: destinations.php");

    exit();
}







// ===============================
// GET EDIT DATA
// ===============================


$edit_destination = null;



if (isset($_GET['edit'])) {


    $stmt = $conn->prepare("

        SELECT *

        FROM destinations

        WHERE id=?

    ");


    $stmt->execute([

        $_GET['edit']

    ]);



    $edit_destination = $stmt->fetch(PDO::FETCH_ASSOC);
}








// ===============================
// DASHBOARD COUNTS
// ===============================



$total_destinations = $conn->query("

SELECT COUNT(*)

FROM destinations

")->fetchColumn();





$active_destinations = $conn->query("

SELECT COUNT(*)

FROM destinations

WHERE status='Active'

")->fetchColumn();





$inactive_destinations = $conn->query("

SELECT COUNT(*)

FROM destinations

WHERE status='Inactive'

")->fetchColumn();





$total_countries = $conn->query("

SELECT COUNT(DISTINCT country)

FROM destinations

")->fetchColumn();









// ===============================
// SEARCH AND FILTER
// ===============================


$search = $_GET['search'] ?? "";

$status_filter = $_GET['status'] ?? "";





$sql = "

SELECT *

FROM destinations

WHERE 1

";



$params = [];





// SEARCH


if ($search != "") {



    $sql .= "

AND

(

name LIKE ?

OR city LIKE ?

OR country LIKE ?

)

";



    $key = "%" . $search . "%";



    $params[] = $key;

    $params[] = $key;

    $params[] = $key;
}





// STATUS FILTER


if ($status_filter != "") {



    $sql .= "

AND status=?

";


    $params[] = $status_filter;
}






$sql .= "

ORDER BY id DESC

";





$stmt = $conn->prepare($sql);


$stmt->execute($params);



$destinations = $stmt->fetchAll(PDO::FETCH_ASSOC);



?>



<!DOCTYPE html>

<html>

<head>


    <title>
        Manage Destinations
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
    </style>


</head>



<body>



    <?php include "includes/sidebar.php"; ?>



    <div class="content">


        <h2 class="mb-4">


            <i class="fa-solid fa-location-dot"></i>


            Manage Destinations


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







        <!-- DASHBOARD CARDS -->


        <div class="row mb-4">



            <div class="col-md-3">


                <div class="card p-3 shadow">


                    <h6>Total Destinations</h6>


                    <h2>

                        <?= $total_destinations ?>

                    </h2>


                </div>


            </div>






            <div class="col-md-3">


                <div class="card p-3 shadow">


                    <h6>Active</h6>


                    <h2 class="text-success">

                        <?= $active_destinations ?>

                    </h2>


                </div>


            </div>





            <div class="col-md-3">


                <div class="card p-3 shadow">


                    <h6>Inactive</h6>


                    <h2 class="text-danger">

                        <?= $inactive_destinations ?>

                    </h2>


                </div>


            </div>






            <div class="col-md-3">


                <div class="card p-3 shadow">


                    <h6>Countries</h6>


                    <h2>

                        <?= $total_countries ?>

                    </h2>


                </div>


            </div>




        </div>






        <!-- SEARCH -->


        <div class="card p-4 mb-4">



            <form method="GET" class="row g-3">



                <div class="col-md-5">


                    <input

                        type="text"

                        name="search"

                        class="form-control"

                        placeholder="Search destination / country"

                        value="<?= htmlspecialchars($search) ?>">


                </div>





                <div class="col-md-3">


                    <select name="status" class="form-select">


                        <option value="">
                            All Status
                        </option>



                        <option value="Active"
                            <?= ($status_filter == "Active") ? 'selected' : '' ?>>

                            Active

                        </option>



                        <option value="Inactive"
                            <?= ($status_filter == "Inactive") ? 'selected' : '' ?>>

                            Inactive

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


                    <a href="destinations.php"

                        class="btn btn-secondary w-100">


                        Reset


                    </a>


                </div>





            </form>



        </div>

        <!-- ===============================
                DESTINATION LIST
            ================================ -->


        <div class="card p-4 shadow">


            <div class="d-flex justify-content-between mb-3">


                <h4>

                    Destination List

                </h4>



                <button class="btn btn-success"

                    data-bs-toggle="modal"

                    data-bs-target="#destinationModal">


                    <i class="fa fa-plus"></i>

                    Add Destination


                </button>


            </div>

            <div class="table-responsive">


                <table class="table table-striped table-hover">


                    <thead>


                        <tr>


                            <th>ID</th>

                            <th>Image</th>

                            <th>Name</th>

                            <th>Location</th>

                            <th>Price</th>

                            <th>Status</th>

                            <th>Action</th>


                        </tr>


                    </thead>




                    <tbody>



                        <?php foreach ($destinations as $destination) { ?>


                            <tr>



                                <td>

                                    <?= $destination['id'] ?>

                                </td>





                                <td>



                                    <?php if ($destination['image'] != "") { ?>


                                        <img

                                            src="uploads/destinations/<?= $destination['image'] ?>"

                                            width="90"

                                            height="60"

                                            class="rounded">


                                    <?php } else { ?>


                                        <span class="text-muted">

                                            No Image

                                        </span>


                                    <?php } ?>



                                </td>







                                <td>


                                    <strong>

                                        <?= $destination['name'] ?>

                                    </strong>


                                </td>







                                <td>


                                    <?= $destination['city'] ?>


                                    <br>


                                    <small class="text-muted">

                                        <?= $destination['country'] ?>

                                    </small>



                                </td>







                                <td>


                                    Rs <?= number_format($destination['price']) ?>


                                </td>







                                <td>



                                    <?php


                                    $badge = "secondary";


                                    if ($destination['status'] == "Active") {

                                        $badge = "success";
                                    } elseif ($destination['status'] == "Inactive") {

                                        $badge = "danger";
                                    }


                                    ?>



                                    <span class="badge bg-<?= $badge ?>">


                                        <?= $destination['status'] ?>


                                    </span>


                                </td>









                                <td>



                                    <button


                                        class="btn btn-warning btn-sm"


                                        onclick='editDestination(<?= json_encode($destination) ?>)'>



                                        <i class="fa fa-edit"></i>


                                    </button>







                                    <a href="destinations.php?delete=<?= $destination['id'] ?>"



                                        onclick="return confirm('Delete this destination?')"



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










        <!-- ===================================
ADD / EDIT DESTINATION MODAL
==================================== -->



        <div class="modal fade" id="destinationModal">



            <div class="modal-dialog modal-lg">



                <div class="modal-content">





                    <form method="POST"

                        enctype="multipart/form-data">





                        <div class="modal-header">



                            <h5 class="modal-title">


                                Add Destination


                            </h5>



                            <button type="button"

                                class="btn-close"

                                data-bs-dismiss="modal">


                            </button>


                        </div>


                        <div class="modal-body">



                            <input type="hidden"

                                name="id"

                                id="destination_id">

                            <div class="row g-3">

                                <div class="col-md-6">


                                    <label>

                                        Destination Name

                                    </label>


                                    <input

                                        type="text"

                                        name="name"

                                        id="name"

                                        class="form-control"

                                        required>


                                </div>

                                <div class="col-md-6">


                                    <label>

                                        City

                                    </label>


                                    <input

                                        type="text"

                                        name="city"

                                        id="city"

                                        class="form-control">


                                </div>

                                <div class="col-md-6">


                                    <label>

                                        Country

                                    </label>


                                    <input

                                        type="text"

                                        name="country"

                                        id="country"

                                        class="form-control"

                                        required>


                                </div>

                                <div class="col-md-6">


                                    <label>

                                        Price

                                    </label>


                                    <input

                                        type="number"

                                        name="price"

                                        id="price"

                                        class="form-control"

                                        required>


                                </div>

                                <div class="col-md-12">


                                    <label>

                                        Description

                                    </label>


                                    <textarea

                                        name="description"

                                        id="description"

                                        class="form-control"

                                        rows="4">


                                    </textarea>


                                </div>

                                <div class="col-md-6">


                                    <label>

                                        Destination Image

                                    </label>


                                    <input

                                        type="file"

                                        name="image"

                                        class="form-control">


                                </div>

                                <div class="col-md-6">


                                    <label>

                                        Status

                                    </label>



                                    <select

                                        name="status"

                                        id="status"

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
                        </div>
                        
                        <div class="modal-footer">





                            <button

                                type="submit"

                                name="save_destination"

                                class="btn btn-primary">



                                Save Destination



                            </button>






                        </div>







                    </form>





                </div>



            </div>



        </div>














        <script>
            // ===============================
            // EDIT DESTINATION
            // ===============================



            function editDestination(data) {



                document.getElementById("destination_id").value = data.id;



                document.getElementById("name").value = data.name;



                document.getElementById("city").value = data.city;



                document.getElementById("country").value = data.country;



                document.getElementById("description").value = data.description;



                document.getElementById("price").value = data.price;



                document.getElementById("status").value = data.status;





                document.querySelector(".modal-title").innerHTML = "Edit Destination";



                var modal = new bootstrap.Modal(

                    document.getElementById('destinationModal')

                );
                modal.show();
            }
        </script>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>
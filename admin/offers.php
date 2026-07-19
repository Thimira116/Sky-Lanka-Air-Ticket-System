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
// DELETE OFFER
// ===============================


if (isset($_GET['delete'])) {


    $id = $_GET['delete'];



    // get image before delete

    $stmt = $conn->prepare("

        SELECT image

        FROM offers

        WHERE id=?

    ");


    $stmt->execute([$id]);


    $offer = $stmt->fetch(PDO::FETCH_ASSOC);




    if ($offer && $offer['image'] != "") {


        $file = "../uploads/offers/" . $offer['image'];



        if (file_exists($file)) {


            unlink($file);
        }
    }






    $stmt = $conn->prepare("

        DELETE FROM offers

        WHERE id=?

    ");


    $stmt->execute([$id]);



    $_SESSION['success'] = "Offer deleted successfully";



    header("Location: offers.php");

    exit();
}









// ===============================
// ADD / UPDATE OFFER
// ===============================



if (isset($_POST['save_offer'])) {



    $id = $_POST['id'] ?? "";



    $title = $_POST['title'];

    $description = $_POST['description'];

    $discount = $_POST['discount'];

    $start_date = $_POST['start_date'];

    $end_date = $_POST['end_date'];

    $status = $_POST['status'];





    // IMAGE UPLOAD


    $image_name = "";



    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {



        $upload_dir = "../uploads/offers/";



        if (!is_dir($upload_dir)) {


            mkdir($upload_dir, 0777, true);
        }





        $extension = pathinfo(

            $_FILES['image']['name'],

            PATHINFO_EXTENSION

        );




        $image_name = time() . "." . $extension;





        $target = $upload_dir . $image_name;





        move_uploaded_file(

            $_FILES['image']['tmp_name'],

            $target

        );
    }








    // UPDATE OFFER


    if (!empty($id)) {





        if ($image_name != "") {



            $sql = "


            UPDATE offers SET


            title=?,

            description=?,

            discount=?,

            start_date=?,

            end_date=?,

            image=?,

            status=?


            WHERE id=?


            ";



            $data = [


                $title,

                $description,

                $discount,

                $start_date,

                $end_date,

                $image_name,

                $status,

                $id


            ];
        } else {



            $sql = "


            UPDATE offers SET


            title=?,

            description=?,

            discount=?,

            start_date=?,

            end_date=?,

            status=?


            WHERE id=?


            ";





            $data = [


                $title,

                $description,

                $discount,

                $start_date,

                $end_date,

                $status,

                $id


            ];
        }
    }





    // INSERT OFFER


    else {



        $sql = "


        INSERT INTO offers


        (


        title,

        description,

        discount,

        start_date,

        end_date,

        image,

        status


        )


        VALUES

        (?,?,?,?,?,?,?)


        ";





        $data = [


            $title,

            $description,

            $discount,

            $start_date,

            $end_date,

            $image_name,

            $status


        ];
    }






    $stmt = $conn->prepare($sql);


    $stmt->execute($data);




    $_SESSION['success'] = "Offer saved successfully";



    header("Location: offers.php");

    exit();
}









// ===============================
// GET EDIT DATA
// ===============================



$edit_offer = null;



if (isset($_GET['edit'])) {



    $stmt = $conn->prepare("


        SELECT *

        FROM offers

        WHERE id=?


    ");



    $stmt->execute([

        $_GET['edit']

    ]);



    $edit_offer = $stmt->fetch(PDO::FETCH_ASSOC);
}









// ===============================
// AUTO STATUS UPDATE
// ===============================


$today = date("Y-m-d");



// expired


$conn->query("


UPDATE offers

SET status='Expired'

WHERE end_date < '$today'


");




// upcoming


$conn->query("


UPDATE offers

SET status='Upcoming'

WHERE start_date > '$today'


");




// active


$conn->query("


UPDATE offers

SET status='Active'

WHERE start_date <= '$today'

AND end_date >= '$today'


");











// ===============================
// DASHBOARD COUNTS
// ===============================



$total_offers = $conn->query("


SELECT COUNT(*)

FROM offers


")->fetchColumn();





$active_offers = $conn->query("


SELECT COUNT(*)

FROM offers

WHERE status='Active'


")->fetchColumn();





$expired_offers = $conn->query("


SELECT COUNT(*)

FROM offers

WHERE status='Expired'


")->fetchColumn();





$upcoming_offers = $conn->query("


SELECT COUNT(*)

FROM offers

WHERE status='Upcoming'


")->fetchColumn();












// ===============================
// SEARCH AND FILTER
// ===============================


$search = $_GET['search'] ?? "";

$status_filter = $_GET['status'] ?? "";





$sql = "


SELECT *

FROM offers

WHERE 1


";



$params = [];





// SEARCH


if ($search != "") {



    $sql .= "


AND

(

title LIKE ?

OR description LIKE ?

)


";



    $key = "%" . $search . "%";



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



$offers = $stmt->fetchAll(PDO::FETCH_ASSOC);



?>






<!DOCTYPE html>

<html>

<head>


    <title>
        Manage Offers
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


            <i class="fa-solid fa-tags"></i>


            Manage Offers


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


                <div class="card shadow p-3">


                    <h6>Total Offers</h6>


                    <h2>

                        <?= $total_offers ?>

                    </h2>


                </div>


            </div>







            <div class="col-md-3">


                <div class="card shadow p-3">


                    <h6>Active</h6>


                    <h2 class="text-success">

                        <?= $active_offers ?>

                    </h2>


                </div>


            </div>







            <div class="col-md-3">


                <div class="card shadow p-3">


                    <h6>Expired</h6>


                    <h2 class="text-danger">

                        <?= $expired_offers ?>

                    </h2>


                </div>


            </div>







            <div class="col-md-3">


                <div class="card shadow p-3">


                    <h6>Upcoming</h6>


                    <h2 class="text-primary">

                        <?= $upcoming_offers ?>

                    </h2>


                </div>


            </div>





        </div>









        <!-- SEARCH -->


        <div class="card shadow p-4 mb-4">



            <form method="GET" class="row g-3">



                <div class="col-md-5">


                    <input

                        type="text"

                        name="search"

                        class="form-control"

                        placeholder="Search offer"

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





                        <option value="Expired"
                            <?= ($status_filter == "Expired") ? 'selected' : '' ?>>

                            Expired

                        </option>





                        <option value="Upcoming"
                            <?= ($status_filter == "Upcoming") ? 'selected' : '' ?>>

                            Upcoming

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


                    <a href="offers.php"

                        class="btn btn-secondary w-100">


                        Reset


                    </a>


                </div>






            </form>


        </div>

        <!-- ===============================
OFFER LIST
================================ -->


        <div class="card shadow p-4">


            <div class="d-flex justify-content-between mb-3">


                <h4>

                    Offer List

                </h4>



                <button class="btn btn-success"

                    data-bs-toggle="modal"

                    data-bs-target="#offerModal">


                    <i class="fa fa-plus"></i>

                    Add Offer


                </button>


            </div>






            <div class="table-responsive">


                <table class="table table-striped table-hover">


                    <thead>


                        <tr>


                            <th>ID</th>

                            <th>Image</th>

                            <th>Title</th>

                            <th>Discount</th>

                            <th>Start Date</th>

                            <th>End Date</th>

                            <th>Status</th>

                            <th>Action</th>


                        </tr>


                    </thead>






                    <tbody>



                        <?php foreach ($offers as $offer) { ?>



                            <tr>



                                <td>

                                    <?= $offer['id'] ?>

                                </td>
                                <td>
                                    <?php if ($offer['image'] != "") { ?>
                                        <img
                                            src="../uploads/offers/<?= $offer['image'] ?>"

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

                                        <?= $offer['title'] ?>

                                    </strong>


                                    <br>


                                    <small>

                                        <?= $offer['description'] ?>

                                    </small>


                                </td>








                                <td>


                                    <span class="badge bg-info">


                                        <?= $offer['discount'] ?>


                                    </span>


                                </td>







                                <td>

                                    <?= $offer['start_date'] ?>


                                </td>







                                <td>

                                    <?= $offer['end_date'] ?>


                                </td>




                                <td>



                                    <?php


                                    $badge = "secondary";


                                    if ($offer['status'] == "Active") {

                                        $badge = "success";
                                    } elseif ($offer['status'] == "Expired") {

                                        $badge = "danger";
                                    } elseif ($offer['status'] == "Upcoming") {

                                        $badge = "primary";
                                    } elseif ($offer['status'] == "Inactive") {

                                        $badge = "dark";
                                    }


                                    ?>



                                    <span class="badge bg-<?= $badge ?>">


                                        <?= $offer['status'] ?>


                                    </span>



                                </td>

                                <td>

                                    <button

                                        class="btn btn-warning btn-sm"


                                        onclick='editOffer(<?= json_encode($offer) ?>)'>



                                        <i class="fa fa-edit"></i>


                                    </button>
                                    <a href="offers.php?delete=<?= $offer['id'] ?>"

                                        onclick="return confirm('Delete this offer?')"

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
ADD / EDIT OFFER MODAL
================================ -->



        <div class="modal fade" id="offerModal">



            <div class="modal-dialog modal-lg">



                <div class="modal-content">

                    <form method="POST"

                        enctype="multipart/form-data">
                        <div class="modal-header">


                            <h5 class="modal-title">

                                Add Offer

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

                                id="offer_id">
                            <div class="row g-3">
                                <div class="col-md-6">


                                    <label>

                                        Offer Title

                                    </label>


                                    <input

                                        type="text"

                                        name="title"

                                        id="title"

                                        class="form-control"

                                        required>


                                </div>
                                <div class="col-md-6">


                                    <label>

                                        Discount

                                    </label>


                                    <input

                                        type="text"

                                        name="discount"

                                        id="discount"

                                        class="form-control"

                                        placeholder="20%"

                                        required>


                                </div>
                                <div class="col-md-6">


                                    <label>

                                        Start Date

                                    </label>


                                    <input

                                        type="date"

                                        name="start_date"

                                        id="start_date"

                                        class="form-control"

                                        required>


                                </div>
                                <div class="col-md-6">


                                    <label>

                                        End Date

                                    </label>


                                    <input

                                        type="date"

                                        name="end_date"

                                        id="end_date"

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

                                        rows="4"

                                        class="form-control">

</textarea>


                                </div>
                                <div class="col-md-6">


                                    <label>

                                        Offer Image

                                    </label>


                                    <input

                                        type="file"

                                        name="image"

                                        class="form-control"

                                        onchange="previewImage(event)">


                                    <br>


                                    <img

                                        id="preview"

                                        src=""

                                        width="150"

                                        class="rounded d-none">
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



                                        <option value="Upcoming">

                                            Upcoming

                                        </option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="modal-footer">



                            <button

                                type="submit"

                                name="save_offer"

                                class="btn btn-primary">


                                Save Offer
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <script>
            // ===============================
            // EDIT OFFER
            // ===============================


            function editOffer(data) {
                document.getElementById("offer_id").value = data.id;
                document.getElementById("title").value = data.title;
                document.getElementById("discount").value = data.discount;
                document.getElementById("description").value = data.description;
                document.getElementById("start_date").value = data.start_date;
                document.getElementById("end_date").value = data.end_date;
                document.getElementById("status").value = data.status;
                document.querySelector(".modal-title").innerHTML = "Edit Offer";
                let modal = new bootstrap.Modal(

                    document.getElementById("offerModal")

                );



                modal.show();



            }
            // ===============================
            // IMAGE PREVIEW
            // ===============================


            function previewImage(event) {



                let image = document.getElementById("preview");



                image.src = URL.createObjectURL(
                    event.target.files[0]
                );
                image.classList.remove("d-none");
            }
        </script>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
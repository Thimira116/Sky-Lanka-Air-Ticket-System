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
// DELETE MESSAGE
// =================================


if (isset($_GET['delete'])) {


    $id = $_GET['delete'];



    $stmt = $conn->prepare("

        DELETE FROM contact_messages

        WHERE id=?

    ");



    $stmt->execute([$id]);



    $_SESSION['success'] = "Message deleted successfully";



    header("Location: messages.php");

    exit();
}








// =================================
// SEND / UPDATE REPLY
// =================================


if (isset($_POST['send_reply'])) {


    $id = $_POST['message_id'];

    $reply = $_POST['reply'];





    $stmt = $conn->prepare("


        UPDATE contact_messages


        SET reply=?,

        status='Replied'


        WHERE id=?


    ");





    $stmt->execute([

        $reply,

        $id

    ]);






    $_SESSION['success'] = "Reply sent successfully";



    header("Location: messages.php");


    exit();
}









// =================================
// DASHBOARD COUNTS
// =================================



$total_messages = $conn->query("


SELECT COUNT(*)

FROM contact_messages


")->fetchColumn();







$pending_messages = $conn->query("


SELECT COUNT(*)

FROM contact_messages

WHERE status='Pending'


")->fetchColumn();







$replied_messages = $conn->query("


SELECT COUNT(*)

FROM contact_messages

WHERE status='Replied'


")->fetchColumn();







$today_messages = $conn->query("


SELECT COUNT(*)

FROM contact_messages

WHERE DATE(created_at)=CURDATE()


")->fetchColumn();












// =================================
// SEARCH AND FILTER
// =================================



$search = $_GET['search'] ?? "";

$status_filter = $_GET['status'] ?? "";






$sql = "


SELECT


cm.*,


u.name AS user_name,

u.email,

u.phone



FROM contact_messages cm





LEFT JOIN users u

ON cm.user_id=u.id





WHERE 1



";





$params = [];









// SEARCH


if ($search != "") {



    $sql .= "


AND

(

u.name LIKE ?

OR u.email LIKE ?

OR cm.subject LIKE ?

OR cm.message LIKE ?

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


AND cm.status=?


";


    $params[] = $status_filter;
}









$sql .= "


ORDER BY cm.id DESC


";









$stmt = $conn->prepare($sql);



$stmt->execute($params);



$messages = $stmt->fetchAll(PDO::FETCH_ASSOC);



?>





<!DOCTYPE html>

<html>

<head>


    <title>

        Manage Messages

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


            <i class="fa-solid fa-envelope"></i>


            Manage Messages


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









        <!-- ===============================
DASHBOARD CARDS
================================ -->



        <div class="row mb-4">






            <div class="col-md-3">


                <div class="card shadow p-3">


                    <h6>

                        Total Messages

                    </h6>


                    <h2>

                        <?= $total_messages ?>

                    </h2>


                </div>


            </div>








            <div class="col-md-3">


                <div class="card shadow p-3">


                    <h6>

                        Pending

                    </h6>


                    <h2 class="text-warning">


                        <?= $pending_messages ?>

                    </h2>


                </div>


            </div>








            <div class="col-md-3">


                <div class="card shadow p-3">


                    <h6>

                        Replied

                    </h6>


                    <h2 class="text-success">


                        <?= $replied_messages ?>

                    </h2>


                </div>


            </div>








            <div class="col-md-3">


                <div class="card shadow p-3">


                    <h6>

                        Today Messages

                    </h6>


                    <h2 class="text-primary">


                        <?= $today_messages ?>

                    </h2>


                </div>


            </div>







        </div>












        <!-- ===============================
SEARCH SECTION
================================ -->



        <div class="card shadow p-4 mb-4">



            <form method="GET" class="row g-3">





                <div class="col-md-5">


                    <input


                        type="text"


                        name="search"


                        class="form-control"


                        placeholder="Search name / email / subject / message"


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






                        <option value="Replied"

                            <?= ($status_filter == "Replied") ? 'selected' : '' ?>>

                            Replied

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


                    <a href="messages.php"

                        class="btn btn-secondary w-100">


                        Reset


                    </a>


                </div>






            </form>


        </div>
        <!-- ===============================
MESSAGE LIST
================================ -->


        <div class="card shadow p-4">


            <div class="d-flex justify-content-between mb-3">


                <h4>

                    Customer Messages

                </h4>



            </div>








            <div class="table-responsive">


                <table class="table table-striped table-hover">



                    <thead>


                        <tr>


                            <th>ID</th>

                            <th>User</th>

                            <th>Subject</th>

                            <th>Message</th>

                            <th>Status</th>

                            <th>Date</th>

                            <th>Action</th>


                        </tr>


                    </thead>








                    <tbody>



                        <?php foreach ($messages as $msg) { ?>



                            <tr>



                                <td>

                                    <?= $msg['id'] ?>

                                </td>







                                <td>


                                    <strong>

                                        <?= $msg['user_name'] ?? "Guest" ?>

                                    </strong>


                                    <br>


                                    <small>

                                        <?= $msg['email'] ?? "" ?>

                                    </small>


                                </td>








                                <td>


                                    <?= $msg['subject'] ?>


                                </td>








                                <td>


                                    <?= substr($msg['message'], 0, 50) ?>...


                                </td>








                                <td>



                                    <?php


                                    $badge = "warning";


                                    if ($msg['status'] == "Replied") {

                                        $badge = "success";
                                    }


                                    ?>



                                    <span class="badge bg-<?= $badge ?>">


                                        <?= $msg['status'] ?>


                                    </span>



                                </td>









                                <td>


                                    <?= date(

                                        "Y-m-d H:i",

                                        strtotime($msg['created_at'])

                                    ) ?>



                                </td>









                                <td>




                                    <button

                                        class="btn btn-info btn-sm"

                                        onclick='viewMessage(<?= json_encode($msg) ?>)'>


                                        <i class="fa fa-eye"></i>


                                    </button>








                                    <button

                                        class="btn btn-primary btn-sm"

                                        onclick='replyMessage(<?= json_encode($msg) ?>)'>


                                        <i class="fa fa-reply"></i>


                                    </button>









                                    <a href="messages.php?delete=<?= $msg['id'] ?>"

                                        onclick="return confirm('Delete this message?')"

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
VIEW MESSAGE MODAL
================================ -->



        <div class="modal fade" id="viewModal">



            <div class="modal-dialog modal-lg">



                <div class="modal-content">





                    <div class="modal-header">


                        <h5 class="modal-title">

                            Message Details

                        </h5>



                        <button

                            class="btn-close"

                            data-bs-dismiss="modal">

                        </button>



                    </div>







                    <div class="modal-body">





                        <h5 class="text-primary">

                            Customer Information

                        </h5>




                        <p>

                            <b>Name:</b>

                            <span id="view_name"></span>


                        </p>





                        <p>

                            <b>Email:</b>

                            <span id="view_email"></span>


                        </p>








                        <hr>







                        <h5 class="text-primary">

                            Message

                        </h5>



                        <p>

                            <b>Subject:</b>

                            <span id="view_subject"></span>


                        </p>







                        <p id="view_message"></p>










                        <hr>







                        <h5 class="text-success">

                            Previous Reply

                        </h5>



                        <p id="view_reply">


                            No reply yet


                        </p>







                    </div>







                </div>


            </div>



        </div>














        <!-- ===============================
REPLY MODAL
================================ -->



        <div class="modal fade" id="replyModal">



            <div class="modal-dialog modal-lg">



                <div class="modal-content">





                    <form method="POST">





                        <div class="modal-header">


                            <h5 class="modal-title">

                                Reply Customer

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

                                name="message_id"

                                id="message_id">







                            <label>

                                Customer Message

                            </label>



                            <textarea

                                id="customer_message"

                                class="form-control mb-3"

                                rows="4"

                                readonly>


</textarea>









                            <label>


                                Admin Reply


                            </label>



                            <textarea

                                name="reply"

                                id="reply"

                                class="form-control"

                                rows="5"

                                required></textarea>







                        </div>








                        <div class="modal-footer">



                            <button

                                name="send_reply"

                                class="btn btn-success">


                                <i class="fa fa-paper-plane"></i>


                                Send Reply


                            </button>




                        </div>







                    </form>







                </div>


            </div>



        </div>















        <script>
            // =================================
            // VIEW MESSAGE
            // =================================


            function viewMessage(data) {



                document.getElementById("view_name").innerHTML =

                    data.user_name ?? "Guest";



                document.getElementById("view_email").innerHTML =

                    data.email ?? "";



                document.getElementById("view_subject").innerHTML =

                    data.subject;



                document.getElementById("view_message").innerHTML =

                    data.message;





                if (data.reply != null && data.reply != "") {


                    document.getElementById("view_reply").innerHTML =

                        data.reply;


                } else {


                    document.getElementById("view_reply").innerHTML =

                        "No reply yet";


                }






                let modal = new bootstrap.Modal(

                    document.getElementById("viewModal")

                );



                modal.show();



            }









            // =================================
            // REPLY MESSAGE
            // =================================



            function replyMessage(data) {



                document.getElementById("message_id").value = data.id;



                document.getElementById("customer_message").value =

                    data.message;





                if (data.reply != null) {

                    document.getElementById("reply").value = data.reply;

                } else {

                    document.getElementById("reply").value = "";

                }





                let modal = new bootstrap.Modal(

                    document.getElementById("replyModal")

                );



                modal.show();



            }
        </script>

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>


</html>
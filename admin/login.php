<?php

session_start();

include "../config/database.php";


$error = "";


if (isset($_POST['login'])) {


    $email = trim($_POST['email']);

    $password = $_POST['password'];



    $stmt = $conn->prepare("

SELECT *

FROM users

WHERE email=? 

AND role='admin'

AND status='Active'

");


    $stmt->execute([$email]);


    $user = $stmt->fetch(PDO::FETCH_ASSOC);





    if ($user) {


        // Check password

        if (
            password_verify($password, $user['password'])
            ||
            $password == $user['password']
        ) {


            $_SESSION['admin_id'] = $user['id'];

            $_SESSION['admin_name'] = $user['name'];

            $_SESSION['admin_role'] = $user['role'];



            header("Location:index.php");

            exit();
        } else {


            $error = "Incorrect password";
        }
    } else {


        $error = "Admin account not found";
    }
}



?>



<!DOCTYPE html>

<html>

<head>


    <title>
        AirTicket Admin Login
    </title>


    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">


    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">



    <style>
        body {


            height: 100vh;

            display: flex;

            align-items: center;

            justify-content: center;

            background: linear-gradient(135deg, #111827, #2563eb);


        }



        .login-box {


            width: 400px;

            background: white;

            padding: 35px;

            border-radius: 20px;

            box-shadow: 0 10px 30px #0003;


        }



        .logo {


            text-align: center;

            font-size: 55px;

            color: #2563eb;


        }



        h3 {


            text-align: center;

            margin-bottom: 25px;


        }



        .form-control {


            height: 50px;

        }



        .btn-login {


            height: 50px;

            background: #2563eb;

            color: white;

            font-weight: bold;


        }



        .btn-login:hover {


            background: #1d4ed8;

            color: white;


        }
    </style>


</head>


<body>




    <div class="login-box">



        <div class="logo">

            <i class="fa-solid fa-plane"></i>

        </div>



        <h3>
            AirTicket Admin
        </h3>




        <?php if ($error != "") { ?>

            <div class="alert alert-danger">

                <?= $error ?>

            </div>

        <?php } ?>





        <form method="POST">





            <div class="mb-3">

                <label>
                    Email
                </label>


                <input

                    type="email"

                    name="email"

                    class="form-control"

                    value="admin@airticket.com"

                    required>


            </div>






            <div class="mb-3">


                <label>
                    Password
                </label>


                <input

                    type="password"

                    name="password"

                    class="form-control"

                    value="admin123"

                    required>


            </div>





            <button

                class="btn btn-login w-100"

                name="login">


                <i class="fa-solid fa-right-to-bracket"></i>

                Login


            </button>





        </form>





    </div>






</body>

</html>
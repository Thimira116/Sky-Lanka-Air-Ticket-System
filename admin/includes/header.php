<?php

if (!isset($_SESSION)) {
    session_start();
}

?>


<div class="admin-header">


    <div>


        <button id="menuBtn"
            class="btn btn-primary">

            <i class="fa-solid fa-bars"></i>

        </button>


    </div>





    <div class="admin-user">


        <i class="fa-solid fa-user-circle"></i>


        <?= $_SESSION['admin_name'] ?? 'Admin' ?>


    </div>


</div>




<style>
    .admin-header {

        height: 70px;

        background: white;

        margin-left: 260px;

        display: flex;

        justify-content: space-between;

        align-items: center;

        padding: 0 30px;

        box-shadow: 0 2px 10px #0002;

    }


    .admin-user {

        font-weight: bold;

    }



    #menuBtn {

        display: none;

    }



    @media(max-width:768px) {


        .admin-header {

            margin-left: 0;

        }


        #menuBtn {

            display: block;

        }


    }
</style>



<script>
    document
        .getElementById("menuBtn")
        ?.addEventListener("click", function() {


            document
                .getElementById("sidebar")
                .classList.toggle("active");


        });
</script>
<?php

$host = "localhost";
$dbname = "airticket";
$username = "root";
$password = "";

try {

    $conn = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8",
        $username,
        $password
    );


    // Enable PDO error mode
    $conn->setAttribute(
        PDO::ATTR_ERRMODE,
        PDO::ERRMODE_EXCEPTION
    );


    // Optional
    // echo "Database Connected Successfully";


} catch(PDOException $e) {

    die(
        "Database Connection Failed: " 
        . $e->getMessage()
    );

}

?>
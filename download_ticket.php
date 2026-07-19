<?php

session_start();

include "config/database.php";

require_once "vendor/autoload.php";


use Dompdf\Dompdf;
use Dompdf\Options;

use Endroid\QrCode\Builder\Builder;
use Endroid\QrCode\Encoding\Encoding;
use Endroid\QrCode\Writer\PngWriter;


// ===============================
// LOGIN CHECK
// ===============================

if(!isset($_SESSION['user_id'])){

    header("Location: login.php");
    exit();

}


// ===============================
// CHECK BOOKING ID
// ===============================

if(!isset($_GET['booking_id'])){

    die("Invalid Booking");

}


$booking_id = $_GET['booking_id'];

$user_id = $_SESSION['user_id'];




// ===============================
// GET TICKET DETAILS
// ===============================

$query = $conn->prepare("

SELECT

tickets.ticket_number,

bookings.booking_reference,
bookings.booking_date,
bookings.total_amount,


flights.flight_number,
flights.departure_time,
flights.arrival_time,
flights.duration,
flights.class,


airlines.name AS airline_name,


a1.city AS departure_city,
a1.code AS departure_code,


a2.city AS arrival_city,
a2.code AS arrival_code


FROM tickets


JOIN bookings

ON tickets.booking_id = bookings.id


JOIN flights

ON bookings.flight_id = flights.id


JOIN airlines

ON flights.airline_id = airlines.id


JOIN airports a1

ON flights.departure_airport_id = a1.id


JOIN airports a2

ON flights.arrival_airport_id = a2.id


WHERE tickets.booking_id=?

AND bookings.user_id=?


");


$query->execute([

$booking_id,

$user_id

]);


$ticket = $query->fetch(PDO::FETCH_ASSOC);



if(!$ticket){

    die("Ticket not found");

}






// ===============================
// GET PASSENGERS
// ===============================

$passenger_query=$conn->prepare("

SELECT *

FROM passengers

WHERE booking_id=?

");


$passenger_query->execute([

$booking_id

]);


$passengers=$passenger_query->fetchAll(PDO::FETCH_ASSOC);







// ===============================
// GET SEATS
// ===============================

$seat_query=$conn->prepare("

SELECT seats.seat_number


FROM booking_seats


JOIN seats

ON booking_seats.seat_id=seats.id


WHERE booking_seats.booking_id=?

");


$seat_query->execute([

$booking_id

]);


$seats=$seat_query->fetchAll(PDO::FETCH_COLUMN);








// ===============================
// CREATE FOLDERS
// ===============================

if(!is_dir("assets/qrcode")){

    mkdir("assets/qrcode",0777,true);

}


if(!is_dir("tickets_pdf")){

    mkdir("tickets_pdf",0777,true);

}





// ===============================
// GENERATE QR CODE
// ===============================


$qr_file = "assets/qrcode/".$ticket['booking_reference'].".png";


if(!file_exists($qr_file)){


$result = Builder::create()

    ->writer(new PngWriter())

    ->data($ticket['booking_reference'])

    ->encoding(new Encoding('UTF-8'))

    ->size(300)

    ->margin(10)

    ->build();



$result->saveToFile($qr_file);


}







// ===============================
// PDF HTML
// ===============================


$qr_absolute = realpath($qr_file);



$html = '

<html>

<head>

<style>

body{

font-family:Arial;

}


.ticket{

border:2px solid #0d6efd;

padding:25px;

border-radius:15px;

}


.header{

background:#0d6efd;

color:white;

padding:20px;

text-align:center;

}


table{

width:100%;

border-collapse:collapse;

}


td{

padding:8px;

border-bottom:1px solid #ddd;

}


.qr{

text-align:center;

margin-top:20px;

}


</style>

</head>


<body>


<div class="ticket">


<div class="header">

<h1>✈ Flight Ticket</h1>

<h3>'.$ticket['airline_name'].'</h3>

</div>




<h3>Booking Details</h3>


<table>


<tr>

<td>Ticket Number</td>

<td>'.$ticket['ticket_number'].'</td>

</tr>


<tr>

<td>Booking Reference</td>

<td>'.$ticket['booking_reference'].'</td>

</tr>


<tr>

<td>Booking Date</td>

<td>'.$ticket['booking_date'].'</td>

</tr>


</table>




<h3>Flight Details</h3>


<table>


<tr>

<td>Flight</td>

<td>'.$ticket['flight_number'].'</td>

</tr>



<tr>

<td>Route</td>

<td>

'.$ticket['departure_city'].' ('.$ticket['departure_code'].')


-

'.$ticket['arrival_city'].' ('.$ticket['arrival_code'].')


</td>

</tr>



<tr>

<td>Departure</td>

<td>'.$ticket['departure_time'].'</td>

</tr>



<tr>

<td>Arrival</td>

<td>'.$ticket['arrival_time'].'</td>

</tr>



<tr>

<td>Class</td>

<td>'.$ticket['class'].'</td>

</tr>


</table>





<h3>Passengers</h3>


<table>';



foreach($passengers as $p){


$html .= '

<tr>

<td>Name</td>

<td>'.$p['full_name'].'</td>

</tr>


<tr>

<td>Passport</td>

<td>'.$p['passport_number'].'</td>

</tr>


';


}



$html .= '

</table>



<h3>Seats</h3>


<p>

'.implode(", ",$seats).'

</p>



<h3>Payment</h3>


<p>

Total Amount:

Rs. '.number_format($ticket['total_amount']).'

</p>



<div class="qr">

<img src="'.$qr_absolute.'" width="120">

</div>



</div>


</body>

</html>';








// ===============================
// CREATE PDF
// ===============================


$options = new Options();

$options->set('isRemoteEnabled',true);


$dompdf = new Dompdf($options);


$dompdf->loadHtml($html);


$dompdf->setPaper('A4','portrait');


$dompdf->render();







// ===============================
// SAVE PDF
// ===============================


$pdf_file="tickets_pdf/".$ticket['booking_reference'].".pdf";


file_put_contents(

$pdf_file,

$dompdf->output()

);







// ===============================
// UPDATE DATABASE
// ===============================


$update=$conn->prepare("

UPDATE tickets

SET

qr_code=?,

pdf_file=?

WHERE booking_id=?

");


$update->execute([

$qr_file,

$pdf_file,

$booking_id

]);







// ===============================
// DOWNLOAD PDF
// ===============================


$dompdf->stream(

"Flight_Ticket_".$ticket['booking_reference'].".pdf",

[

"Attachment"=>true

]

);


?>
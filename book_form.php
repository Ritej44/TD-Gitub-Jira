<?php
$connection = mysqli_connect('localhost', 'root', '', 'travel');
if(isset($_POST['send'])){
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $adress = $_POST['adress'];
    $location = $_POST['location'];
    $guests = $_POST['guests'];
    $hotel_id =$_POST['hotelname'];
    $flight_id=$_POST['flightclass'];
    $arrivals = $_POST['arrivals'];
    $leaving = $_POST['leaving'];

    $request = "INSERT INTO book_form (name, email, phone, adress, location, guests,hotelname , arrivals, leaving) VALUES
     ('$name', '$email', '$phone', '$adress', '$location', '$guests','$hotelname , '$arrivals', '$leaving')";

    mysqli_query($connection, $request);

    header('Location: book.php');
    } else {
        echo 'Something went wrong. Please try again.';
    }


?>
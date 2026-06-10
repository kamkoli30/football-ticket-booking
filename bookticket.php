<?php
session_start();
include 'connect.php';

if(!isset($_SESSION['email'])){
    header("Location:index.php");
    exit();
}

if(isset($_POST['book'])){

    $email = $_SESSION['email'];
    $match = $_POST['match'];
    $tickets = $_POST['tickets'];

    $sql = "INSERT INTO bookings(email,match_name,tickets)
            VALUES('$email','$match','$tickets')";

    if($conn->query($sql)==TRUE){
        echo "<script>alert('Ticket Booked Successfully!');</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Book Ticket</title>
    <link rel="stylesheet" href="homepage.css">
</head>
<body>

<header>
    <h1>🎟 Football World Cup Ticket Booking</h1>
</header>

<div class="home-container">

    <div class="card">

        <h2>Book Your Ticket</h2>

        <form action="" method="post">

            <label>Name</label>
            <input type="text" name="name" required>

            <br><br>

            <label>Email</label>
            <input type="email" name="email" required>

            <br><br>

            <label>Select Match</label>

            <select name="match">
                <option>Brazil vs Germany</option>
                <option>Argentina vs Spain</option>
                <option>Portugal vs France</option>
            </select>

            <br><br>

            <label>Number of Tickets</label>

            <input type="number"
                   name="tickets"
                   min="1"
                   max="10"
                   required>

            <br><br>

            <input type="submit"
                value="Book Now"
                name="book"
                class="home-btn">

        </form>

    </div>

    <a href="homepage.php" class="home-btn">
        🏠 Home
    </a>

</div>

</body>
</html>
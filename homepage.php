<?php
session_start();
include 'connect.php';

$email = "";
$name = "";

if(isset($_SESSION['email'])){
    $email = $_SESSION['email'];

    $query = mysqli_query($conn,
    "SELECT * FROM users WHERE email='$email'");

    $row = mysqli_fetch_assoc($query);
    

    $name = $row['firstName']." ".$row['lastName'];
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Homepage</title>
    <link rel="stylesheet" type="text/css" href="homepage.css">
</head>

<body>

<header>
    <h1>⚽ Football World Cup ⚽</h1>
</header>

<div class="container">

    <!-- User Information -->
    <div class="card">
        <h2>User Information</h2>

        <p><b>Name:</b> <?php echo $name; ?></p>
        <p><b>Email:</b> <?php echo $email; ?></p>
    </div>

    <!-- Quick Actions -->
    <div class="card">
        <h2>Quick Actions</h2>

        <a href="bookticket.php" class="btn">Book Ticket</a>

        <a href="fixtures.php" class="btn">Fixtures</a>

        <a href="mybooking.php" class="btn">My Bookings</a>

    </div>

    <!-- Fixtures -->
    <div class="card">
        <h2>Upcoming Fixtures</h2>

        <p>Brazil vs Germany - 15 June 2026 </p>

        <p>Argentina vs Spain - 16 June 2026 </p>

        <p>Portugal vs France - 17 June 2026 </p>
    </div>

    <!-- About -->
    <div class="card">
        <h2>About Project</h2>

        <p>
            This website is a Football World Cup Ticket Booking site <br>
            where users can register, login and view match fixtures.
        </p>
    </div>
    <a href="logout.php" class="btn">Logout</a>

</div>

</body>
</html>
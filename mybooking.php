<?php
session_start();
include 'connect.php';

if(!isset($_SESSION['email'])){
    header("Location:index.php");
    exit();
}

$email = $_SESSION['email'];
?>

<!DOCTYPE html>
<html>
<head>
    <title>My Bookings</title>
    <link rel="stylesheet" href="homepage.css">
</head>
<body>

<header>
    <h1>🎟 My Bookings</h1>
</header>

<div class="home-container">

<div class="card">

<table>

<tr>
    <th>Match</th>
    <th>Tickets</th>
</tr>

<?php

$query = mysqli_query(
$conn,
"SELECT * FROM bookings WHERE email='$email'"
);

while($row=mysqli_fetch_assoc($query)){

    echo "<tr>";

    echo "<td>".$row['match_name']."</td>";

    echo "<td>".$row['tickets']."</td>";

    echo "</tr>";
}
?>

</table>

</div>

<a href="homepage.php" class="home-btn">
🏠 Home
</a>

</div>

</body>
</html>
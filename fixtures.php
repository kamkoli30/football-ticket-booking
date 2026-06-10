<?php
session_start();

if(!isset($_SESSION['email'])){
    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Fixtures</title>
    <link rel="stylesheet" href="homepage.css">
</head>
<body>

<header>
    <h1>⚽ World Cup Fixtures ⚽</h1>
</header>

<div class="home-container">

    <div class="card">
        <h2>Upcoming Matches</h2>

        <table>
            <tr>
                <th>Match</th>
                <th>Date</th>
                <th>Venue</th>
                <th>Time</th>
            </tr>

            <tr>
                <td>Brazil vs Germany</td>
                <td>15 June 2026</td>
                <td>New York</td>
                <td>7:00 AM</td>
            </tr>

            <tr>
                <td>Argentina vs Spain</td>
                <td>16 June 2026</td>
                <td>Los Angeles</td>
                <td>7:00 AM</td>
            </tr>

            <tr>
                <td>Portugal vs France</td>
                <td>17 June 2026</td>
                <td>Miami</td>
                <td>7:00 AM</td>
            </tr>

            <tr>
                <td>Coatia vs Italy</td>
                <td>18 June 2026</td>
                <td>Dallas</td>
                <td>7:00 AM</td>
            </tr>
        </table>
    </div>

    <a href="homepage.php" class="home-btn">🏠 Home</a>

</div>

</body>
</html>
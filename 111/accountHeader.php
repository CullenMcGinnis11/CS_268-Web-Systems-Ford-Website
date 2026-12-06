<?php
if (!isset($page_title) || !function_exists('escape_html')) {
    http_response_code(404);
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo escape_html($page_title); ?> | Ford Vehicle Showcase</title>
    <link rel="stylesheet" href="generalCSS.css">
    <link rel="stylesheet" href="vehiclePages.css">
    <link rel="stylesheet" href="otherPages.css">
    <link rel="stylesheet" href="loginCSS.css">
</head>
<body>
    <nav class="flex-container" aria-label="Main navigation">
        <div><a href="homePage.html">FORD HOME</a></div>
        <div><a href="trucks.html">FORD Truck</a></div>
        <div><a href="sedan.html">FORD Sedan</a></div>
        <div><a href="sportCars.html">FORD Sport</a></div>
        <div><a href="SUV.html">FORD SUV</a></div>
        <div><a href="haulingVehicles.html">FORD Haul</a></div>
        <div><a href="electricVehicles.html">FORD Electric</a></div>
        <div><a href="commericalVehicles.html">FORD Commerical</a></div>
        <div><a href="orderingForm.html">FORD Order</a></div>
        <div><a href="fordHistory.html">FORD History</a></div>
        <div><a href="Login.php"><?php echo logged_in() ? 'MY ACCOUNT' : 'FORD Login'; ?></a></div>
    </nav>
    <header>
        <h1><?php echo escape_html($page_title); ?></h1>
        <p>Ford Vehicle Showcase</p>
    </header>

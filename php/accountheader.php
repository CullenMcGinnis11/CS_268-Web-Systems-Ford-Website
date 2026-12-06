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
    <link rel="stylesheet" href="../css/generalcss.css">
    <link rel="stylesheet" href="../css/vehiclepages.css">
    <link rel="stylesheet" href="../css/otherpages.css">
    <link rel="stylesheet" href="../css/logincss.css">
</head>
<body>
    <nav class="flex-container" aria-label="Main navigation">
        <div><a href="../homepage.html">FORD HOME</a></div>
        <div><a href="../trucks.html">FORD Truck</a></div>
        <div><a href="../sedan.html">FORD Sedan</a></div>
        <div><a href="../sportcars.html">FORD Sport</a></div>
        <div><a href="../suv.html">FORD SUV</a></div>
        <div><a href="../haulingvehicles.html">FORD Haul</a></div>
        <div><a href="../electricvehicles.html">FORD Electric</a></div>
        <div><a href="../commericalvehicles.html">FORD Commerical</a></div>
        <div><a href="../orderingform.html">FORD Order</a></div>
        <div><a href="../fordhistory.html">FORD History</a></div>
        <div><a href="login.php"><?php echo logged_in() ? 'MY ACCOUNT' : 'FORD Login'; ?></a></div>
    </nav>
    <header>
        <h1><?php echo escape_html($page_title); ?></h1>
        <p>Ford Vehicle Showcase</p>
    </header>

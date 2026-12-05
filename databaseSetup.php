<html>
<head>

<title>Database Set Up</title>
</head>
<body>

<?php
//connect to mysql

$servername = "localhost";
$username = "root";
$password = "";
//disable mysqli error report
mysqli_report(MYSQLI_REPORT_OFF);
// Create connection
//i here means improved
$conn = new mysqli($servername, $username, $password);
// Check connection
if ($conn->connect_error){
    //Print a message and terminate the current script:
    die("Connection failed: ".$conn->connect_error);
}

$sql = "CREATE DATABASE fordWebsite";

if ($conn->query($sql) === TRUE) {
    echo "Database created successfully"."<br>";
} 
else {
    echo "Error creating database: " . $conn->error."<br>";
}

$sql = "USE fordWebsite;";

if ($conn->query($sql) === TRUE) {
    echo "Database changed successfully"."<br>";
} 
else {
    echo "Error changing database: " . $conn->error."<br>";
}

$sql = "CREATE TABLE orderForm (ID INT NOT NULL AUTO_INCREMENT PRIMARY KEY, type VARCHAR(40) NOT NULL, color VARCHAR(15) NOT NULL, trim VARCHAR(10) NOT NULL, fullname VARCHAR(40) NOT NULL, email VARCHAR(50) NOT NULL, comments VARCHAR(255));";

if ($conn->query($sql) === TRUE) {
    echo "Table created successfully"."<br>";
} 
else {
    echo "Error creating table: " . $conn->error."<br>";
}


    $sql = "INSERT INTO orderForm(ID, type, color, trim, fullname, email, comments) VALUES (1000, 'testType', 'testColor', 'testTrim', 'testName', 'testEmail', 'testComment')";
    $result = $conn->query($sql);

    if ($result) {
        echo "New record created successfully"."<br>";
    } 
    else {
        echo "Error: " . $sql . "<br>" . mysqli_error($conn)."<br>";
    }

echo "Create Database and Table successfully"."<br>";
$conn->close(); 
?> 

</body>
</html>

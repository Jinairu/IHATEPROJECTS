<?php
//Creates new record as per request
//Connect to database
$servername = "192.168.0.37";		//example = localhost or 192.168.0.0
$username = "root";		//example = root
$password = "";	
$dbname = "nodemcu_soilmonitoring";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);
// Check connection
if ($conn->connect_error) {
    die("Database Connection failed: " . $conn->connect_error);
}

//Get current date and time
date_default_timezone_set('Asia/Manila');
$d = date("Y-m-d");
$t = date("H:i:s");

if(!empty($_POST['m']) && !empty($_POST['temp']) && !empty($_POST['ec']) && !empty($_POST['ph']) && !empty($_POST['n']) && !empty($_POST['p']) && !empty($_POST['k']))
{
    $moisture = $_POST['m'];
    $temperature = $_POST['temp'];
    $electrical_c = $_POST['ec'];
    $pH = $_POST['ph'];
    $nitrogen = $_POST['n'];
    $phos = $_POST['p'];
    $pot = $_POST['k'];
    $sql = "INSERT INTO `nodemcu_soilmonitoring_table`(`Date`, `Moisture`, `Temperature`, `Electrical Conductivity`, `pH`, `Nitrogen`, `Phosphorus`, `Potassium`, `Time`) VALUES ('$d', '$moisture', '$temperature', '$electrical_c', '$pH', '$nitrogen', '$phos', '$pot', '$t')"; 

    if ($conn->query($sql) === TRUE) {
        echo "OK";
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}

$conn->close();
?>

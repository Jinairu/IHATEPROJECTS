<?php
// Connect to your SQL database (e.g., MySQL)
$hostname = "localhost";    //example = localhost or 192.168.0.0
$username = "root";         //example = root
$password = "";    
$dbname = "nodemcu_soilmonitoring";

$conn = mysqli_connect($hostname, $username, $password, $dbname);
// Check connection
if (!$conn) {
    die("Connection failed !!!");
} 

// Fetch data from your SQL table
$sql = "SELECT NO, Date, Moisture, Temperature, `Electrical Conductivity`, pH, Nitrogen, Phosphorus, Potassium, Time FROM nodemcu_soilmonitoring_table";
$result = $conn->query($sql);

$data = array();

// Process fetched data
if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $data[] = $row; // Append each row to the $data array
    }
} else {
    echo "Error: " . $conn->error;
}

// Close the connection
$conn->close();

// Return the data as JSON
header('Content-Type: application/json');
echo json_encode($data);
?>

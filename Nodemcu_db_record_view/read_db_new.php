<!DOCTYPE html>
<html>
<head>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
  <script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.slim.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
  <style>
    .center-text {
      text-align: center;
    }
  </style>
</head>
<?php
    //Creates new record as per request
    //Connect to database
    $hostname = "localhost";        //example = localhost or 192.168.0.0
    $username = "root";        //example = root
    $password = "";    
    $dbname = "nodemcu_soilmonitoring";
    // Create connection
    $conn = mysqli_connect($hostname, $username, $password, $dbname);
    // Check connection
    if (!$conn) {
        die("Connection failed !!!");
    } 
?>
<body>

<div class="container">
  
  
  <div class="table-responsive">
    <table class="table table-bordered">
      <thead>
        <tr>
          <th class="center-text">NO</th>
          <th class="center-text">Date</th>
          <th class="center-text">Moisture</th>
          <th class="center-text">Temperature</th>
          <th class="center-text">Electrical Conductivity</th>
          <th class="center-text">pH</th>
          <th class="center-text">Nitrogen</th>
          <th class="center-text">Phosphorus</th>
          <th class="center-text">Potassium</th>
          <th class="center-text">Time</th>
        </tr>
      </thead>
      <?php
		  $table = mysqli_query($conn, "SELECT NO, Date, Moisture, Temperature, `Electrical Conductivity`, pH, Nitrogen, Phosphorus, Potassium, Time FROM nodemcu_soilmonitoring_table ORDER BY NO DESC");
				while($row = mysqli_fetch_array($table))
				{
		?>
		<tbody>
		  <tr>
			<td class="center-text"><?php echo $row["NO"]; ?></td>
			<td class="center-text"><?php echo $row["Date"]; ?></td>
			<td class="center-text"><?php echo $row["Moisture"]; ?></td>
			<td class="center-text"><?php echo $row["Temperature"]; ?></td>
			<td class="center-text"><?php echo $row["Electrical Conductivity"]; ?></td> <!-- Note the backticks -->
			<td class="center-text"><?php echo $row["pH"]; ?></td>
			<td class="center-text"><?php echo $row["Nitrogen"]; ?></td>
			<td class="center-text"><?php echo $row["Phosphorus"]; ?></td>
			<td class="center-text"><?php echo $row["Potassium"]; ?></td>
			<td class="center-text"><?php echo $row["Time"]; ?></td>
		  </tr>
		</tbody>
	  <?php
	  }
	  ?>
    </table>
  </div>
</div>
</body>
</html>

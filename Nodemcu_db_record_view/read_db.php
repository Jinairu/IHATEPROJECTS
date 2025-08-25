<!DOCTYPE html>
<html>
	<head>
		<style>
			table {
				border-collapse: collapse;
				width: 100%;
				color: #1f5380;
				font-family: monospace;
				font-size: 20px;
				text-align: left;
			} 
			th {
				background-color: #1f5380;
				color: white;
			}
			tr:nth-child(even) {background-color: #f2f2f2}
		</style>
	</head>
	<?php
		//Creates new record as per request
		//Connect to database
		$hostname = "localhost";		//example = localhost or 192.168.0.0
		$username = "root";		//example = root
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
		<table>
			<tr>
				<th>NO</th> 
				<th>Date</th> 
				<th>Moisture</th>
				<th>Temperature</th>
				<th>Electrical Conductivity</th>
				<th>pH</th>
				<th>Nitrogen</th>
				<th>Phosphorus</th>
				<th>Potassium</th>
				<th>Time</th>
			</tr>   
			<?php
				$table = mysqli_query($conn, "SELECT NO, Date, Moisture, Temperature, `Electrical Conductivity`, pH, Nitrogen, Phosphorus, Potassium, Time FROM nodemcu_soilmonitoring_table");
				while($row = mysqli_fetch_array($table))
				{
			?>
			<tr>
				<td><?php echo $row["NO"]; ?></td>
				<td><?php echo $row["Date"]; ?></td>
				<td><?php echo $row["Moisture"]; ?></td>
				<td><?php echo $row["Temperature"]; ?></td>
				<td><?php echo $row["Electrical Conductivity"]; ?></td> <!-- Note the backticks -->
				<td><?php echo $row["pH"]; ?></td>
				<td><?php echo $row["Nitrogen"]; ?></td>
				<td><?php echo $row["Phosphorus"]; ?></td>
				<td><?php echo $row["Potassium"]; ?></td>
				<td><?php echo $row["Time"]; ?></td>
			</tr>
			<?php
				}
			?>
		</table>

	</body>
</html>
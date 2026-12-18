<?php
	class DatabaseConnections
	{

				
		public  function connection(){

			// Create connection
			$conn = new mysqli("localhost","kanthidsuresh_com","~eD[UflxnpoB","kanthidsuresh_com");
			// Check connection
			if ($conn->connect_error) {
				return die("Connection failed: " . $conn->connect_error);
			}else{
				return $conn;
			}
				


			// return  mysqli_connect("localhost","root","","mudgiltech") or die("Couldn't connect");
		}
	}
?>

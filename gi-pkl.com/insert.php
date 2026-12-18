<?php
header("Access-Control-Allow-Origin: *");
error_reporting(E_ALL);
session_start();
if(isset($_POST['action']) && $_POST['action']=="contact_lead"){
$usrname   = $_POST['name'];
$usremail   = $_POST['email'];
$usrmsg   = $_POST['msg'];
$date   = date('Y-m-d'); 
if($usrname=='' || $usremail=='' || $usrmsg==''){
	echo json_encode(array("response" => 'error', "message" => 'Please fill all fields.'));die;        
}
elseif(!preg_match("/^([a-z0-9\+_\-]+)(\.[a-z0-9\+_\-]+)*@([a-z0-9\-]+\.)+[a-z]{2,6}$/ix", $usremail)) {        
	echo json_encode(array("response" => 'error', "message" => 'please enter a valid email address.'));die;    
} 
include("db.php");

if ($conn->connect_error) { 
	die("Connection failed: " . $conn->connect_error); 
}
	$sql= "insert into contact_lead (lead_name, lead_email, lead_msg, created_date) values ('$usrname', '$usremail', '$usrmsg', '$date')";

	if ($conn->query($sql) === TRUE) {
		
		$to ="info@gi-pkl.com";

		$subject = "GIPKL Enquiry";
		
		$message = "
		<table style='width:100%; border: 1px solid black; border-collapse: collapse;'>
			<caption>User Details</caption>
			<tr>
				<th style='border: 1px solid black; border-collapse: collapse; padding: 5px; text-align: left;'>First Name : </th>
				<td style='border: 1px solid black; border-collapse: collapse; padding: 5px; text-align: left;'>".$usrname."</td>
			</tr>
			<tr>
				<th style='border: 1px solid black; border-collapse: collapse; padding: 5px; text-align: left;'>Email : </th>
				<td style='border: 1px solid black; border-collapse: collapse; padding: 5px; text-align: left;'>".$usremail."</td>
			</tr>
			<tr>
				<th style='border: 1px solid black; border-collapse: collapse; padding: 5px; text-align: left;'>Message : </th>
				<td style='border: 1px solid black; border-collapse: collapse; padding: 5px; text-align: left;'>".$usrmsg."</td>
			</tr>
		</table>
		";
		
		// Always set content-type when sending HTML email
		$headers = "MIME-Version: 1.0" . "\r\n";
		$headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
		$headers .= 'cc: sourav.mudgil@vaayuinfotech.com, info@hipsa.co.in, karthik@powersportz.tv, Info@powersportz.tv' . "\r\n";


		// More headers
		$headers .= 'From: GIPKL<info@gi-pkl.com>' . "\r\n";
		
		
		mail($to,$subject,$message,$headers);
		echo json_encode(array("response" => 'success', "message" => 'Your Data submitted successfully.'));die;        
	}
	else {
		echo json_encode(array("response" => 'error', "message" => 'Failed to Save.'));die;        
	}
$conn->close();	
}
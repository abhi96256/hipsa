<?php
header("Access-Control-Allow-Origin: *");
error_reporting(E_ALL);
session_start();
if(isset($_POST['action']) && $_POST['action']=="lead"){
$usrname   = $_POST['u_name'];
$usremail   = $_POST['u_email'];
$usrphone   = $_POST['u_phone'];
$usrsubject   = $_POST['u_subject'];
$lead_msg   = $_POST['u_msg'];
$date   = date('Y-m-d'); 
if($usrname=='' || $usremail=='' || $usrphone=='' || $usrsubject=='' || $lead_msg==''){
	echo json_encode(array("response" => 'error', "message" => 'Please fill all fields.'));die;        
}
elseif(!preg_match("/^([a-z0-9\+_\-]+)(\.[a-z0-9\+_\-]+)*@([a-z0-9\-]+\.)+[a-z]{2,6}$/ix", $usremail)) {        
	echo json_encode(array("response" => 'error', "message" => 'please enter a valid email address.'));die;    
} 
include("db.php");

if ($conn->connect_error) { 
	die("Connection failed: " . $conn->connect_error); 
}
	$sql= "insert into hipsa_lead (lead_name, lead_email, lead_phone, lead_subject, lead_msg, created_date ) values ('$usrname', '$usremail', '$usrphone', '$usrsubject', '$lead_msg', '$date')";

	if ($conn->query($sql) === TRUE) {
		
		$to ="info@hipsa.co.in";
		$cc ="sourav.mudgil@gmail.com";

		$subject = "Hipsa Contact";
		
		$message = "
		<table style='width:100%; border: 1px solid black; border-collapse: collapse;'>
			<caption>User Details</caption>
			<tr>
				<th style='border: 1px solid black; border-collapse: collapse; padding: 5px; text-align: left;'>First Name</th>
				<td style='border: 1px solid black; border-collapse: collapse; padding: 5px; text-align: left;'>".$usrname."</td>
			</tr>
			<tr>
				<th style='border: 1px solid black; border-collapse: collapse; padding: 5px; text-align: left;'>Email</th>
				<td style='border: 1px solid black; border-collapse: collapse; padding: 5px; text-align: left;'>".$usremail."</td>
			</tr>
			<tr>
				<th style='border: 1px solid black; border-collapse: collapse; padding: 5px; text-align: left;'>Mobile</th>
				<td style='border: 1px solid black; border-collapse: collapse; padding: 5px; text-align: left;'>".$usrphone."</td>
			</tr>
			<tr>
				<th style='border: 1px solid black; border-collapse: collapse; padding: 5px; text-align: left;'>Location</th>
				<td style='border: 1px solid black; border-collapse: collapse; padding: 5px; text-align: left;'>".$usrlocation."</td>
			</tr>
			<tr>
				<th style='border: 1px solid black; border-collapse: collapse; padding: 5px; text-align: left;'>Message</th>
				<td style='border: 1px solid black; border-collapse: collapse; padding: 5px; text-align: left;'>".$lead_msg."</td>
			</tr>
		</table>
		";
		
		// Always set content-type when sending HTML email
		$headers = "MIME-Version: 1.0" . "\r\n";
		$headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
// 		$headers .= 'bcc: sourav.mudgil@mudgiltech.com' . "\r\n";


		// More headers
		$headers .= 'From: Hipsa<info@hipsa.co.in>' . "\r\n";
		
		
		mail($to,$subject,$message,$headers);
		echo json_encode(array("response" => 'success', "message" => 'Your Data submitted successfully.'));die;        
	}
	else {
		echo json_encode(array("response" => 'error', "message" => 'Failed to Save.'));die;        
	}
$conn->close();	
}
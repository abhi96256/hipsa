<?php
    date_default_timezone_set("Asia/Bangkok");

    $conn = new mysqli('localhost', 'root', '', 'zayraa_db');
    if ($conn->connect_error) { die("Connection failed: " . $conn->connect_error); }

    $name   = $_POST['name'];
    $email  = $_POST['email'];
    $phone  = $_POST['phone'];
    $state  = $_POST['state'];
    $region = $_POST['region'];
    $date   = date('Y-m-d H:i:s');

    if($name == '' || $email == '' || $phone == '' || $state == '' || $region == '') {
        echo json_encode(array("response" => 'error', "message" => 'All feilds are required.'));die;
    }

    $sql = "INSERT INTO tbl_lead (fld_name, fld_email, fld_phone, fld_state, fld_region, fld_date)
    VALUES ('$name', '$email', '$phone', '$state', '$region', '$date')";

    if ($conn->query($sql) === TRUE) {
        echo json_encode(array("response" => 'success', "message" => 'Submitted Successfully.'));die;
    } else {
        echo json_encode(array("response" => 'error', "message" => 'Failed to Save.'));die;
    }
    $conn->close();
?>
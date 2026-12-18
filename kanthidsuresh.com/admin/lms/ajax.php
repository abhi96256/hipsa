<?php
//echo '<pre>';print_r($_POST);die;
if ($_POST['email'] == 'mudgil-tech' && $_POST['pass'] == 'mudgilji@6690') {
    session_start(); 
    $_SESSION['variable1'] = '0kSVLc2LSV';
    echo json_encode(array("response" => 'success', "message" => 'Submitted Successfully.'));die;
} else {
    echo json_encode(array("response" => 'error', "message" => 'Failed to Save.'));die;
}
?>
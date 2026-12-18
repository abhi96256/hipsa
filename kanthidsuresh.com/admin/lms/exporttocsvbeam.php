<?php
$conn = new mysqli('localhost', 'vermmill_kohlerd', 'vermmill_kohlerdb', 'vermmill_kohlerdb');

$filename = "kohler_beam_lead.csv";
$fp = fopen('php://output', 'w');

$query = "SELECT COLUMN_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_NAME = N'tbl_lead_beam'";
$result = mysqli_query($conn,$query);
while ($row = mysqli_fetch_row($result)) {
	$header[] = $row[0];
}

header('Content-type: application/csv');
header('Content-Disposition: attachment; filename='.$filename);
fputcsv($fp, $header);

$query = "SELECT * FROM tbl_lead_beam";
$result = mysqli_query($conn, $query);

while($row = mysqli_fetch_row($result)) {
    //echo '<pre>';print_r($row);die;
    
    fputcsv($fp, $row);
}
exit;
?>
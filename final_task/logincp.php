<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "training companies";

$conn = mysqli_connect($servername, $username, $password, $dbname);

if (!$conn) {
die("Connection failed: " . mysqli_connect_error());
}else{


	
function test_input($data) {
$data = trim($data);
$data = stripslashes($data);
$data = htmlspecialchars($data);
return $data;
}

$UserName=test_input($_POST['UserNm']);
$Pass=test_input($_POST['Pscp']);
	
$sql = "SELECT UserName,Password  FROM company WHERE UserName='$UserName' AND Password='$Pass' ";
$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) > 0) {
	
header('Location:home3.php?Result=');
	exit;
	
} else {

header('Location:login3.php?Result=');
	exit;
}}










mysqli_close($conn);

?>

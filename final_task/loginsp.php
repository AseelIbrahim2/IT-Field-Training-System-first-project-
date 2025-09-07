<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "training companies";

$conn = mysqli_connect($servername, $username, $password, $dbname);

if (!$conn) {
die("Connection failed: " . mysqli_connect_error());
}else{
echo"aaaaaaaa";

	
function test_input($data) {
$data = trim($data);
$data = stripslashes($data);
$data = htmlspecialchars($data);
return $data;
}


$UserName=test_input($_POST['UsName']);
$Pass=test_input($_POST['Passp']);
	
$sql = "SELECT UserName,Password  FROM supervisor WHERE UserName='$UserName' AND Password='$Pass' ";
$result = mysqli_query($conn, $sql);


if (mysqli_num_rows($result) > 0) {
	
header('Location:home2.php?result=');
	exit;
	
} else {

header('Location:login2.php?result=  ');
	exit;
}}
mysqli_close($conn);

?>

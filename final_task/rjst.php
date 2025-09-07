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



$stun=test_input($_POST['stun']);
$rb=test_input($_POST['exampleForm']);
$report=test_input($_POST['report']);

$sql ="UPDATE students SET TrainingReport='$report' ,  CompanyRating='$rb'
WHERE UserName='$stun'";

$result = mysqli_query($conn, $sql);
if (mysqli_query($conn , $sql)) {
	
header('Location:trainees.php?Result=');
	exit;

} else {
echo "Error: " . $sql . "<br>" . mysqli_error($conn);

}
}
mysqli_close($conn);

?>
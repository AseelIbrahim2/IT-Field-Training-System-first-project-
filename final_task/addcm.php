<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "training companies";

$conn = mysqli_connect($servername, $username, $password,$dbname);

if (!$conn) {
die("Connection failed: " . mysqli_connect_error());
}else{
echo "Connected successfully";
echo"<br>";
}
function test_input($data) {
$data = trim($data);
$data = stripslashes($data);
$data = htmlspecialchars($data);
return $data;
}

$Uncm=$_POST['Uncm'];
$Cname=$_POST['Cname'];
$Cpss=$_POST['Cpss'];


$sql ="INSERT INTO company( UserName ,Password,Name)
VALUES ('$Uncm','$Cpss','$Cname')";

if (mysqli_query($conn , $sql)) {
	echo"<br>";
header('Location:Add-cmp.php?$Result=');
	exit;
echo"<br>";
} else {
echo "Error: " . $sql . "<br>" . mysqli_error($conn);
header('Location:Add-cmp.php?$Result=');
	exit;
}
mysqli_close($conn);
?>

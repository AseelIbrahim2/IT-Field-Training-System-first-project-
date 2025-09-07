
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

$unst=$_POST['unst'];
$Name=$_POST['Name'];
$Pss=$_POST['Pss'];
$Sp=$_POST['Sp'];

$sql ="INSERT INTO students
VALUES ('$unst','$Pss','$Name','$Sp',' ',' ','0',' ',' ')";

if (mysqli_query($conn , $sql)) {
	echo"<br>";
header('Location:Add-std.php?$Result=');
	exit;
echo"<br>";
} else {
echo "Error: " . $sql . "<br>" . mysqli_error($conn);

}


mysqli_close($conn);
?>

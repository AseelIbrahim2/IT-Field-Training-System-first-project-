<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "training companies";

$conn = mysqli_connect($servername, $username, $password, $dbname);

if (!$conn) {
die("Connection failed: " . mysqli_connect_error());
}else{
$STName=$_POST['ap'];
$sql ="UPDATE students SET request='Training company'
WHERE Name='$STName'";
$result = mysqli_query($conn, $sql);
if (mysqli_query($conn , $sql)) {
	
header('Location:profile.php?Result=');
	exit;
} else {
echo "Error: " . $sql . "<br>" . mysqli_error($conn);

}
}
mysqli_close($conn);

?>

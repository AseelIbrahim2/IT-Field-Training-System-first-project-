<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "training companies";

$conn = mysqli_connect($servername, $username, $password, $dbname);

if (!$conn) {
die("Connection failed: " . mysqli_connect_error());
}else{
	
$stun=$_POST['stun'];
$stmarks=$_POST['stmarks'];

$sql ="UPDATE students SET mark='$stmarks'
WHERE UserName='$stun'";

if (mysqli_query($conn , $sql)) {
	
header('Location:std-adv-eval.php?Result=');
	exit;
} else {
echo "Error: " . $sql . "<br>" . mysqli_error($conn);

}
}
mysqli_close($conn);

?>

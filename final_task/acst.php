<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "training companies";

$conn = mysqli_connect($servername, $username, $password, $dbname);

if (!$conn) {
die("Connection failed: " . mysqli_connect_error());
}else{

$STName=$_POST['stnu'];
$btn=$_POST['btn'];

 if($btn=='Accept'){
$sql ="UPDATE students SET request='Accept',company='Training company'
WHERE UserName='$STName'";

 }else if($btn=='reject'){
$sql ="UPDATE students SET request='reject'
WHERE UserName='$STName'";
}



	 
if (mysqli_query($conn , $sql)) {
	
header('Location:aplaying-std.php?Result=');
	exit;
} else {
echo "Error: " . $sql . "<br>" . mysqli_error($conn);

}
}
mysqli_close($conn);

?>

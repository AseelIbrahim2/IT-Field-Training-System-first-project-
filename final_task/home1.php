<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "training companies";

$conn = mysqli_connect($servername, $username, $password, $dbname);

if (!$conn) {
die("Connection failed: " . mysqli_connect_error());
}else{
if($_SERVER["REQUEST_METHOD"]=="POST"){
	$StN=$_REQUEST['Result'];
}else{
$StN="aseeelemad@ex.com";
}	
$sql = "SELECT request  FROM students WHERE UserName='$StN' ";
$result = mysqli_query($conn, $sql);


if (mysqli_num_rows($result) > 0) {
while($row = mysqli_fetch_assoc($result)) {	
if($row["request"]=="Accept"){
$alert="<div class='container'>
<div class='alert alert-success alert-dismissible fade show' role='alert'>
  <strong>You are accepted!</strong> Your Training request for training in the training company has been accepted.
  <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>
</div></div>";
} elseif($row["request"]=="reject") {
$alert="<div class='container'>
<div class='alert alert-danger alert-dismissible fade show' role='alert'>
  <strong>You are not accepted!</strong> Your Training request for training in the training company has been rejected .
  <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>
</div></div>";
}else{
$alert="";	

}}	
} else {
$alert= "Error: " . $sql . "<br>" . mysqli_error($conn);

}}
mysqli_close($conn);

?>



<!DOCTYPE html>
<html lang="en">
<head>
<title>About us</title>
<link rel="stylesheet" href="style.css">
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>

</head>
<body>
<nav class="navbar navbar-dark bg-dark fixed-top">
  <div class="container-fluid">
    <a class="navbar-brand" href="#">Training companies</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasDarkNavbar" aria-controls="offcanvasDarkNavbar" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
	<ul class="navbar-nav me-auto my-2 my-lg-0 navbar-nav-scroll" style="--bs-scroll-height: 100px;">
       
      </ul>
	 <form class="d-flex mt-3" role="search">
          <input class="form-control me-2" type="search" placeholder="Search" aria-label="Search">
          <button class="btn btn-light" type="submit">Search</button>
        </form>
		
    <div class="offcanvas offcanvas-start text-white   bg-dark " tabindex="-1" id="offcanvasDarkNavbar" aria-labelledby="offcanvasDarkNavbarLabel">
      <div class="offcanvas-header">
        <h5 class="offcanvas-title" id="offcanvasDarkNavbarLabel">pages</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" aria-label="Close"></button>
      </div>
      <div class="offcanvas-body">
        <ul class="navbar-nav justify-content-end flex-grow-1 pe-3">
          <li class="nav-item">
            <a class="nav-link active" aria-current="page" href="home1.php">About us</a>
          </li>
		  <li class="nav-item">
            <a class="nav-link" href="profile.php">profile</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="Company.php">Companies</a>
          </li>
		  <li class="nav-item">
            <a class="nav-link" href="marks.php">Evaluation and marks</a>
          </li>
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
              More
            </a>
            <ul class="dropdown-menu dropdown-menu-dark">
              <li><a class="dropdown-item" href="#">change  password</a></li>
              <li>
                <hr class="dropdown-divider">
              </li>
			  <li><a class="dropdown-item" href="login.php">Sign out</a></li>
            </ul>
          </li>
        </ul>
      </div>
    </div>
  </div>
</nav>
<br><br><br>
<!--  nav -->
<?php
echo $alert; ?>



<!-- slide-->

<div class="container-fluid m-1">

   <div class="position-relative overflow-hidden p-3 p-md-5 m-md-3 text-center" style="background-image:url('img/bgnn.gif'); background-repeat:no-repeat; background-size:cover;">
      <div class=" col-md-5 p-lg-5 mx-auto my-5">
        <h1 class="display-4 font-weight-normal text-white">Training companies</h1>
        <p class="lead font-weight-normal text-white">Find a training company in the easiest and fastest way with us now.</p>
        <a class="btn btn-outline-secondary text-white" href="home1.php">About us</a>
      </div>
      <div class="product-device box-shadow d-none d-md-block"></div>
      <div class="product-device product-device-2 box-shadow d-none d-md-block"></div>
    </div>
	</div>
	<!-- slide-->
	<div class="container-fluid p-5 m-5 ">

    <div class="d-md-flex flex-md-equal w-100 my-md-3 pl-md-3">
      <div class="bg-dark mr-md-3 pt-3 m-5 px-3 pt-md-5 px-md-5 text-center text-white overflow-hidden">
        <div class="my-3 py-3 ">
          <h2 class="display-5">Facilitate follow-up</h2>
          <p class="lead">Facilitate the management and follow-up of <br>the field training process for students.</p>
        </div>
        <div class="box-shadow mx-auto bg-light" style="width: 80%; height: 300px; border-radius: 21px 21px 0 0; background-image:url('img/p1.png'); background-repeat:no-repeat; background-size:cover; "></div>
      </div>
      <div class="bg-light m-5 mr-md-3 pt-3 px-3 pt-md-5 px-md-5 text-center overflow-hidden">
        <div class="my-3 p-3">
          <h2 class="display-5">Minimize paper</h2>
          <p class="lead">Reducing the need for paper transactions.</p>
        </div>
        <div class="bg-dark box-shadow mx-auto" style="width: 80%; height: 300px; border-radius: 21px 21px 0 0; background-image:url('img/p2.png'); background-repeat:no-repeat; background-size:cover;"></div>
      </div>
    </div>


    <div class="d-md-flex flex-md-equal w-100 my-md-3 pl-md-3">
      <div class="bg-light m-5 mr-md-3 pt-3 px-3 pt-md-5 px-md-5 text-center overflow-hidden">
        <div class="my-3 p-3">
          <h2 class="display-5"> Saving the cost </h2>
          <p class="lead">Saving the cost for the university  <br>and, the student in the follow-up process.</p>
        </div>
        <div class="bg-white box-shadow mx-auto" style=" width: 80%; height: 300px; border-radius: 21px 21px 0 0; background-image:url('img/p3.png'); background-repeat:no-repeat; background-size:cover;"></div>
      </div>
      <div class="bg-dark m-5 mr-md-3 pt-3 px-3 pt-md-5 px-md-5 text-center overflow-hidden text-white">
        <div class="my-3 py-3">
          <h3 class="display-5">Facilitate search process</h3>
          <p class="lead">Facilitate the process of finding  <br> companies that provide field training for  <br>university students.</p>
        </div>
        <div class="bg-white box-shadow mx-auto" style="width: 80%; height: 300px; border-radius: 21px 21px 0 0; background-image:url('img/p4.png'); background-repeat:no-repeat; background-size:cover;"></div>
      </div>
    </div>

   
</div>

<!--  testimonials carousel -->

<section style="background-color:#eeeeee;">
 
<div id="carouselExampleSlidesOnly " class="carousel slide m-5 " data-bs-ride="carousel"  >
 <br>
       
        <div class="carousel-inner bg-white  ">
          <div class="carousel-item active">
            <img class="first-slide p-5 " height="500px"  src="img/pp3.png" alt="First slide">
            <div class="container">
              <div class="carousel-caption text-right text-black" >
                <h1 class="text-uppercase">Training companies</h1>
                <p>Find a training company in the easiest and fastest way with us now.</p>
                <p><a class="btn btn-lg btn-dark text-white" href="home1.php" role="button">About us</a></p>
              </div>
            </div>
          </div>
          <div class="carousel-item">
            <img class="second-slide p-5 " height="500px" src="img/pp2.png " alt="Second slide">
            <div class="container">
              <div class="carousel-caption text-right text-black">
                 <h1 class="text-uppercase">Training companies</h1>
                <p>Find a training company in the easiest and fastest way with us now.</p>
                <p><a class="btn btn-lg btn-dark text-white" href="home1.php" role="button">About us</a></p>
              </div>
            </div>
          </div>
          <div class="carousel-item">
            <img class="third-slide p-5 "  height="500px" src="img/pp1.png " alt="Third slide">
            <div class="container">
              <div class="carousel-caption text-right text-black">
                <h1 class="text-uppercase">Training companies</h1>
                <p>Find a training company in the easiest and fastest way with us now.</p>
                <p><a class="btn btn-lg btn-dark text-white" href="home1.php" role="button">About us</a></p>
              </div>
            </div>
          </div>
        </div>
		</div>

</section>
<!--  testimonials carousel -->








 <!-- Footer -->
<section class="">
  <footer class="text-center text-white" style="background-color: black;">
    <!-- Grid container -->
    <div class="container p-4 pb-0">
      <section class="">
        <p class="d-flex justify-content-center align-items-center">
          <span class="me-3">Register for free</span>
          <button type="button" class="btn btn-outline-light btn-rounded">
            Sign up!
          </button>
        </p>
      </section>
    </div>
    <!-- Grid container -->

    <!-- Copyright -->
    <div class="text-center p-3" style="background-color: rgba(0, 0, 0, 0.2);">
      © 2023 Copyright:
      <a class="text-white" href="home.php">TrainingCompanies.com</a>
    </div>
    <!-- Copyright -->
  </footer>
</section>

<!-- footer-->

</body>
</html>
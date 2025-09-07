<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "training companies";

$conn = mysqli_connect($servername, $username, $password, $dbname);

if (!$conn) {
die("Connection failed: " . mysqli_connect_error());
}else{
	
$card=" ";
$stnm=$_POST['stun'];


$sql = "SELECT * FROM students WHERE UserName='$stnm'";
$result = mysqli_query($conn, $sql);


if (mysqli_num_rows($result) > 0) {
	
	
while($row = mysqli_fetch_assoc($result)) {
	


$card=$card.'<section >
  <div class="container my-5 py-5 text-dark" style="background-color:rgba(182, 103, 49, 0.6);">
    <div class="row d-flex justify-content-center">
      <div class="col-md-10 col-lg-8 col-xl-6">
        <div class="card" style="background-color:#fffaea;">
          <div class="card-body p-4">
            <div class="d-flex flex-start w-100">
              <img class="rounded-circle shadow-1-strong me-3"
                src="img/stp.png" alt="avatar" width="65"
                height="65" />
              <div class="w-100">
                <h5>'.$row["Name"].'</h5><br>
				<h6>Supervisor evaluation of the trainee student:</h6>
                <ul class="rating mb-3" data-mdb-toggle="rating">
                  <li>
                    <i class="far fa-star fa-sm " >
					'.$row["CompanyRating"].'
					</i>
                  </li>
                 
                </ul>
                <div class="form-outline">
                  <textarea class="form-control" id="textAreaExample" rows="4" readonly >
				  '.$row["TrainingReport"].'
				  </textarea>
                  <label class="form-label" for="textAreaExample">Training Report.</label>
                </div>
                <div class="d-flex justify-content-between mt-3">
                  <a href="std_in_cmp.php" type="button" class="btn btn-secondary">
                    Done <i class="fas fa-long-arrow-alt-right ms-1"></i>
                  </a>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>';
}

 } 

}

mysqli_close($conn);

?>




<!DOCTYPE html>
<html lang="en">
<head>
<title>student evaluation</title>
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
            <a class="nav-link active" aria-current="page" href="home2.php">About us</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="Add-std.php">Add student</a>
          </li>
		  <li class="nav-item">
            <a class="nav-link" href="Add-cmp.php">Add a company</a>
          </li>
		  <li class="nav-item">
            <a class="nav-link" href="std-cmp-eval.php"> Student evaluation of companies</a>
          </li>
		  <li class="nav-item">
            <a class="nav-link" href="std-adv-eval.php">Add student marks</a>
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
			  <li><a class="dropdown-item" href="login2.php">Sign out</a></li>
            </ul>
          </li>
        </ul>
      </div>
    </div>
  </div>
</nav>
<!--  nav -->


<!-- slide-->


<div id="carouselExampleSlidesOnly " class="carousel slide " data-bs-ride="carousel"  >
 <br>
       
        <div class="carousel-inner">
          <div class="carousel-item active">
            <img class="first-slide d-block w-100 " height="650px" src="img/bgnn.gif" alt="First slide">
            <div class="container">
              <div class="carousel-caption text-left">
                <h1 class="text-uppercase">Training companies</h1>
                <p>Find a training company in the easiest and fastest way with us now.</p>
                <p><a class="btn btn-lg btn-outline-dark text-white" href="home1.php" role="button">About us</a></p>
              </div>
            </div>
          </div>
          <div class="carousel-item">
            <img class="second-slide d-block w-100 " height="650px" src="img/bgn2.gif " alt="Second slide">
            <div class="container">
              <div class="carousel-caption">
                 <h1 class="text-uppercase">Training companies</h1>
                <p>Find a training company in the easiest and fastest way with us now.</p>
                <p><a class="btn btn-lg btn-outline-dark text-white" href="home1.php" role="button">About us</a></p>
              </div>
            </div>
          </div>
          <div class="carousel-item">
            <img class="third-slide d-block w-100 "  height="650px" src="img/bgn3.gif " alt="Third slide">
            <div class="container">
              <div class="carousel-caption text-right">
                <h1 class="text-uppercase">Training companies</h1>
                <p>Find a training company in the easiest and fastest way with us now.</p>
                <p><a class="btn btn-lg btn-outline-dark text-white" href="home1.php" role="button">About us</a></p>
              </div>
            </div>
          </div>
        </div>
		</div>

<!-- slide-->


<?php

if ($card == " "){
echo "<br><br>";
echo "<div class='container'>
<div class='alert alert-warning alert-dismissible fade show' role='alert'>
  <strong>There are no current student interns ! </strong>
  <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>
</div></div>";
echo "<br><br>";
}else{

echo $card ;

}
?>

 <!-- Footer -->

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
      <a class="text-white" href="#">TrainingCompanies.com</a>
    </div>
    <!-- Copyright -->
  </footer>


<!-- footer-->

</body>
</html>
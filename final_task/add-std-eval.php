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

$form=" ";
$stnm=test_input($_POST['stun']);
$sql = "SELECT UserName FROM students WHERE UserName='$stnm'";
$result = mysqli_query($conn, $sql);


if (mysqli_num_rows($result) > 0) {

		while($row = mysqli_fetch_assoc($result)) {   
	


$form=$form.'<div class="container p-5 m-5">

 <div class="mx-0 mx-sm-auto">
  <div class="card  m-5">
    <div class="card-header bg-warning">
      <h5 class="card-title text-white mt-2" id="exampleModalLabel">Evaluation form</h5>
    </div>
    <div class="modal-body">
      <div class="text-center">
        <i class="far fa-file-alt fa-4x mb-3 text-primary"></i>
        <p>
          <strong>Evaluation of the student trainee</strong><br>
        </p>
        
      </div>

      <hr />

      <form class="px-4" action="rjst.php" method="post"><p class="text-center">Yuor rating:</p>
        <p class="text-center"><input type="text" name="stun" value="'.$row["UserName"].'" readonly style=" border-style: none; text-align:center;" ></input><br></p>

        <div class="form-check mb-2">
          <input value="Very good" class="form-check-input" type="radio" name="exampleForm" id="radio3Example1" />
          <label class="form-check-label" for="radio3Example1">
            Very good
          </label>
        </div>
        <div class="form-check mb-2">
          <input value="Good" class="form-check-input" type="radio" name="exampleForm" id="radio3Example2" />
          <label class="form-check-label" for="radio3Example2">
            Good
          </label>
        </div>
       
        <div class="form-check mb-2">
          <input vlue="Bad" class="form-check-input" type="radio" name="exampleForm" id="radio3Example4" />
          <label class="form-check-label" for="radio3Example4">
            Bad
          </label>
        </div>
        <div class="form-check mb-2">
          <input value="Very bad" class="form-check-input" type="radio" name="exampleForm" id="radio3Example5" />
          <label class="form-check-label" for="radio3Example5">
            Very bad
          </label>
        </div>

        <p class="text-center"><strong>Training report:<br><br></strong></p>

        <!-- Message input -->
        <div class="form-outline mb-4">
          <textarea name="report" class="form-control" id="form4Example3" rows="4"></textarea>
          <label class="form-label" for="form4Example3"><br>Write a report on the achievement of the trainee student in the company.</label>
        </div>
      
    </div>
    <div class="card-footer text-end">
      <button type="submit" class="btn btn-warning">ADD</button></form>
    </div>
  </div>
</div></div>';

		}}else {
echo "Error: " . $sql . "<br>" . mysqli_error($conn);

}

}

mysqli_close($conn);

?>



<!DOCTYPE html>
<html lang="en">
<head>
<title>student Evaluation</title>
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
            <a class="nav-link active" aria-current="page" href="home3.php">About us</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="aplaying-std.php">Students applying for training</a>
          </li>
		  <li class="nav-item">
            <a class="nav-link" href="trainees.php">Company trainees </a>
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
			  <li><a class="dropdown-item" href="login3.php">Sign out</a></li>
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

if ($form == " "){
echo "<br><br>";
echo "<div class='container'>
<div class='alert alert-warning alert-dismissible fade show' role='alert'>
  <strong>There are no current student interns ! </strong>
  <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>
</div></div>";
echo "<br><br>";
}else{
echo "<br><br>";
echo $form ;
echo "<br><br>";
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
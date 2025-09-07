<!DOCTYPE html>
<html lang="en">
<head>
<title>profile</title>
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





<!-- form -->

<section class="h-100 m-2 " style="background-color:#eeeeee;">
<form action="<?php echo htmlspecialchars("apcm.php"); ?>" method="POST">
  <div class="container py-5 h-100">
    <div class="row d-flex justify-content-center align-items-center h-100">
      <div class="col">
        <div class="card card-registration my-4">
          <div class="row g-0">
             <div class="col-xl-6 d-none d-xl-block">
              <img src="img/fb.png"
                alt="Sample photo" class="img-fluid"
                style="  height:650px;"  />
            </div>
            <div class="col-xl-6">
              <div class="card-body p-md-5 text-black">
                <h3 class="mb-5 text-uppercase">Submit a training request</h3>

                <div class="row">
                  <div class="col-md-6 mb-4">
                    <div class="form-outline">
                      <input type="text" name="ap" value="Aseel" id="form3Example1m" class="form-control form-control-lg" ></input>
                      <label class="form-label" for="form3Example1m">First name</label>
                    </div>
                  </div>
                  <div class="col-md-6 mb-4">
                    <div class="form-outline">
                      <input type="text" value="Emad" id="form3Example1n" class="form-control form-control-lg" />
                      <label class="form-label" for="form3Example1n">Last name</label>
                    </div>
                  </div>
                </div>
				
				<div class="d-md-flex justify-content-start align-items-center mb-4 py-2">

                  <h6 class="mb-0 me-4">Gender: </h6>

                  <div class="form-check form-check-inline mb-0 me-4">
                    <input class="form-check-input" type="radio" name="inlineRadioOptions" id="femaleGender"
                      value="option1" checked />
                    <label class="form-check-label" for="femaleGender" >Female</label>
                  </div>

                  <div class="form-check form-check-inline mb-0 me-4">
                    <input class="form-check-input" type="radio" name="inlineRadioOptions" id="maleGender"
                      value="option2"  />
                    <label class="form-check-label" for="maleGender">Male</label>
                  </div>

                </div>

              <div class="form-outline mb-4">
                  <label class="form-label" for="form3Example97">Email </label>
				  <input type="email" value="aseel.emad@ex.com"  id="form3Example97" class="form-control form-control-lg" />
                </div>
				

                <div class="form-outline mb-4">
				<label class="form-label" for="form3Example8">Address: </label>
                   <select class="select">
                      <option value="1">City</option>
                      <option value="2" selected>Zarqa</option>
                      <option value="3">Aman</option>
                      <option value="4">Irbid</option>
                    </select>
                </div>

                

                

                <div class=" form-outline md-4 ">
                <label  class="form-label">mark sheet:</label>
                <select class="form-select"  >
                <option selected disabled value="">Choose...</option>
                 <option>...</option>
                 </select>
    
	             </div>
	<br>


                <div class="form-outline mb-4">
                  <label class="form-label" for="form3Example99">Course</label>
				  <select class="form-select"  >
                <option selected disabled value="">Choose...</option>
                 <option>...</option>
                 </select>
                </div>

                

                <div class="d-flex justify-content-end pt-3">
                  <button type="button" class="btn btn-light btn-lg">Reset all</button>
                  <button type="submit" class="btn btn-dark btn-lg ms-2">Apply</button>
                </div>

              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  </form>
</section>




<!-- form -->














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
<!DOCTYPE html>
<html lang="en">
<head>
<title>Companies</title>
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









<!-- cards -->

  <section class="py-5 text-center container">
    <div class="row py-lg-5" style="background-color:#eeeeee;">
      <div class="col-lg-6 col-md-8 mx-auto">
        <h1 class="fw-light text-uppercase"><b>Companies</b></h1>
        <p class="lead text-body-secondary">Click to apply for one of the companies or view more information About us.</p>
      </div>
    </div>
  </section>
  <div class="album py-5 bg-body-tertiary">
    <div class="container">

      <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 g-3">
        <div class="col">
              <div class="card" style="width: 18rem;">
  <img src="img/pc2.png" class="card-img-top" alt="...">
  <div class="card-body">
    <h5 class="card-title">Training companies</h5>
    <p class="card-text">Apply now to train with us</p>
  </div>
  <ul class="list-group list-group-flush">
    <li class="list-group-item">Address: Amman</li>
    <li class="list-group-item">Phone number: 07-000-0000</li>
    <li class="list-group-item">Email:train.compani@email.com </li>
  </ul>
  <div class="card-body"> 
   <a href="profile.php" class="btn  btn-outline-warning">Apply</a>
    <a href="#" class="btn  btn-outline-warning">About us</a>
  </div>
</div>

        </div>
		
        <div class="col">
              <div class="card" style="width: 18rem;">
  <img src="img/pc1.png" class="card-img-top" alt="...">
  <div class="card-body">
    <h5 class="card-title">Training companies</h5>
    <p class="card-text">Apply now to train with us</p>
  </div>
  <ul class="list-group list-group-flush">
    <li class="list-group-item">Address: Amman</li>
    <li class="list-group-item">Phone number: 07-000-0000</li>
    <li class="list-group-item">Email:train.compani@email.com</li>
  </ul>
  <div class="card-body">
   <a href="#" class="btn  btn-outline-warning">Apply</a>
    <a href="#" class="btn  btn-outline-warning">About us</a>
  </div>
</div>
        </div>
        <div class="col">
              <div class="card" style="width: 18rem;">
  <img src="img/pc3.png" class="card-img-top" alt="...">
  <div class="card-body">
 <h5 class="card-title">Training companies</h5>
    <p class="card-text">Apply now to train with us</p>
	</div>
  <ul class="list-group list-group-flush">
    <li class="list-group-item">Address: Amman</li>
    <li class="list-group-item">Phone number: 07-000-0000</li>
    <li class="list-group-item">Email:train.compani@email.com</li>
  </ul>
  <div class="card-body">
    <a href="#" class="btn  btn-outline-warning">Apply</a>
    <a href="#" class="btn  btn-outline-warning">About us</a>
  </div>
</div>
        </div>

        <div class="col">
               <div class="card" style="width: 18rem;">
  <img src="img/pc4.png" class="card-img-top" alt="...">
  <div class="card-body">
 <h5 class="card-title">Training companies</h5>
    <p class="card-text">Apply now to train with us</p>
	</div>
  <ul class="list-group list-group-flush">
    <li class="list-group-item">Address: Amman</li>
    <li class="list-group-item">Phone number: 07-000-0000</li>
    <li class="list-group-item">Email:train.compani@email.com </li>
  </ul>
  <div class="card-body">
    <a href="#" class="btn  btn-outline-warning">Apply</a>
    <a href="#" class="btn  btn-outline-warning">About us</a>
  </div>
</div>
        </div>
        <div class="col">
               <div class="card" style="width: 18rem;">
  <img src="img/pc5.png" class="card-img-top" alt="...">
  <div class="card-body">
 <h5 class="card-title">Training companies</h5>
    <p class="card-text">Apply now to train with us</p>
	</div>
 <ul class="list-group list-group-flush">
    <li class="list-group-item">Address: Amman</li>
    <li class="list-group-item">Phone number: 07-000-0000</li>
    <li class="list-group-item">Email:train.compani@email.com</li>
  </ul>
  <div class="card-body">
    <a href="#" class="btn  btn-outline-warning">Apply</a>
    <a href="#" class="btn  btn-outline-warning">About us</a>
  </div>
</div>
        </div>
        <div class="col">
               <div class="card" style="width: 18rem;">
  <img src="img/pc6.png" class="card-img-top" alt="...">
  <div class="card-body">
 <h5 class="card-title">Training companies</h5>
    <p class="card-text">Apply now to train with us</p>
	</div>
  <ul class="list-group list-group-flush">
    <li class="list-group-item">Address: Amman</li>
    <li class="list-group-item">Phone number: 07-000-0000</li>
    <li class="list-group-item">Email:train.compani@email.com </li>
  </ul>
  <div class="card-body">
  <a href="#" class="btn  btn-outline-warning">Apply</a>
    <a href="#" class="btn  btn-outline-warning">About us</a>
  </div>
</div>
        </div>

        <div class="col">
              <div class="card" style="width: 18rem;">
  <img src="img/pc7.png" class="card-img-top" alt="...">
  <div class="card-body">
  <h5 class="card-title">Training companies</h5>
    <p class="card-text">Apply now to train with us</p>
	</div>
  <ul class="list-group list-group-flush">
    <li class="list-group-item">Address: Amman</li>
    <li class="list-group-item">Phone number: 07-000-0000</li>
    <li class="list-group-item">Email:train.compani@email.com </li>
  </ul>
  <div class="card-body">
   <a href="#" class="btn  btn-outline-warning">Apply</a>
    <a href="#" class="btn  btn-outline-warning">About us</a>
  </div>
</div>
        </div>
        <div class="col">
              <div class="card" style="width: 18rem;">
  <img src="img/pc8.png" class="card-img-top" alt="...">
  <div class="card-body">
  <h5 class="card-title">Training companies</h5>
    <p class="card-text">Apply now to train with us</p>
	</div>
  <ul class="list-group list-group-flush">
    <li class="list-group-item">Address: Amman</li>
    <li class="list-group-item">Phone number: 07-000-0000</li>
    <li class="list-group-item">Email:train.compani@email.com</li>
  </ul>
  <div class="card-body">
<a href="#" class="btn  btn-outline-warning">Apply</a>
    <a href="#" class="btn  btn-outline-warning">About us</a>
  </div>
</div>
        </div>
        <div class="col">
              <div class="card" style="width: 18rem;">
  <img src="img/pc9.png" class="card-img-top" alt="...">
  <div class="card-body">
 <h5 class="card-title">Training companies</h5>
    <p class="card-text">Apply now to train with us</p>
	</div>
  <ul class="list-group list-group-flush">
    <li class="list-group-item">Address: Amman</li>
    <li class="list-group-item">Phone number: 07-000-0000</li>
    <li class="list-group-item">Email:train.compani@email.com</li>
  </ul>
  <div class="card-body">
    <a href="#" class="btn  btn-outline-warning">Apply</a>
    <a href="#" class="btn  btn-outline-warning">About us</a>
  </div>
</div>
        </div>
      </div>
    </div>
  </div>
<!-- cards -->

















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
<?php
function test_input($data) {
$data = trim($data);
$data = stripslashes($data);
$data = htmlspecialchars($data);
return $data;
}
if($_SERVER["REQUEST_METHOD"]=="POST"){
	$Result=test_input($_REQUEST['Result']);
	echo $Result;
	echo"<br>";
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
<title>Add student</title>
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

<!-- form -->
<br><br>
<section class="vh-100 gradient-custom" style="background-image: url('img/bgnn.gif');  background-size:cover; background-attachment:fixed; background-repeat:no-repeat;">
  <form action="<?php echo htmlspecialchars("addst.php"); ?>" method="post">
  <div class="container py-4 h-100">
    <div class="row d-flex justify-content-center align-items-center h-100">
      <div class="col-12 col-md-8 col-lg-6 col-xl-5">
        <div class="card  text-white" style="border-radius: 1rem; background-color: rgba(0,0,0,0.5) ;">
          <div class="card-body p-4 text-center">

            <div class="mb-md-5 mt-md-3 pb-5">

              <h2 class="fw-bold mb-2 text-uppercase">Add student</h2>
			  <div class="form-outline form-white mb-3">
			  <label class="form-label" for="typeEmailX" >name</label>
			   <div class="input-group has-validation">
               <input type="text" name="Name" class="form-control form-control-lg "  required  />
                
               </div>
              </div>
			  
              <div class="form-outline form-white mb-3">
			  <label class="form-label" for="typeEmailX" >username</label>
			   <div class="input-group has-validation">
               <input type="text" name="unst" class="form-control form-control-lg "  required  />
                
               </div>
              </div>

              <div class="form-outline form-white mb-3">
			  <label class="form-label" for="typePasswordX">Password</label>
			  <div class="input-group has-validation">
                 <input type="password" name="Pss" class="form-control form-control-lg "  required  />
                
               </div>
              </div>
			  <div class="form-outline form-white mb-3">
			  <label class="form-label" for="typeEmailX" >Specialization</label>
			   <div class="input-group has-validation">
               <input type="text" name="Sp" class="form-control form-control-lg "  required  />
                
               </div>
              </div>

              <button class="btn btn-outline-light btn-lg px-5" onclick="alert()"  type="submit">Add</button>
			  <br>
               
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


<script>
function alert() {
  alert("New record created successfully");
}
</script>
</body>
</html>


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
<title>sign in</title>
<link rel="stylesheet" href="style.css">
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>

</head>
<body>
<div class="container.fluid mt-3">
<nav class="navbar navbar-expand-lg bg-body-tertiary bg-dark text-light fixed-top">
  <div class="container-fluid">
    <p class="navbar-brand" >Training companies</p>
   
  </div>
</nav>
</div>

<!--  nav -->

<!-- login -->


<br><br>
<section class="vh-100 gradient-custom" style="background-image: url('img/bgnn.gif');  background-size:cover; background-attachment:fixed; background-repeat:no-repeat;">
 <form action="<?php echo htmlspecialchars("logincp.php"); ?>" method="POST">
 <div class="container py-4 h-100">
    <div class="row d-flex justify-content-center align-items-center h-100">
      <div class="col-12 col-md-8 col-lg-6 col-xl-5">
        <div class="card  text-white" style="border-radius: 1rem; background-color: rgba(0,0,0,0.5) ;">
          <div class="card-body p-4 text-center">

            <div class="mb-md-5 mt-md-3 pb-5">

              <h2 class="fw-bold mb-2 text-uppercase">Training supervisor login</h2>
              <p class="text-white-50 mb-5">Please enter your login and password!</p>

              <div class="form-outline form-white mb-3">
			  <label class="form-label" for="typeEmailX">username</label>
			   <div class="input-group has-validation">
                <input type="text" name="UserNm"  id="typeEmailX" class="form-control form-control-lg is-invalid" aria-describedby="inputGroupPrepend3 validationServerUsernameFeedback" required  />
                <div id="validationServerUsernameFeedback" class="invalid-feedback">
                Please choose a username.
                </div>
               </div>
              </div>

              <div class="form-outline form-white mb-3">
			  <label class="form-label" for="typePasswordX">Password</label>
			  <div class="input-group has-validation">
                <input type="password" name="Pscp"  id="typePasswordX" class="form-control form-control-lg is-invalid" aria-describedby="inputGroupPrepend3 validationServerUsernameFeedback" required  />
                <div id="validationServerUsernameFeedback" class="invalid-feedback">
                Please choose a password.
                </div>
               </div>
              </div>

              <p class="small mb-2 pb-lg-2"><a class="text-white-50" href="#!">Forgot password?</a></p>

              <button class="btn btn-outline-light btn-lg px-5" type="submit">Login</button>
			  <br>
               <p class="mb-0">Don't have an account? <a href="#!" class="text-white-50 fw-bold">Sign Up</a>
              </p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  </form>
</section>


<!-- login -->
















<section class="">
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
      <a class="text-white" href="https://mdbootstrap.com/">TrainingCompanies.com</a>
    </div>
    <!-- Copyright -->
  </footer>
</section>

<!-- footer-->

</body>
</html>
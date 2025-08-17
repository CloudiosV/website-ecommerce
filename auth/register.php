<?php
require "function.php";

if(isset($_POST['submit'])){
  if(register($_POST) > 0){
      echo "<script>
      alert('User baru berhasil dibuat');
      </script>";

      header("Location: login.php");
  }else{
      echo mysqli_error($conn);
  }
}

$pageTitle = 'Register';
require '../includes/header.php';

?>
<body class="bg-primary-custom">

<section>
  <div class="container h-100">
    <div class="row d-flex justify-content-center align-items-center min-vh-100">
      <div class="col">
        <div class="card my-4 bg-secondary-custom">
          <div class="row g-0">
            <div class="col-xl-6 d-none d-xl-block">
              <img src="../assets/images/auth/Mobile gaming illustration.jpeg"
                alt="Sample photo" class="img-fluid h-100"
                style="border-top-left-radius: .25rem; border-bottom-left-radius: .25rem; object-fit: cover;" />
            </div>
            <div class="col-xl-6">
              <div class="card-body p-5 text-dark">
                <h3 class="mb-5 text-uppercase text-primary-custom">registration form</h3>

                <form action="" method="post">
                  <div class="mb-4">
                    <label class="form-label text-primary-custom" for="name">Name</label>
                    <input type="text" id="name" class="form-control form-control-lg" name="name">
                  </div>

                  <div class="mb-4">
                    <label class="form-label text-primary-custom" for="email">Email</label>
                    <input type="email" id="email" class="form-control form-control-lg" name="email">
                  </div>

                  <div class="mb-4">
                    <label class="form-label text-primary-custom" for="password">Password</label>
                    <input type="password" id="password" class="form-control form-control-lg" name="password">
                  </div>

                  <div class="mb-4">
                    <label class="form-label text-primary-custom" for="password2">Confirm Password</label>
                    <input type="password" id="password2" class="form-control form-control-lg" name="password2">
                  </div>

                  <a href="login.php" class="text-muted text-secondary-custom">Already have an account?</a>

                  <div class="d-flex justify-content-end pt-3">
                    <button type="reset" class="btn btn-light btn-lg">Reset all</button>
                    <button type="submit" class="btn btn-lg bg-ascent ms-2 hover-bg-ascent" name="submit">Submit form</button>
                  </div>
                </form>

              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>


    <script src="assets/js/bootstrap.js"></script>
</body>
</html>
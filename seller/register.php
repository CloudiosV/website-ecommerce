<?php
$pageTitle = 'Register Seller';
require '../includes/header.php';
require 'function.php';

if(isset($_POST['submit'])){
    if(registrasi($_POST) > 0){
        echo "<script>
        alert('Tunggu dikonfirmasi oleh admin');
        window.location.href = '../buyer/dashboard.php';
        </script>";
    }else{
        echo mysqli_error($conn);
    }
}
?>
<section class="vh-100" style="background-color: #eee;">
  <div class="container h-100">
    <div class="row d-flex justify-content-center align-items-center h-100">
      <div class="col-lg-12 col-xl-11">
        <div class="card text-black" style="border-radius: 25px;">
          <div class="card-body p-md-5">
            <div class="row justify-content-center align-items-center">
              <div class="col-md-10 col-lg-6 col-xl-5 order-2 order-lg-1">

                <p class="text-center h1 fw-bold mb-5 mx-1 mx-md-4 mt-4">Register Seller</p>

                <form class="mx-1 mx-md-4" action="" method="post" enctype="multipart/form-data">

                  <div class="d-flex flex-row align-items-center mb-4">
                    <i class="fas fa-user fa-lg me-3 fa-fw"></i>
                    <div data-mdb-input-init class="form-outline flex-fill mb-0">
                      <label class="form-label" for="seller">Seller Name</label>
                      <input type="text" id="seller" class="form-control" name="seller" placeholder="Seller Name" />
                    </div>
                  </div>

                  <div class="d-flex flex-row align-items-center mb-4">
                    <i class="fas fa-envelope fa-lg me-3 fa-fw"></i>
                    <div data-mdb-input-init class="form-outline flex-fill mb-0">
                        <label class="form-label" for="description">Description</label>
                        <input type="text" id="description" class="form-control" name="description" placeholder="Seller Description" />
                    </div>
                  </div>

                  <div class="form-check d-flex justify-content-center mb-5">
                    <input class="form-check-input me-2" type="checkbox" value="" id="form2Example3c" />
                    <label class="form-check-label" for="form2Example3">
                      I agree all statements in <a href="#!">Terms of service</a>
                    </label>
                  </div>

                <div class="d-flex justify-content-center">
                  <div class="d-flex justify-content-center mx-3 mb-3 mb-lg-4">
                      <a href="../buyer/dashboard.php" data-mdb-button-init data-mdb-ripple-init class="btn btn-white btn-lg">Back</a>
                  </div>

                  <div class="d-flex justify-content-center mb-3 mb-lg-4">
                    <button type="submit" data-mdb-button-init data-mdb-ripple-init class="btn btn-primary btn-lg" name="submit">Register</button>
                  </div>
                </div>
                  
                </div>
                <div class="col-md-10 col-lg-6 col-xl-7 d-flex flex-column align-items-center order-1 order-lg-2">
                    
                    <img src="../assets/images/seller/Example.png"
                    class="rounded-circle border border-dark" alt="Sample image" width="250px" height="250px">
                    <input type="file" name="picture" id="picture" class="d-none">
                    
                    <label for="picture" class="btn btn-primary btn-md h-100 mt-2">Edit</label>
                </div>
            </form>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
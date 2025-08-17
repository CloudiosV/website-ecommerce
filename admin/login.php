<?php
session_start();
require '../includes/config.php';

// echo password_hash('123', PASSWORD_DEFAULT); die;

$error = false;

if(isset($_COOKIE['admin_id']) && isset($_COOKIE['admin_key'])){
    $id = $_COOKIE['admin_id'];
    $key = $_COOKIE['admin_key'];

    $result = mysqli_query($conn, "SELECT name FROM tb_admins where id = $id");
    $row = mysqli_fetch_array($result);

    // cek cookie dan name
    if($key === hash('sha256', $row['name'])){
        $_SESSION['admin_login'] = true;
    }
}

if(isset($_SESSION['admin_login'])){
    header("Location: dashboard.php");
    exit;
}

if(isset($_POST['submit_admin'])){
    $email = $_POST["email"];
    $password = $_POST["password"];

    $res = mysqli_query($conn, "SELECT * FROM tb_admins WHERE email = '$email'");

    if(mysqli_num_rows($res) == 1){
        // cek password
        $row = mysqli_fetch_array($res);
        if(password_verify($password, $row['password'])){
            $_SESSION['admin_id'] = $row['id'];
            // cek apakah akun admin itu aktif
            if($row['is_active']) {
                // set session
                $_SESSION['admin_login'] = true;

                // cek remember me
                if(isset($_POST['remember_admin'])){
                    setcookie('admin_id', $row['id'], time()+60*60*24);
                    setcookie('admin_key', hash('sha256', $row['name']), time()+60*60*24);
                }

                header("Location: dashboard.php");
                exit;
            }
        }
    }
    
    $error = true;
}

$pageTitle = 'Log In';
require '../includes/header.php';

?>
<body class="bg-primary-custom">

    <section class="login-section d-flex align-items-center min-vh-100">
        <div class="container">
            <div class="row justify-content-center align-items-center">
                <div class="col-xl-10">
                    <div class="card shadow rounded-3 bg-secondary-custom">
                        <div class="row g-0">
                        <!-- Left: Login form -->
                        <div class="col-lg-6">
                            <div class="card-body p-5">
                            <div class="text-center mb-4">
                                <img src="../assets/images/auth/Logo Intel Cloud.png" alt="logo" style="width: 120px;" />
                                <h4 class="mt-3 text-primary-custom">We are The IntelCloud Team</h4>
                            </div>

                            <form action="" method="post">
                                <p class="text-center text-secondary-custom">Please login to your account as Admin</p>

                                <div class="mb-3">
                                    <label for="email" class="form-label text-primary-custom">Email</label>
                                    <input type="email" id="email" class="form-control" placeholder="Email or phone number" name="email">
                                </div>

                                <div class="mb-4">
                                    <label for="password" class="form-label text-primary-custom">Password</label>
                                    <input type="password" id="password" class="form-control" name="password">
                                </div>

                                <div class="mb-4">
                                    <input type="checkbox" id="remember" class="form-check-input" name="remember_admin">
                                    <label for="remember" class="form-label text-primary-custom">Remember Me</label>
                                </div>

                                <div class="d-grid gap-2 mb-3">
                                    <button type="submit" class="btn bg-ascent fw-bold" name="submit_admin">Log in</button>
                                </div>

                                <p class="text-secondary-custom text-center">Or</p>

                                <a class="btn btn-md bg-ascent d-flex align-items-center justify-content-center">
                                    <p class="text-ascent fw-bold mb-0 me-2">Sign in with Google</p>
                                    <img src="../assets/images/auth/Google.png" width="25px" height="25px">  
                                </a>

                                <div>

                                </div>

                            </form>
                            </div>
                        </div>

                        <!-- Right: Image/text -->
                        <div class="col-lg-6 d-flex align-items-center login-image p-5">
                            <div>
                            <h4 class="mb-3 text-primary-custom">We are more than just a company</h4>
                            <p class="small mb-0 text-secondary-custom">
                                Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod tempor incididunt ut labore
                                et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut
                                aliquip ex ea commodo consequat.
                            </p>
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
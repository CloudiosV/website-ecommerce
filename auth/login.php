<?php
session_start();
require 'function.php';

if(isset($_COOKIE['id']) && isset($_COOKIE['key'])){
    $id = $_COOKIE['id'];
    $key = $_COOKIE['key'];

    $result = mysqli_query($conn, "SELECT name FROM tb_users where id = $id");
    $row = mysqli_fetch_array($result);

    // cek cookie dan name
    if($key === hash('sha256', $row['name'])){
        $_SESSION['login'] = true;
    }
}

if(isset($_SESSION['login'])){
    header("Location: ../buyer/dashboard.php");
    exit;
}

if(isset($_POST['submit'])){
    $email = $_POST["email"];
    $password = $_POST["password"];

    $res = mysqli_query($conn, "SELECT * FROM tb_users WHERE email = '$email'");

    // cek name
    if(mysqli_num_rows($res) == 1){
        // cek password
        $row = mysqli_fetch_array($res);
        if(password_verify($password, $row['password'])){
            // set session
            $_SESSION['login'] = true;
            $_SESSION['user_id'] = $row['id'];

            // cek remember me
            if(isset($_POST['remember'])){
                setcookie('id', $row['id'], time()+60*60*24);
                setcookie('key', hash('sha256', $row['name']), time()+60*60*24);
            }

            header("Location: ../buyer/dashboard.php");
            exit;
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
                                <p class="text-center text-secondary-custom">Please login to your account</p>

                                <div class="mb-3">
                                    <label for="email" class="form-label text-primary-custom">Email</label>
                                    <input type="email" id="email" class="form-control" placeholder="Email or phone number" name="email">
                                </div>

                                <div class="mb-4">
                                    <label for="password" class="form-label text-primary-custom">Password</label>
                                    <input type="password" id="password" class="form-control" name="password">
                                </div>

                                <div class="mb-4">
                                    <input type="checkbox" id="remember" class="form-check-input" name="remember">
                                    <label for="remember" class="form-label text-primary-custom">Remember Me</label>
                                </div>

                                <div class="d-grid gap-2 mb-3">
                                    <button type="submit" class="btn bg-ascent fw-bold" name="submit">Log in</button>
                                </div>

                                <div class="d-flex justify-content-between">
                                    <a href="#" class="text-muted text-secondary-custom">Forgot password?</a>
                                    <a href="register.php" class="text-muted text-secondary-custom">Don't have an account?</a>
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
<?php

require '../includes/config.php';

function register($data){
    global $conn;

    $name = strtolower(stripslashes($data['name']));    
    $email = htmlspecialchars($data['email']);
    $password = mysqli_real_escape_string($conn, $data['password']);
    $password2 = mysqli_real_escape_string($conn, $data['password2']);

    $userEmailExists = mysqli_query($conn, "SELECT * FROM tb_users WHERE email = '$email'");
    $userNameExists = mysqli_query($conn, "SELECT * FROM tb_users WHERE name = '$name'");

    if(mysqli_fetch_array($userEmailExists)){
        echo "<script>
        alert('Email sudah pernah dipakai');
        </script>";
        return false;
    }
    
    if(mysqli_fetch_array($userNameExists)){
        echo "<script>
        alert('Username sudah pernah dipakai');
        </script>";
        return false;
    }

    if($password != $password2){
        echo "<script>
        alert('Konfirmasi password tidak sesuai');
        </script>";
        return false;
    }

    $password = password_hash($password, PASSWORD_DEFAULT);

    date_default_timezone_set("Asia/Pontianak");
    $datetime = date("Y-m-d H:i:s");

    mysqli_query($conn, "INSERT INTO tb_users(name, email, password) VALUES ('$name','$email','$password')");

    $userID = mysqli_insert_id($conn);

    mysqli_query($conn, "INSERT INTO tb_pembeli(user_id, username) VALUES ('$userID', '$name')");

    return mysqli_affected_rows($conn);
}

// function resetPass($data){
//     global $conn;

//     $email = $_POST['email'];
//     $password = $_POST['password'];
//     $password2 = $_POST['password2'];
// }

?>
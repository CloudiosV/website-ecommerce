<?php
session_start();
require '../includes/config.php';

// function tambah($data){
//     global $conn;
//     $nrp = htmlspecialchars($data['nrp']);
//     $nama = htmlspecialchars($data['nama']);
//     $email = htmlspecialchars($data['email']);
//     $jurusan = htmlspecialchars($data['jurusan']);

//     //upload gambar
//     $gambar = upload();

//     if(!$gambar){
//         return false;
//     }

//     $query = "INSERT INTO mahasiswa(nrp,nama,email,jurusan,gambar) VALUES ('$nrp','$nama','$email','$jurusan','$gambar')";

//     mysqli_query($conn, $query);

//     return mysqli_affected_rows($conn);
// }


function registrasi($data){
    global $conn;
    
    $sellerName = strtolower(stripslashes($data['seller']));
    $sellerDescription = htmlspecialchars($data['description']);

    if(isset($_SESSION['user_id'])) {
        $userID = $_SESSION['user_id'];
    }

    $sellerPicture = upload();

    if(!$sellerPicture) {
        return false;
    }
    
    // cek nama toko sudah ada atau belum
    $result = mysqli_query($conn, "SELECT seller_name from tb_penjual WHERE seller_name = '$sellerName'");
    
    if(mysqli_fetch_array($result)){
        echo "<script>
        alert('Nama toko sudah terdaftar! Tolong gunakan username lain.');
        </script>";
        return false;
    }
    
    // tambahkan seller ke database
    mysqli_query($conn, "INSERT INTO tb_penjual(user_id, seller_name, seller_logo, description, is_active) VALUES ('$userID', '$sellerName', '$sellerPicture', '$sellerDescription', 0)");
    
    return mysqli_affected_rows($conn);
}

function upload(){
    $namaFile = $_FILES['picture']['name'];
    $ukuranFile = $_FILES['picture']['size'];
    $error = $_FILES['picture']['error'];
    $tmpName = $_FILES['picture']['tmp_name'];

    // cek apakah ada gambar yang diupload
    if($error === 4){
        echo "<script>
        alert('tolong pilih gambar terlebih dahulu!');
        </script>";
        return false;
    }

    // apakah yang diupload itu gambar atau bukan
    $ekstensiGambarValid = ['jpg','jpeg','png'];
    $ekstensiGambar = explode('.', $namaFile);
    $ekstensiGambar = strtolower(end($ekstensiGambar));
    if(!in_array($ekstensiGambar, $ekstensiGambarValid)){
        echo "<script>
        alert('tolong upload gambar yang valid!');
        </script>";
        return false;
    }

    // cek ukuran gambar itu
    if($ukuranFile > 10000000){
        echo "<script>
        alert('ukuran gambar terlalu besar!');
        </script>";
        return false;
    }

    // gambar siap diupload jika lolos pengecekan
    // generate nama random
    $namaFileBaru = uniqid();
    $namaFileBaru .= ".";
    $namaFileBaru .= $ekstensiGambar;

    move_uploaded_file($tmpName, '../assets/images/seller/' . $namaFileBaru);

    return $namaFileBaru;
}
?>
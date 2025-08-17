<?php
session_start();
require "../../includes/config.php";

function query($query){
    global $conn;
    $res = mysqli_query($conn, $query);
    $rows = [];
    while($row = mysqli_fetch_array($res)){
        $rows[] = $row;
    }
    return $rows;
}

function tambah($data){
    global $conn;
    $name = htmlspecialchars($data['name']);
    $description = htmlspecialchars($data['description']);
    $stock = htmlspecialchars($data['stock']);
    $price = htmlspecialchars($data['price']);
    $userID = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : 0;

    $picture = upload();

    if(!$picture){
        return false;
    }

    $query = "INSERT INTO tb_products(user_id,product_name,description,price,stock,image) VALUES ('$userID','$name','$description','$price','$stock','$picture')";

    mysqli_query($conn, $query);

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
    $namaFileBaru = '../../assets/images/seller/products/' . $namaFileBaru;

    move_uploaded_file($tmpName, $namaFileBaru);

    return $namaFileBaru;
}

function hapus($id){
    global $conn;

    $query = "DELETE FROM tb_products WHERE id = $id";
    mysqli_query($conn, $query);

    return mysqli_affected_rows($conn);
}

function ubah($data){
    global $conn;

    $id = $data['id'];
    $name = htmlspecialchars($data['name']);
    $description = htmlspecialchars($data['description']);
    $stock = htmlspecialchars($data['stock']);
    $price = htmlspecialchars($data['price']);
    $oldPicture = htmlspecialchars($data['oldPicture']);

    if($_FILES['picture']['error'] === 4){
        $picture = $oldPicture;
    }else{
        $picture = upload();
    }


    $query = "UPDATE tb_products SET
        product_name = '$name',
        description = '$description',
        price = '$price',
        stock = '$stock',
        image = '$picture'
        WHERE id = $id;
    ";

    mysqli_query($conn, $query);

    return mysqli_affected_rows($conn);
}


<?php
$conn = mysqli_connect('localhost','root','','dbicloud');

if(!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
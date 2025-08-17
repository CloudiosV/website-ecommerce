<?php
session_start();
require "../includes/config.php";

function query($query){
    global $conn;
    $res = mysqli_query($conn, $query);
    $rows = [];
    while($row = mysqli_fetch_array($res)){
        $rows[] = $row;
    }
    return $rows;
}
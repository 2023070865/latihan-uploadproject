<?php
$koneksi = mysqli_connect("localhost", "root","mysql","form");
echo "Koneksi data berhasil";

//cek koneksi//
if(mysqli_connect_error()){
    echo "Koneksi database gagal : " + mysqli_connect_error();
}

?>
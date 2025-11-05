<?php
    include 'koneksi.php';

    if(isset($_POST['register'])){
        $username = $_POST['username'];

        $nama = $_POST['nama_lengkap']; //menangkap nama lengkap dari form
        $password = password_hash($_POST['password'], PASSWORD_DEFAULT); //

        //simpan data ke database
        $query = "INSERT INTO user (username, password, nama_lengkap) VALUES ('$username', '$password', '$nama')";
        $result - mysqli_query($koneksi, $query);

        if($result){
            echo "<script>alert('registrasi berhasil silahkan login.');
            window.location='login.php';</script>";
        } else{
            echo "Gagal mendaftar!";
        }
    }
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="coba.css">
</head>

<body>
    <div class = "conflog">
        <h2>Resgistrasi</h2>
        <form method ="POST">
            <fieldset>
                <table>
                    <tr>
                        <td>
                            <label for = "nama_lengkap">Masukkan Nama Lengkap</label>
                        </td>

                        <td>
                            <label>:</label>
                        </td>
                        <td>
                            <input type = "text" name = "nama_lengkap" placeholder = "Nama Lengkap" required><br>
                        </td>
                    </tr>
            
                    <tr>
                        <td>
                            <label for = "username">Masukkan Username </label>
                        </td>
                        <td>
                            <label>:</label>
                        </td>
                        <td>
                            <input type = "text" name = "username" placeholder = "username" required><br>
                            <!-- Place holder berupa nama yang terdapat dalam input tersebut yang memberi nama
                            required itu berupa harus memasukkan data ke dalam inpute tersebut sebelum safe supaya tidak null-->
                        </td>
                    </tr>
                    
                    <tr>
                        <td>
                            <label for = "password">Masukkan Password </label>
                        </td>
                        <td>
                            <label>:</label>
                        </td>
                        <td>
                            <input type = "text" name = "password" placeholder = "password" required><br>
                        </td>
                    </tr>
                
                </table>
                    <tr colspan = "3" style= "text-align: right;">
                        <td>
                            <button type = "submit" name = "login">Register</button>
                        </td>
                    </tr>
                
            </fieldset>
        </form>
        <a href = "login.php">Login di sini</a> 
    </div>
</body>
</html>
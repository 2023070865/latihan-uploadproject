<?php
    include 'koneksi.php';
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
    <h2>login</h2>
    <form method ="POST">
        <fieldset>
            <table>
            <tr>
                <td>
                    <label style = "text-align: left;" for = "username">Masukkan Username </label>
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
            <tr colspan = "3" style= "text-align: right;" >
                <td>
                    <button type = "submit" name = "login">Login</button>
                </td>
            </tr>

        </fieldset>
    </form>
    <p><h3>Regis disini |</h3><a href = "registrasi.php">Resgistrasi</a></p>
</div>
</body>
</html>
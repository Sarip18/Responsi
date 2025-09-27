<?php
$koneksi = mysqli_connect ('localhost','root','' ,'alat_kemping');

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>tugas modul 1 pemweb login</title> 
    <link rel="stylesheet" href="style.css"/>
</head>
<body>
<div class="footer">
        <h1 class ="merek">PENYEWAAN ALAT CAMPING</h1>
    </div>

    <h2 class ="daftar_login" >Login</h2>

    <div class="form-container">
    <form action="login.php" method="post">

        <input class="form-input"  type="text" name="username" placeholder="username">
        <br>
        <input class="form-input"  type="password" name="password" placeholder="password">
        <br>
        <button class="form-submit" type="submit"> 

        login

        </button>
        </form>
        </div>
</body>
</html>

<?php
if(isset($_POST["username"])){
    $username= $_POST["username"];
    $password= $_POST["password"];

    $query = "SELECT * FROM users WHERE username='$username' AND password= '$password' ";
    $hasil = mysqli_query($koneksi, $query);
    $hitung = mysqli_num_rows($hasil);
    echo $hitung;

    if ($hitung){

        header("location: index.php");
    } else {
        echo "Mohon maaf kamu belum terdaftar !! Silahkan daftar terlebih dahulu";
    }
}

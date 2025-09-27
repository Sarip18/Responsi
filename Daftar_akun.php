<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PENYEWAAN ALAT CAMPING</title>
    <link rel="stylesheet" href="style.css"/>
</head>
<body>
<div class="footer">
        <h1 class ="merek">PENYEWAAN ALAT CAMPING</h1>
    </div>

    <h2 class ="daftar_login" >Daftar Akun</h2>
    <div class="form-container">
        <form class="form" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" method="post">
            <label class="form-label" for="nama">Nama:</label><br>
            <input class="form-input" type="text" id="nama" name="nama"><br>

            <label class="form-label" for="username">Username:</label><br>
            <input class="form-input" type="text" id="username" name="username"><br>

            <label class="form-label" for="password">Password:</label><br>
            <input class="form-input" type="password" id="password" name="password"><br>

            <label class="form-label" for="telepon">Telepon:</label><br>
            <input class="form-input" type="text" id="telepon" name="telepon"><br><br>

            <input class="form-submit" type="submit" value="Submit">
            <a href="login.php"><button class="form-submit" type="button">Login</button></a>
        </form>
    </div>
</body>
</html>
<?php

// Koneksi ke database
include 'connection.php'; // Periksa nama file yang benar untuk koneksi database Anda

// Memastikan koneksi berhasil
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Mendapatkan nilai dari form
    $nama = isset($_POST["nama"]) ? $_POST["nama"] : '';
    $username = isset($_POST["username"]) ? $_POST["username"] : '';
    $password = isset($_POST["password"]) ? $_POST["password"] : '';
    $telepon = isset($_POST["telepon"]) ? $_POST["telepon"] : '';
  
    // Pastikan semua variabel tidak kosong sebelum menjalankan query
    if ($nama && $username && $password && $telepon) {
        // Memanggil stored procedure Insert_Data_Pegawai
        $sql = "CALL tambah_users('$nama', '$username', '$password', '$telepon')";
        if ($conn->query($sql) === TRUE) {
            echo "Data pegawai berhasil ditambahkan";
        } else {
            echo "Error: " . $conn->error;
        }
    } else {
        echo "Semua field harus diisi.";
    }
}
?>
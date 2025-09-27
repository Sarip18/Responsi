<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pencarian Alat Camping</title>
    <link rel="stylesheet" href="style.css"/>
</head>
<body>
<div class="footer">
    <h1>PENYEWAAN ALAT CAMPING</h1>
</div>
<div class="Navbar">
    <ul class="ul-Navbar">
        <li class="li-navbar"><a href="users.php">USERS</a></li>
        <li class="li-navbar"><a href="Alat_camping.php">ALAT CAMPING</a></li>
        <li class="li-navbar"><a href="penyewaan.php">PEYEWAAN</a></li>
        <li class="li-navbar"><a href="pembayaran.php">PEMBAYARAN</a></li>
        <li class="li-navbar"><a href="pencarian_alat.php">PENCARIAN ALAT</a></li>
        <li class="li-navbar"><a href="logout.php">LOG OUT</a></li>
    </ul>
</div>

<h2 class="judul">Pencarian Alat Camping</h2>
<div class="form-container">
    <form class="form" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" method="post">
        <label class="form-label" for="nama_alat">Nama Alat:</label><br>
        <input class="form-input" type="text" id="nama_alat" name="nama_alat" required><br><br>
        <input class="form-submit" type="submit" value="Cari">
    </form>
</div>
<?php
include 'connection.php';

// Memeriksa koneksi
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

// Menangkap data dari form pencarian
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['nama_alat'])) {
    $nama_alat = $_POST['nama_alat'];

    // Memanggil fungsi Cari_Alat_Kemping
    $sql = "SELECT Cari_Alat_Kemping(?) AS id_alat";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $nama_alat);

    if ($stmt->execute()) {
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();
        $id_alat = $row["id_alat"];

        if ($id_alat) {
            // Tampilkan data alat kemping
            $sql_alat = "SELECT * FROM alat_camping WHERE Id_alat = ?";
            $stmt_alat = $conn->prepare($sql_alat);
            $stmt_alat->bind_param("i", $id_alat);
            if ($stmt_alat->execute()) {
                $result_alat = $stmt_alat->get_result();
                if ($result_alat->num_rows > 0) {
                    echo "<table>";
                    echo "<tr><th>Id Alat</th><th>Nama Alat</th><th>Harga Sewa</th><th>Stok</th></tr>";
                    while ($row_alat = $result_alat->fetch_assoc()) {
                        echo "<tr>";
                        echo "<td>".$row_alat["Id_alat"]."</td>";
                        echo "<td>".$row_alat["Nama_alat"]."</td>";
                        echo "<td>".$row_alat["Harga_sewa"]."</td>";
                        echo "<td>".$row_alat["Stok"]."</td>";
                        echo "</tr>";
                    }
                    echo "</table>";
                } else {
                    echo "Tidak ada hasil yang ditemukan.";
                }
            } else {
                echo "Error: " . $stmt_alat->error;
            }
            $stmt_alat->close();
        } else {
            echo "Alat kemping dengan nama '$nama_alat' tidak ditemukan.";
        }
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
}

$conn->close();
?>



</body>
</html>

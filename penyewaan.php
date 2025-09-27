<?php
include 'connection.php';

// Memeriksa koneksi
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

// Menangkap data dari form
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Menangkap data dari form penyewaan
    if (isset($_POST['Id_alat'], $_POST['Id_users'], $_POST['Jumlah'], $_POST['Tanggal_sewa'], $_POST['Tanggal_pengembalian'], $_POST['Total_harga'])) {
        $Id_alat = $_POST['Id_alat'];
        $Id_users = $_POST['Id_users'];
        $Jumlah = $_POST['Jumlah'];
        $Tanggal_sewa = $_POST['Tanggal_sewa'];
        $Tanggal_pengembalian = $_POST['Tanggal_pengembalian'];
        $Total_harga = $_POST['Total_harga'];

        // Mengeksekusi procedure
        $stmt = $conn->prepare("CALL insert_penyewaan_manual(?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("siissd", $Id_alat, $Id_users, $Jumlah, $Tanggal_sewa, $Tanggal_pengembalian, $Total_harga);

        if ($stmt->execute()) {
            echo "Data penyewaan berhasil dimasukkan.";
        } else {
            echo "Error: " . $stmt->error;
        }

        $stmt->close();
    }

    // Menangkap data dari form update penyewaan
    if (isset($_POST['id_penyewaan'], $_POST['id_alat'], $_POST['id_users'], $_POST['jumlah'], $_POST['tanggal_sewa'], $_POST['tanggal_pengembalian'], $_POST['total_harga'])) {
        $id_penyewaan = $_POST['id_penyewaan'];
        $id_alat = $_POST['id_alat'];
        $id_users = $_POST['id_users'];
        $jumlah = $_POST['jumlah'];
        $tanggal_sewa = $_POST['tanggal_sewa'];
        $tanggal_pengembalian = $_POST['tanggal_pengembalian'];
        $total_harga = $_POST['total_harga'];

        // Memanggil prosedur penyimpanan untuk memperbarui data
        $stmt = $conn->prepare("CALL Update_Penyewaan(?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ississi", $id_penyewaan, $id_alat, $id_users, $jumlah, $tanggal_sewa, $tanggal_pengembalian, $total_harga);

        if ($stmt->execute()) {
            echo "Data penyewaan berhasil diperbarui.";
        } else {
            echo "Error: " . $stmt->error;
        }

        $stmt->close();
    }
}


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Penyewaan Manual</title>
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

<h2 class="judul">Form Penyewaan Manual</h2>
<div class="form-container">
    <form class="form" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" method="post">
        <label class="form-label" for="Id_alat">ID Alat:</label><br>
        <input class="form-input" type="text" id="Id_alat" name="Id_alat" required><br>

        <label class="form-label" for="Id_users">ID Users:</label><br>
        <input class="form-input" type="text" id="Id_users" name="Id_users" required><br>

        <label class="form-label" for="Jumlah">Jumlah:</label><br>
        <input class="form-input" type="text" id="Jumlah" name="Jumlah" required><br>

        <label class="form-label" for="Tanggal_sewa">Tanggal Sewa:</label><br>
        <input class="form-input" type="date" id="Tanggal_sewa" name="Tanggal_sewa" required><br>

        <label class="form-label" for="Tanggal_pengembalian">Tanggal Pengembalian:</label><br>
        <input class="form-input" type="date" id="Tanggal_pengembalian" name="Tanggal_pengembalian" required><br>

        <label class="form-label" for="Total_harga">Total Harga:</label><br>
        <input class="form-input" type="text" id="Total_harga" name="Total_harga" required><br><br>

        <input class="form-submit" type="submit" value="Submit">
    </form>
</div>

<h2 class="judul">Update Data Penyewaan</h2>
<div class="form-container">
    <form class="form" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" method="post">
        <label class="form-label" for="id_penyewaan">ID Penyewaan:</label><br>
        <input class="form-input" type="text" id="id_penyewaan" name="id_penyewaan" required><br>

        <label class="form-label" for="id_alat">ID Alat:</label><br>
        <input class="form-input" type="text" id="id_alat" name="id_alat" required><br>

        <label class="form-label" for="id_users">ID Users:</label><br>
        <input class="form-input" type="text" id="id_users" name="id_users" required><br>

        <label class="form-label" for="jumlah">Jumlah:</label><br>
        <input class="form-input" type="text" id="jumlah" name="jumlah" required><br>

        <label class="form-label" for="tanggal_sewa">Tanggal Sewa:</label><br>
        <input class="form-input" type="date" id="tanggal_sewa" name="tanggal_sewa" required><br>

        <label class="form-label" for="tanggal_pengembalian">Tanggal Pengembalian:</label><br>
        <input class="form-input" type="date" id="tanggal_pengembalian" name="tanggal_pengembalian" required><br>

        <label class="form-label" for="total_harga">Total Harga:</label><br>
        <input class="form-input" type="text" id="total_harga" name="total_harga" required><br><br>

        <input class="form-submit" type="submit" value="Update">
    </form>
</div>

<h2 class="judul">Tabel Penyewaan</h2>

<table>
    <tr>
        <th>Id Penyewaan</th>
        <th>Id Alat</th>
        <th>Id Users</th>
        <th>Jumlah</th>
        <th>Tanggal Sewa</th>
        <th>Tanggal Pengembalian</th>
        <th>Total Harga</th>
    </tr>
  
    <?php
    include 'connection.php'; // Menghubungkan ke database

    // Query untuk mengambil data dari tabel penyewaan
    $sql = "SELECT Id_penyewaan, Id_alat, Id_users, Jumlah, Tanggal_sewa, Tanggal_pengembalian, Total_harga FROM penyewaan";
    $result = $conn->query($sql);

    // Tampilkan data dalam tabel
    if ($result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            echo "<tr>";
            echo "<td>".$row["Id_penyewaan"]."</td>";
            echo "<td>".$row["Id_alat"]."</td>";
            echo "<td>".$row["Id_users"]."</td>";
            echo "<td>".$row["Jumlah"]."</td>";
            echo "<td>".$row["Tanggal_sewa"]."</td>";
            echo "<td>".$row["Tanggal_pengembalian"]."</td>";
            echo "<td>".$row["Total_harga"]."</td>";
            echo "</tr>";
        }
    } else {
        echo "<tr><td colspan='7'>0 results</td></tr>";
    }

    $conn->close();
    ?>
</table>

</body>
</html>

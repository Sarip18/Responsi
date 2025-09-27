<?php
include 'connection.php';

// Memeriksa koneksi
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

// Update Pembayaran
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update'])) {
    $id_pembayaran = $_POST['id_pembayaran'];
    $id_penyewaan = $_POST['id_penyewaan'];
    $tanggal_pembayaran = $_POST['tanggal_pembayaran'];
    $total_pembayaran = $_POST['total_pembayaran'];

    $stmt = $conn->prepare("CALL Update_Pembayaran(?, ?, ?, ?)");
    $stmt->bind_param("iisd", $id_pembayaran, $id_penyewaan, $tanggal_pembayaran, $total_pembayaran);

    if ($stmt->execute()) {
        echo "Data pembayaran berhasil diperbarui.";
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
}

// Delete Pembayaran
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['delete'])) {
    $id_pembayaran = $_POST['id_pembayaran'];

    $stmt = $conn->prepare("CALL Delete_Pembayaran(?)");
    $stmt->bind_param("i", $id_pembayaran);

    if ($stmt->execute()) {
        echo "Data pembayaran berhasil dihapus.";
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Update dan Delete Pembayaran</title>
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

<h2 class="judul">Update Pembayaran</h2>
<div class="form-container">
    <form class="form" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" method="post">
        <label class="form-label" for="id_pembayaran">ID Pembayaran:</label><br>
        <input class="form-input" type="text" id="id_pembayaran" name="id_pembayaran" required><br>

        <label class="form-label" for="id_penyewaan">ID Penyewaan:</label><br>
        <input class="form-input" type="text" id="id_penyewaan" name="id_penyewaan" required><br>

        <label class="form-label" for="tanggal_pembayaran">Tanggal Pembayaran:</label><br>
        <input class="form-input" type="date" id="tanggal_pembayaran" name="tanggal_pembayaran" required><br>

        <label class="form-label" for="total_pembayaran">Total Pembayaran:</label><br>
        <input class="form-input" type="text" id="total_pembayaran" name="total_pembayaran" required><br><br>

        <input class="form-submit" type="submit" name="update" value="Update">
    </form>
</div>

<h2 class="judul">Delete Pembayaran</h2>
<div class="form-container">
    <form class="form" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" method="post">
        <label class="form-label" for="id_pembayaran_delete">ID Pembayaran:</label><br>
        <input class="form-input" type="text" id="id_pembayaran_delete" name="id_pembayaran" required><br><br>

        <input class="form-submit" type="submit" name="delete" value="Delete">
    </form>
</div>

<h2 class="judul">Tabel Pembayaran</h2>

<table>
    <tr>
        <th>Id Pembayaran</th>
        <th>Id Penyewaan</th>
        <th>Tanggal Pembayaran</th>
        <th>Total Pembayaran</th>
    </tr>
  
    <?php

    // Query untuk mengambil data dari tabel pembayaran
    $sql = "SELECT Id_pembayaran, Id_penyewaan, Tanggal_pembayaran, Total_pembayaran FROM pembayaran";
    $result = $conn->query($sql);

    // Tampilkan data dalam tabel
    if ($result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            echo "<tr>";
            echo "<td>".$row["Id_pembayaran"]."</td>";
            echo "<td>".$row["Id_penyewaan"]."</td>";
            echo "<td>".$row["Tanggal_pembayaran"]."</td>";
            echo "<td>".$row["Total_pembayaran"]."</td>";
            echo "</tr>";
        }
    } else {
        echo "<tr><td colspan='4'>0 results</td></tr>";
    }

    
    ?>
</table>

</body>
</html>

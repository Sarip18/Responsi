<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Alat Camping</title>
    <link rel="stylesheet" href="style.css"/>
</head>
<body>
<div class="footer">
    <h1 class ="merek">PENYEWAAN ALAT CAMPING</h1>
</div>
<div class="Navbar">
    <ul class="ul-Navbar">
        <li class="li-navbar"><a href="users.php">USERS</a></li>
        <li class="li-navbar"><a href="alat_camping.php">ALAT CAMPING</a></li>
        <li class="li-navbar"><a href="penyewaan.php">PEYEWAAN</a></li>
        <li class="li-navbar"><a href="pembayaran.php">PEMBAYARAN</a></li>
        <li class="li-navbar"><a href="pencarian_alat.php">PENCARIAN ALAT</a></li>
        <li class="li-navbar"><a href="logout.php">LOG OUT</a></li>
    </ul>
</div>

<h2 class="judul">Data Alat Camping</h2>

<?php
include 'connection.php';

// Periksa koneksi
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

$id_alat = '';
$nama_alat = '';
$harga_sewa = '';
$stok = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $action = $_POST['action'];

    if ($action == 'create' || $action == 'update') {
        $nama_alat = $_POST['nama_alat'];
        $harga_sewa = $_POST['harga_sewa'];
        $stok = $_POST['stok'];

        if ($action == 'create') {
            $sql = "INSERT INTO alat_camping (Nama_alat, Harga_sewa, Stok) VALUES ('$nama_alat', '$harga_sewa', '$stok')";
        } elseif ($action == 'update') {
            $id_alat = $_POST['id_alat'];
            $sql = "UPDATE alat_camping SET Nama_alat='$nama_alat', Harga_sewa='$harga_sewa', Stok='$stok' WHERE Id_alat='$id_alat'";
        }

        if ($conn->query($sql) === TRUE) {
            echo "Record berhasil diupdate";
        } else {
            echo "Error: " . $sql . "<br>" . $conn->error;
        }
    } elseif ($action == 'delete') {
        $id_alat = $_POST['id_alat'];
        $sql = "DELETE FROM alat_camping WHERE Id_alat='$id_alat'";
        if ($conn->query($sql) === TRUE) {
            echo "Record berhasil dihapus";
        } else {
            echo "Error: " . $sql . "<br>" . $conn->error;
        }
    } elseif ($action == 'edit') {
        $id_alat = $_POST['id_alat'];
        $sql = "SELECT * FROM alat_camping WHERE Id_alat='$id_alat'";
        $result = $conn->query($sql);
        if ($result->num_rows > 0) {
            $row = $result->fetch_assoc();
            $nama_alat = $row['Nama_alat'];
            $harga_sewa = $row['Harga_sewa'];
            $stok = $row['Stok'];
        }
    }
}
?>

<!-- Formulir untuk Create dan Update data -->
<form action="alat_camping.php" method="POST">
    <input type="hidden" name="id_alat" id="id_alat" value="<?php echo $id_alat; ?>">
    <label for="nama_alat">Nama Alat:</label>
    <input type="text" name="nama_alat" id="nama_alat" value="<?php echo $nama_alat; ?>" required>
    <label for="harga_sewa">Harga Sewa:</label>
    <input type="number" name="harga_sewa" id="harga_sewa" value="<?php echo $harga_sewa; ?>" required>
    <label for="stok">Stok:</label>
    <input type="number" name="stok" id="stok" value="<?php echo $stok; ?>" required>
    <button type="submit" name="action" value="create">Tambah</button>
    <button type="submit" name="action" value="update">Update</button>
</form>

<table>
    <tr>
        <th>ID Alat</th>
        <th>Nama Alat</th>
        <th>Harga Sewa</th>
        <th>Stok</th>
        <th>Aksi</th>
    </tr>

    <?php
    // Query untuk mengambil data dari tabel alat_camping
    $sql = "SELECT Id_alat, Nama_alat, Harga_sewa, Stok FROM alat_camping";
    $result = $conn->query($sql);

    // Tampilkan data dalam tabel
    if ($result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            echo "<tr>";
            echo "<td>".$row["Id_alat"]."</td>";
            echo "<td>".$row["Nama_alat"]."</td>";
            echo "<td>".$row["Harga_sewa"]."</td>";
            echo "<td>".$row["Stok"]."</td>";
            echo "<td>";
            echo "<form action='alat_camping.php' method='POST' style='display:inline;'>";
            echo "<input type='hidden' name='id_alat' value='".$row["Id_alat"]."'>";
            echo "<button type='submit' name='action' value='edit'>Edit</button>";
            echo "</form>";
            echo "<form action='alat_camping.php' method='POST' style='display:inline;'>";
            echo "<input type='hidden' name='id_alat' value='".$row["Id_alat"]."'>";
            echo "<button type='submit' name='action' value='delete'>Delete</button>";
            echo "</form>";
            echo "</td>";
            echo "</tr>";
        }
    } else {
        echo "<tr><td colspan='5'>0 results</td></tr>";
    }

    $conn->close();
    ?>
</table>

</body>
</html>

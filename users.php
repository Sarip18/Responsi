<?php
include 'connection.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tabel Penyewaan</title>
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
<h2 class="judul">DATA USERS</h2>

<table>
  <tr>
    <th>Id Users</th>
    <th>Nama</th>
    <th>Username</th>
    <th>Password</th>
    <th>Telepon</th>
  </tr>
  
  <?php
    // Query untuk mengambil data dari tabel users
    $sql = "SELECT Id_users, Nama, Username, Password, Telepon FROM users";
    $result = $conn->query($sql);

    // Tampilkan data dalam tabel
    if ($result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            echo "<tr>";
            echo "<td>".$row["Id_users"]."</td>";
            echo "<td>".$row["Nama"]."</td>";
            echo "<td>".$row["Username"]."</td>";
            echo "<td>".$row["Password"]."</td>";
            echo "<td>".$row["Telepon"]."</td>";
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

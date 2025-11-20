<?php
include 'config.php';

echo "<h3>Data Jenis Sanksi yang Ada di Database:</h3>";

$result = $koneksi->query("SELECT * FROM jenis_sanksi");
if ($result->num_rows > 0) {
    echo "<table border='1' cellpadding='8'>";
    echo "<tr><th>ID</th><th>Nama Sanksi</th><th>Deskripsi</th><th>Waktu Min</th><th>Waktu Max</th></tr>";
    while ($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>" . $row['id'] . "</td>";
        echo "<td>" . $row['nama_sanksi'] . "</td>";
        echo "<td>" . $row['deskripsi'] . "</td>";
        echo "<td>" . $row['waktu_min'] . "</td>";
        echo "<td>" . $row['waktu_max'] . "</td>";
        echo "</tr>";
    }
    echo "</table>";
} else {
    echo "<p>Tidak ada data jenis sanksi</p>";
}

echo "<h3>Data Pelanggaran yang Ada:</h3>";
$result2 = $koneksi->query("SELECT COUNT(*) as total FROM pelanggaran");
$total = $result2->fetch_assoc()['total'];
echo "<p>Total pelanggaran: " . $total . "</p>";
?>
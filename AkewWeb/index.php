<?php
include "Database.php";
include "motor.php";

$db = new Database();
$conn = $db->connect();

$mobil = new Motor($conn);
$data = $akew_motor->getAll();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Rental Mobil</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<h2>Daftar  Akew Motor </h2>

<div class="container">
<table>
    <tr>
        <th>ID</th>
        <th>Nama Motor</th>
        <th>Tipe</th>
        <th>Harga Sewa</th>
        <th>Status</th>
    </tr>

    <?php while ($row = $data->fetch_assoc()) : ?>
    <tr>
        <td><?= $row['id']; ?></td>
        <td><?= $row['nama_motor']; ?></td>
        <td><?= $row['tipe']; ?></td>
        <td>Rp <?= number_format($row['harga_sewa']); ?></td>
        <td class="<?= strtolower($row['status_motor']); ?>">
            <?= $row['status_motor']; ?>
        </td>
    </tr>
    <?php endwhile; ?>

</table>
</div>

</body>
</html>
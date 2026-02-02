<?php
// Harga ikan
$daftarIkan = [
    "Gurame" => 50000,
    "Lele" => 25000,
    "Nila" => 45000
];

$totalHarga = 0;
$diskon = 0;
$ikan = "";
$jumlah = 1;

if (isset($_POST['submit'])) {
    $ikan = $_POST['ikan'];
    $jumlah = (int) $_POST['jumlah'];
    $harga = $daftarIkan[$ikan];

    $totalHarga = $harga * $jumlah;

    if ($totalHarga > 100000) {
        $diskon = 0.1 * $totalHarga;
        $totalHarga -= $diskon;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Toko Ikan</title>
</head>
<body>

<h1>Detail Pembelian</h1>

<form method="post">
    <label>Jenis Ikan:</label><br>
    <select name="ikan">
        <?php foreach ($daftarIkan as $nama => $harga): ?>
            <option value="<?= $nama ?>" <?= ($ikan == $nama) ? 'selected' : '' ?>>
                <?= $nama ?> (Rp <?= number_format($harga) ?>/kg)
            </option>
        <?php endforeach; ?>
    </select>

    <br><br>

    <label>Jumlah (kg):</label><br>
    <input type="number" name="jumlah" value="<?= $jumlah ?>" min="1" required>

    <br><br>
    <button type="submit" name="submit">Hitung</button>
</form>

<?php if (isset($_POST['submit'])): ?>
    <hr>
    <p>Jenis Ikan: <?= $ikan ?></p>
    <p>Jumlah: <?= $jumlah ?> kg</p>

    <?php if ($diskon > 0): ?>
        <p>Diskon: Rp <?= number_format($diskon) ?></p>
        <p><b>Total Harga setelah diskon: Rp <?= number_format($totalHarga) ?></b></p>
    <?php else: ?>
        <p><b>Total Harga: Rp <?= number_format($totalHarga) ?></b></p>
    <?php endif; ?>
<?php endif; ?>

</body>
</html>

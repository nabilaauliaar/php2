<!DOCTYPE html>
<html>
<head>
    <title>Kalkulator Sederhana</title>
</head>
<body>
<h2>Kalkulator Sederhana</h2>

<form method="POST" action="">
    Bilangan 1: <input type="number" name="bil1" required><br><br>
    Bilangan 2: <input type="number" name="bil2" required><br><br>
    <input type="submit" name="tambah" value="Penjumlahan">
    <input type="submit" name="kurang" value="Pengurangan">
    <input type="submit" name="kali" value="Perkalian">
    <input type="submit" name="bagi" value="Pembagian">
</form>

<?php
function tambah($a, $b) { return $a + $b; }
function kurang($a, $b) { return $a - $b; }
function kali($a, $b) { return $a * $b; }
function bagi($a, $b) {
    if ($b == 0) return "Tidak dapat dibagi oleh 0";
    else return $a / $b;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $a = $_POST['bil1'];
    $b = $_POST['bil2'];

    if (isset($_POST['tambah'])) {
        $hasil = tambah($a, $b);
    } elseif (isset($_POST['kurang'])) {
        $hasil = kurang($a, $b);
    } elseif (isset($_POST['kali'])) {
        $hasil = kali($a, $b);
    } elseif (isset($_POST['bagi'])) {
        $hasil = bagi($a, $b);
    }

    echo "<h3>Hasil perhitungan: $hasil</h3>";
}
?>
</body>
</html>

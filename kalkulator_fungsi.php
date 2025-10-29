<!DOCTYPE html>
<html>
<head>
    <title>Kalkulator Sederhana</title>
</head>
<body>
<h2>Kalkulator Sederhana</h2>

<form method="POST" action="">
    Bilangan 1: <input type="number" name="a" required><br><br>
    Bilangan 2: <input type="number" name="b" required><br><br>

    <input type="submit" name="tambah" value="Penjumlahan">
    <input type="submit" name="kurang" value="Pengurangan">
    <input type="submit" name="kali" value="Perkalian">
    <input type="submit" name="bagi" value="Pembagian">
</form>
<br>

<?php
// Membuat fungsi operasi matematika
function tambah($x, $y) { return $x + $y; }
function kurang($x, $y) { return $x - $y; }
function kali($x, $y) { return $x * $y; }
function bagi($x, $y) {
    if ($y != 0) return $x / $y;
    else return "Tidak dapat dibagi dengan nol!";
}

// Proses hasil perhitungan
if ($_POST) {
    $a = $_POST['a'];
    $b = $_POST['b'];

    if (isset($_POST['tambah'])) {
        $hasil = tambah($a, $b);
        $op = "Penjumlahan";
    } elseif (isset($_POST['kurang'])) {
        $hasil = kurang($a, $b);
        $op = "Pengurangan";
    } elseif (isset($_POST['kali'])) {
        $hasil = kali($a, $b);
        $op = "Perkalian";
    } elseif (isset($_POST['bagi'])) {
        $hasil = bagi($a, $b);
        $op = "Pembagian";
    }

    echo "<h3>Hasil Perhitungan:</h3>";
    echo "$op dari $a dan $b adalah: <b>$hasil</b>";
}
?>
</body>
</html>

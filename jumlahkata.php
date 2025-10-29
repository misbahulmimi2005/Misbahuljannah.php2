<!DOCTYPE html>
<html>
<head>
    <title>Hitung Jumlah Karakter</title>
</head>
<body>
<h2>Hitung Jumlah Karakter</h2>

<form method="POST" action="">
    Masukkan kalimat: <input type="text" name="kalimat" size="40" required>
    <input type="submit" value="Hitung">
</form>

<?php
if (isset($_POST['kalimat'])) {
    $kalimat = $_POST['kalimat'];
    $jumlah = strlen($kalimat);

    echo "<h3>Hasil Perhitungan:</h3>";
    echo "Kalimat yang dimasukkan: <b>$kalimat</b><br>";
    echo "Jumlah karakter: <b>$jumlah</b>";
}
?>
</body>
</html>

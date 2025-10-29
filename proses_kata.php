<?php
if (isset($_POST['kalimat'])) {
    $kalimat = $_POST['kalimat'];
    $jumlah = strlen($kalimat);

    echo "<h2>Hasil Perhitungan</h2>";
    echo "Kalimat yang dimasukkan: <b>$kalimat</b><br>";
    echo "Jumlah karakter: <b>$jumlah</b>";
}
?>


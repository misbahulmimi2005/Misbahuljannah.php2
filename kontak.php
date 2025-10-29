<?php
$kontak = array(
    "Nama" => "Misabhuljannah",
    "Email" => "mimi2005@gmail.com",
    "Telepon" => "081245885557"
);

echo "<h2>Informasi Kontak</h2>";
foreach ($kontak as $key => $value) {
    echo "$key : $value <br>";
}
?>

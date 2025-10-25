<?php
$kontak = array(
    "Nama" => "Nabilah Auliah Rahman",
    "Email" => "nabilaauliaa04@gmail.com",
    "Telepon" => "0882019325156",
);

echo "<h2>Informasi Kontak</h2>";
foreach ($kontak as $key => $value) {
    echo "$key: $value <br>";
}
?>

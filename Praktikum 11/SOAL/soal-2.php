<?php
// Variabel untuk menghitung jumlah penyelesaian
$jumlah_penyelesaian = 0;

// Loop untuk mencari semua pasangan x, y, dan z yang memenuhi x + y + z = 25
for ($x = 1; $x <= 23; $x++) {
    for ($y = 1; $y <= 23; $y++) {
        for ($z = 1; $z <= 23; $z++) {
            if ($x + $y + $z == 25) {
                echo "x = $x, y = $y, z = $z <br />";
                $jumlah_penyelesaian++;  // Menambah jumlah penyelesaian
            }
        }
    }
}

// Menampilkan jumlah penyelesaian
echo "Jumlah penyelesaian: $jumlah_penyelesaian";
?>

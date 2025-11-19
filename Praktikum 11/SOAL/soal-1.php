<form method="post">
    Saldo Awal: <input type="number" name="saldo_awal" required><br>
    Jangka Waktu (N bulan): <input type="number" name="jangka_waktu" required><br>
    <input type="submit" value="Hitung Saldo Akhir">
</form>

<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $saldo_awal = $_POST['saldo_awal'];
    $jangka_waktu = $_POST['jangka_waktu'];
    $biaya_admin = 9000;

    // Proses perhitungan saldo
    for ($bulan = 1; $bulan <= $jangka_waktu; $bulan++) {
        // Hitung bunga
        if ($saldo_awal < 1100000) {
            $saldo_awal += $saldo_awal * 0.03; // bunga 3% untuk saldo < 1.100.000
        } else {
            $saldo_awal += $saldo_awal * 0.04; // bunga 4% untuk saldo >= 1.100.000
        }
        // Kurangi biaya administrasi setiap bulan
        $saldo_awal -= $biaya_admin;
    }

    echo "Saldo akhir setelah $jangka_waktu bulan adalah: Rp ". number_format($saldo_awal, 0, ',', '.');
}
?>

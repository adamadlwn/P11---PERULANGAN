<!DOCTYPE html>
<html>
    <head>
        <title>Soal 1 - Hitung Saldo Akhir</title>
    </head>
    <body>

        <h2>Hitung Saldo Akhir Setelah N Bulan</h2>

        <form method="post" action="">
            Saldo Awal (Rp): <input type="number" name="saldo_awal" required>
            <br>
            Jangka Waktu (bulan): <input type="number" name="n_bulan" required>
            <br><br>
            <input type="submit" value="Hitung">
        </form>

        <?php
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $saldo = $_POST['saldo_awal'];
            $n = $_POST['n_bulan'];

            $biaya_admin = 9000;

            for ($i = 1; $i <= $n; $i++) {
                // Tentukan bunga per tahun berdasarkan saldo saat ini
                if ($saldo < 1100000) {
                    $bunga_tahunan = 0.03; // 3%
                } else {
                    $bunga_tahunan = 0.04; // 4%
                }
                // Hitung bunga per bulan
                $bunga_bulan = ($bunga_tahunan / 12) * $saldo;

                // Update saldo dengan bunga dan kurangi biaya admin
                $saldo = $saldo + $bunga_bulan - $biaya_admin;
            }

            echo "<h3>Saldo akhir setelah $n bulan adalah: Rp " . number_format($saldo, 2, ',', '.') . "</h3>";
        }
        ?>

    </body>
</html>

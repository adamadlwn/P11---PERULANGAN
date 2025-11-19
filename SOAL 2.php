<!DOCTYPE html>
<html>
    <head>
        <title>Soal 2 - Pasangan Nilai x,y,z</title>
    </head>
    <body>

        <h2>Pasangan x, y, dan z yang memenuhi x + y + z = 25</h2>

        <?php
        $jumlah_penyelesaian = 0;

        for ($x = 1; $x <= 25; $x++) {
            for ($y = 1; $y <= 25; $y++) {
                for ($z = 1; $z <= 25; $z++) {
                    if ($x + $y + $z == 25) {
                        echo "x = $x, y = $y, z = $z<br>";
                        $jumlah_penyelesaian++;
                    }
                }
            }
        }

        echo "<br><strong>Jumlah penyelesaian: $jumlah_penyelesaian</strong>";
        ?>

    </body>
</html>

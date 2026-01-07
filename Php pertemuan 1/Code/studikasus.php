<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Studi Kasus Penjumlahan</title>
</head>
<body>

<h2>Program Penjumlahan Menggunakan PHP</h2>

<?php
    // Membuat variabel
    $a = 1;
    $b = 3;
    $c = 4;

    // Proses penjumlahan
    $hasil = $a + $b + $c;
?>

<p>
    Hasil dari penjumlahan
    <?php echo $a; ?> +
    <?php echo $b; ?> +
    <?php echo $c; ?>
    adalah <b><?php echo $hasil; ?></b>
</p>

</body>
</html>

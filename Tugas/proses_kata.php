<html>
<head>
    <title>Hasil Perhitungan</title>
</head>
<body>
    <?php
    if (isset($_POST['teks'])) {
        $teks = $_POST['teks'];
        $jumlah = strlen($teks);
        echo "Teks yang Anda masukkan: <b>$teks</b><br>";
        echo "Jumlah karakter: <b>$jumlah</b>";
    }
    ?>
</body>
</html>
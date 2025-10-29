<html>
<head>
    <title>Kalkulator Sederhana</title>
</head>
<body>
    <h2>Kalkulator Sederhana</h2>

    <form method="post" action="">
        Bilangan 1: <input type="number" name="bil1" required><br><br>
        Bilangan 2: <input type="number" name="bil2" required><br><br>

        <input type="submit" name="tambah" value="Penjumlahan">
        <input type="submit" name="kurang" value="Pengurangan">
        <input type="submit" name="kali" value="Perkalian">
        <input type="submit" name="bagi" value="Pembagian">
    </form>

    <h3>Hasil perhitungan:</h3>

    <?php
    function tambah($a, $b) {
        return $a + $b;
    }
    function kurang($a, $b) {
        return $a - $b;
    }
    function kali($a, $b) {
        return $a * $b;
    }
    function bagi($a, $b) {
        return $b != 0 ? $a / $b : "Tidak bisa dibagi 0!";
    }

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $bil1 = $_POST['bil1'];
        $bil2 = $_POST['bil2'];

        if (isset($_POST['tambah'])) {
            echo tambah($bil1, $bil2);
        } elseif (isset($_POST['kurang'])) {
            echo kurang($bil1, $bil2);
        } elseif (isset($_POST['kali'])) {
            echo kali($bil1, $bil2);
        } elseif (isset($_POST['bagi'])) {
            echo bagi($bil1, $bil2);
        }
    }
    ?>
</body>
</html>
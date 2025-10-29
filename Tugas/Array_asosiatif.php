<html>
<head>
    <title>Data Kontak</title>
</head>
<body>
    <h2>Informasi Kontak</h2>
    <?php
    $kontak = array(
        "Nama" => "Mustamin",
        "Email" => "Mustaminn00@gmail.com",
        "Telepon" => "082182779973"
    );

    foreach ($kontak as $key => $value) {
        echo "$key: <b>$value</b><br>";
    }
    ?>
</body>
</html>

<?php
require_once 'Kucing.php';
require_once 'Anjing.php';

$kucing = new Kucing();
$kucing->setNama("Mochi");
$kucing->setUmur(2);

$anjing = new Anjing();
$anjing->setNama("Bruno");
$anjing->setUmur(3);
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>tugas 7 Data hewan</title>
</head>

<body>
  <h2>Data Hewan</h2>

  <h3>1. Data Kucing</h3>
  <ul>
    <li><strong>Nama:</strong> <?php print $kucing->getNama(); ?></li>
    <li><strong>Umur:</strong> <?php print $kucing->getUmur(); ?> tahun</li>
    <li><strong>Jenis:</strong> Kucing</li>
    <li><strong>Suara:</strong> <?php print $kucing->getSuara(); ?></li>
  </ul>

  <h3>2. Data Anjing</h3>
  <ul>
    <li><strong>Nama:</strong> <?php print $anjing->getNama(); ?></li>
    <li><strong>Umur:</strong> <?php print $anjing->getUmur(); ?> tahun</li>
    <li><strong>Jenis:</strong> Anjing</li>
    <li><strong>Suara:</strong> <?php print $anjing->getSuara(); ?></li>
  </ul>
</body>

</html>
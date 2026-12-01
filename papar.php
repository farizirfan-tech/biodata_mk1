<?php
session_start();
?>

<!DOCTYPE html>
<html>
    <head>
        <title>Papar Biodata Pelajar</title>
    </head>
<body>

    <h2>Maklumat Biodata Pelajar</h2>

    <?php
         if(isset($_SESSION['nama']))
    {
        echo "<p><strong>Nama Penuh:</strong> " . $_SESSION['nama'] . "</p>";
        echo "<p><strong>No Matrik:</strong> " . $_SESSION['no_matrik'] . "</p>";
        echo "<p><strong>Program / Kursus:</strong> " . $_SESSION['kursus'] . "</p>";
    }
   
         else
    {
        echo "<p>Tiada data ditemui.</p>";
    }
    ?>

    <br>
        <a href="index.php">Kembali ke Borang</a>

</body>
</html>
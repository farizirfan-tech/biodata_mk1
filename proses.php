<?php

    session_start();

    $_SESSION['nama'] = $_POST['nama'];
    $_SESSION['no_matrik'] = $_POST['no_matrik'];
    $_SESSION['kursus'] = $_POST['kursus'];

    header("Location: papar.php");
    exit();

?>
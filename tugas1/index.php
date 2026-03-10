<?php include 'kalkulasi.php'; ?>
<html>
    <head>
        <title>Konversi Mata Uang</title>
    </head>
    <body>
        <h1>Rp <?= $rp; ?></h1>
        <hr>
        <form action="" method="get">
            <label>Rupiah</label>
            <input type="number" name="Rp">
            <br>
            <input type="submit" value="change">
        </form>
        <h1>$ <?= $dollar; ?></h1>
        <hr>
        <form action="" method="get">
            <label>Dollar</label>
            <input type="number" name="do">
            <br>
            <input type="submit" value="change">
        </form>
        <h1>฿ <?= $baht; ?></h1>
        <form action="" method="get">
            <label>Baht</label>
            <input type="number" name="ba">
            <br>
            <input type="submit" value="change">
        </form>
        <h1>¥ <?= $yen; ?></h1>
        <form action="" method="get">
            <input type="number" name="yen">
            <br>
            <input type="submit" value="change">
        </form>
    </body>
</html>
<?php include 'epicsystem.php'?>
<html>
    <head>
        <title></title>
    </head>
    <body>
        <h1>sisi = <?= cek_data('sisi'); ?></h1>
        <h1>luas = <?= luas_persegi('sisi'); ?></h1>
        <hr>
        <form action="" method="get">
            <label>SISI</label>
            <input type="number" name="sisi">
            <br>
            <input type="submit" value="accumulate">
        </form>
    </body>
</html>
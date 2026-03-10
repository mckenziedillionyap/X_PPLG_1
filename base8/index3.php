<?php include 'epicsystem.php'?>
<html>
    <head>
        <title></title>
    </head>
    <body>
        <h1>alas = <?= cek_data('alas'); ?></h1>
        <h1>tinggi = <?= cek_data('tinggi'); ?></h1>
        <h1>luas = <?= luas_segitiga('alas, tinggi'); ?></h1>
        <hr>
        <form action="" method="get">
            <label>alas</label>
            <input type="number" name="alas">
            <label>tinggi</label>
            <input type="number" name="tinggi">
            <br>
            <input type="submit" value="accumulate">
        </form>
    </body>
</html>
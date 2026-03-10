<?php include 'epicsystem.php'?>
<html>
    <head>
        <title></title>
    </head>
    <body>
        <h1>Jari = <?= cek_data('jari'); ?></h1>
        <h1>luas = <?= luas_lingkaran('jari'); ?></h1>
        <hr>
        <form action="" method="get">
            <label>Jari</label>
            <input type="number" name="jari"> 
            <input type="submit" name="dor" value="rupiah_c">
            <br>
        </form>
    </body>
</html>
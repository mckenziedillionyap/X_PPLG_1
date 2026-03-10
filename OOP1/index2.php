<?php include 'proses.php'; ?>
<html>
    <head> 
        <title>OOP sederhana</title>
    </head>
    <body>
       <h1><?= $cek->tampil_nama("nama"); ?></h1>
       <h1><?= $cek->tampil_umur("umur"); ?></h1>
       <h1><?= $cek->tampil_jenis_kelamin("jenis_kelamin"); ?></h1>
       <hr>
       <form action="" method="get">
        <label>Masukan Nama</label>
        <input type="text" name="nama">

        <label>Masukan Umur</label>
        <input type="text" name="umur">

        <label>Masukan Jenis Kelamin</label>
        <input type="text" name="jenis_kelamin">
        <input type="submit" value="send">
       </form>
        
    </body>
</html>

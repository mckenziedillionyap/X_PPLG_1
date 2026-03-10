<?php include 'db.php' ?>
<html>
    <head>
        <title>
            Ambil data dari DB
        </title>
            <link rel="stylesheet" href="style.css">
    </head>
    <body>
        <h1>daftar guru</h1>
        <a href="tambah.php">tambah guru!!!!!</a>
        <table border=1>
            <tr>
                <th>No</th>
                <th>Nama Guru</th>
                <th>Mata Pelajaran</th>
                <th>Hari</th>
            </tr>
        <?php
        // query = permintaan, kita minta data ke db!!!
        $data = mysqli_query(
            $db,
            "SELECT * FROM jadwal"
        );

        // cara mengambil data sesuai kolom
        foreach ($data as $item){
            ?>
        <tr>
            <td><?= $item['no'] ?></td>
            <td><?= $item['nama_guru'] ?></td>
            <td><?= $item['mata_pelajaran'] ?></td>
            <td><?= $item['hari'] ?></td>
        </tr>
        <?php
        }
        ?>
        </table>

        <hr>
        <h1>daftar teman</h1>
        <a href="tambah_teman.php">Tambah teman</a>
        <!--buat sama speerti diatas tapi yang diambil cuman nama-->
    </body>
<?php

function cek_data($target){
    $target = (int)$target;
    echo $_GET['nama'];
    echo "<br>";    
    if ($target >= 80){
    echo "LULUS!";
    }else{
    echo "TIDAK LULUS!";
    }
}
?>
<html>
    <head>
        <title>USK Pass Text</title>
        <style>
            .bapak{
                display: flex;
            }
            .nama, .nilai, .lulus{
                display: flex;
                gap: 5px;
            }
        </style>
    </head>
    <body>
        <!-- siapkan 2 input, 1. input nama, 2. input nilai, KKTP = 80 atau lebih -->
         <!-- menggunakan function, parameter, return, isset -->


            <h1><?php 
            if(isset($_GET['nama']) && isset($_GET['nilai'])){           
                echo " Nilai kamu adalah " . cek_data($_GET['nilai']);
            }
            else{
                echo "DI ISI DULU BRAH";
            }
            ?></h1>

          <form action="" method="get">
            <div class="bapak">
                <div class="nama">
            <label>Nama Lengkap</label>
            <input type="text" name="nama">
                </div>
                <div class="nilai">
            <label>Nilai</label>
            <input type="number" name="nilai">
                </div> 
                <div class="lulus">
            <input type="submit" value="CEK KELULUSAN">
                </div>
            </div> 
        </form>
    </body>
</html>
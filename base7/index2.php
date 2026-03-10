<?php
function angka(){
    echo 17; //echo itu menampilkan
}
function angka1(){
    return 12; //return itu berisikan 17, jadi angka1 mempunyai angka 17
}

$umur = 17;
if (angka1() >= 17){
    echo "KTP"; 
}else{
    echo "getout";
}

function cek_data($target){
    if(isset($_GET[$target]) == true){
        echo $_GET[$target];
    }else{
        echo "DATANYA MANA?!?!?!";
    }
}
?>
<html>
    <head>
        <title>functionis isset</title>
    </head>
    <body>
        <h1>isset</h1>
        <h3>isset = apakah sudah masuk?</h3>
        <hr>

        <h1><?php cek_data('nama')?></h1>
        <h1><?php cek_data('umur')?></h1>

        <hr>
        <form action="" method="get">
            <label>Nama</label>
            <input type="text" name="nama">
            <label>Umur</label>
            <input type="number" name="umur">
            <input type="submit" value="KIRIM">
        </form>
    </body>
</html>
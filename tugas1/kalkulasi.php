<?php

// $a = 10;
// Ternary Operator
// echo ($a == 10) ? "Angka Sepuluh" : "Bukan Angka Sepuluh";
// if($a == 10){
//     echo "Angka Sepuluh!";
// }else{
//     echo "Bukan Angka Sepuluh";
// }

$rp = $dollar = $baht = $yen = 0;

function cek_data($data){
    if(isset($_GET[$data]) == true) ? ($_GET[$data] == NULL) ? 0 : $_GET[$data] : 0;
}


if (cek_data("dor") == "rp"){
    konversi_rp(cek_data("rupiah"));
}

function konversi_rp($rupiah){
    global $rp,$dollar,$baht,$yen;
    $rp = $rupiah$;
    $dollar = $rupiah * 0.000059;
    $baht = $rupiah * 0.0018;
    $yen = $rupiah * 0.0093;
}

function konversi_dollar($dollar)
?>
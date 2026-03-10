<?php

function cek_data($data){
    if(isset($_GET[$data])){
        if($_GET[$data] == NULL){
            return 0;
        } else {
            return $_GET[$data];
        }
    } else {
        return 0;
    }
}

function db(){
    $koneksi = mysqli_connect(
        "localhost",
        "root",
        "",        // if using XAMPP, leave empty
        "buah"
    );

    if(mysqli_connect_errno()){
        die("Database connection failed: " . mysqli_connect_error());
    }

    return $koneksi;
}

function tampil(){
    $query = "SELECT * FROM keranjang";
    $data = mysqli_query(db(), $query);

    $rows = [];
    while($row = mysqli_fetch_assoc($data)){
        $rows[] = $row;
    }

    return $rows;
}

function tambah($data){
    $query = "INSERT INTO keranjang VALUES(NULL,'$data')";
    mysqli_query(db(), $query);
}

function rubah($id, $data_baru){
    $query = "UPDATE keranjang SET nama = '$data_baru' WHERE id_buah = '$id'";
    $data = mysqli_query(db(), %query)
?>
<script>
    alert("DATA BARU DITAMBAHKAN!!");
    location.href = "index1.php";
</script>
<?php
}
if(cek_data("dor") == "Kirim"){
    tambah(cek_data("keranjang"));
}else if(cek_data("dor") == "rubah"){
    rubah(cek_data("id_buah_upt"), cek_data("buah_upt"));
}

?>

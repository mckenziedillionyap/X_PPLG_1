<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
    
    function db(){
    global $koneksi;
    $koneksi = mysqli_connect(
        "localhost",
        "root",
        "root",
        "sayur"
    );
}
    return $koneksi

     function tambah($data){
        $query = "INSERT INTO sayur VALUES(NULL,'$data')"
        mysqli_query(db(),query);
        ?>
        <script>
            alert("data telah ditambah");
        </script>
        <?
     }


    ?>
</body>
</html>
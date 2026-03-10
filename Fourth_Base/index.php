<?php
include 'connect.php';

$data = mysqli_query(
    $db,
    "SELECT * FROM jadwal"
);

// tipe data list 1 dimensi
$jadwal = [
    "none1",
    "none2",
    "none3",
    "none4",
    "none5"
];

// list multidimnensional!!!!!!!!!!
$buah = [
    ["buah_hijau_0","buah_hijau_1","buah_hijau_2"],
    ["buah_putih_0","buah_putih_1","buah_putih_2"]
];

echo $buah[0][0];
echo "<br>";
echo $buah[0][1];
echo "<br>";
echo $buah[0][2];
echo "<br>";    

for ($a = 0; $a <= 2; $a++){
    echo $a;
    echo "<br>";
}

?>

<html>
<head>
    <title>steal (totally) data from database</title>
</head>
<body>
    

</body>
</html>
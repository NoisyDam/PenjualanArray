<?php
$nama_barang = ["indomie", "Luwak white cofee", "Aqua", "Telur","Teh Pucuk"];
$harga_barang = [3500, 2500, 5000, 2000, 3000];

echo "--SumberMakmurJaya--<br>";
echo "Daftar Pembelian<br><br>";


$beli = [5];
$jumlah = [1];
$total = [7];
$grandtotal = 0;


for ($i = 0; $i < rand(1,5
); $i++) {
    $beli[$i] = $nama_barang[$i];
    $jumlah[$i] = rand(1, 5);
    $total[$i] = $harga_barang[$i] * $jumlah[$i];
    $grandtotal += $total[$i];
}


foreach ($beli as $key => $value) {
    echo "Nama Barang : " . $value . "<br>";
    echo "Harga Barang : " . $harga_barang[$key] . "<br>";
    echo "Jumlah Beli : " . $jumlah[$key] . "<br>";
    echo "Total Harga : " . $total[$key] . "<br><br>";
}


echo "-----------------------------<br>";
echo "Total Belanja : " . $grandtotal;
?>

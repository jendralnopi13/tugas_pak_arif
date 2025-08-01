<?php
$nama_user = "Nopi Oktapia";
$nama_makanan = "Dimsum";
$jumlah = 2;
$harga = 15000;
$ongkir = 5000;
$metode_pembayaran = "GoPay";
$alamat_pengiriman = "Jl. Mawar No. 12";

// Hitung total bayar
$total_bayar = ($harga * $jumlah) + $ongkir;

// Cetak struk
echo "Halo, $nama_user<br>";
echo "Pesanan Anda: $nama_makanan x $jumlah<br>";
echo "Harga per item: Rp$harga<br>";
echo "Ongkir: Rp$ongkir<br>";
echo "Alamat: $alamat_pengiriman<br>";
echo "Metode Pembayaran: $metode_pembayaran<br>";
echo "Total yang harus dibayar: Rp$total_bayar<br>";
?>
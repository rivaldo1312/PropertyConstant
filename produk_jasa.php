<?php

//paggil file PropertyConstant
require_once('./Jasa.php');
require_once('./Qris.php');
require_once('./VirtualAccount.php');

use Pbo\Marketplace\Jasa;
use Pbo\Marketplace\VirtualAccount;
use Pbo\Marketplace\Qris;

$produk = new Jasa();

$produk->setKode("P001")
       ->setNama("Laptop")
       ->setHarga(100000)
       ->setStok(5);

echo "Produk: " . $produk->getNama() . "<br/>";  
echo "Harga: Rp." . $produk->getHarga() . "<br/>";
echo "Stok: " . $produk->getStok() . "<br/>";
echo "Pajak: " . $produk->pajak() . "%";
echo "<br/>";

echo "Total harga setelah pajak: Rp." . $produk->total() . "<br/>";
echo "Metode pembayaran: " . $produk->payment(new VirtualAccount()) . "<br/>";   
echo "Metode pembayaran: " . $produk->payment(new Qris()) . "<br/>";
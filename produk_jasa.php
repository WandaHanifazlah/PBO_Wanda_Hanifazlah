<?php

//panggil file PropertyConstant
require('./jasa.php');
require('./VirtualAccount.php');
require('./Qris.php');

use Pbo\Marketplace\jasa;
use Pbo\Marketplace\VirtualAccount;
use Pbo\Marketplace\Qris;

//object
$produk = new jasa();

$produk->setkode('P0001')
        ->setnama('laptop')
        ->setharga('10000000')
        ->setstok('5');

//hasil
echo "Produk: ". $produk->getnama();
echo "<br/>";

echo "Harga: ". $produk->getharga();
echo "<br/>";

echo "Stok: ". $produk->getstok();
echo "<br/>";

echo "Pajak: ". $produk->pajak() . "%";
echo "<br/>";


echo "Total harga setelah pajak: Rp." . $produk->total();
echo "<br/>";

echo "Metode pembayaran: ". $produk->payment(new VirtualAccount());
echo "<br/>";

echo "Metode pembayaran: ". $produk->payment(new Qris());
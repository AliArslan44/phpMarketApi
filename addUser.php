<?php
header("Content-Type:application/json");
header("Access-Control-Allow-Origin:*");
$connect = mysqli_connect("localhost", "root", "", "market");
/*
urunler
    id
    ad
    fiyat
sepet
    musteri_id
    urun_id
musteriler
    musteri_id
    ad
    soyad
    adres
*/
$request=json_decode(file_get_contents("php://input"),1);

$ad=$request["ad"];
$soyad=$request["soyad"];
$adres=$request["adres"];
echo $ad,$soyad,$adres;
$query="INSERT INTO musteriler (musteri_id,ad,soyad,adres) values (null,'$ad','$soyad','$adres')";
mysqli_query($connect,$query);

/*
istek formatı
{
   "ad":"kemal",
   "soyad":"tatar",
   "adres":"Konya/Eregli"
}

*/ 




?>
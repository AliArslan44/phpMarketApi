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
$fiyat=$request["fiyat"];
$query="INSERT INTO urunler (id,ad,fiyat) values (null,'$ad','$fiyat')";
mysqli_query($connect,$query);


?>
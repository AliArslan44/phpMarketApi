<?php
header("Content-Type:application/json");
header("Access-Control-Allow-Origin:*");
$connect = mysqli_connect("localhost", "root", "", "market");
$request=json_decode(file_get_contents("php://input"),1);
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

$musteri=$request["musteri_id"];
$urun=$request["urun_id"];
$query="INSERT INTO sepet (musteri_id,urun_id) values ('$musteri','$urun')";
$result=mysqli_query($connect,$query);



?>
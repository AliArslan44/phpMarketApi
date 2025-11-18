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
//$request=json_decode(file_get_contents("php://input"),1);
//http://localhost/sunucu/getBasket.php?musteri_id=1 req url
$id=$_GET["musteri_id"];
$query="SELECT * FROM sepet where musteri_id=$id";
$result=mysqli_query($connect,$query);
$data=[];
while($row=mysqli_fetch_array($result)){
$data[]=$row;
}
echo json_encode($data);


?>
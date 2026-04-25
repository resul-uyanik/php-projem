<?php
 //fiyatý 85TL olan ürünün %18 KDV li satýþ fiyatýný hesaplayýnýz?

$fiyat=85;
 
$kdv=$fiyat*18/100;
 
$toplam=$fiyat+$kdv;
 
echo "KDV=".$kdv."TL"."<br>";

echo "Tutar=".$toplam."TL"."<br>";


?>
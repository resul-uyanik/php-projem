
<?php
//1-10 ARASI RASTGELE ÜRETÝLEN SAYININ KARESÝNÝ HESAPLAYAN PROGRAMI FONKSÝYON KULLANARAK YAZINIZ?
function karesi($x)
{
   return $x*$x;
}
$a=rand(1,10);
$sonuc=karesi($a);
echo $a." sayýsýnýn karesi=".$sonuc;
?>
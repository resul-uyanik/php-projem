 <?PHP
//ÖRNEK2:1-100 ARASI RASTGELE ÜRETÝLEN 2 SAYININ ORTALAMASINI HESAPLAYAN PROGRAMI FONKSÝYON KULLANARAK YAZINIZ.
function ortalama($a,$b)
{
return ($a+$b)/2;
}
$a=rand(1,100);
$b=rand(1,100);
echo $a." ve ".$b." sayýlarýnýn ortalamasý=".ortalama($a,$b);
?>
<?php
//ÖRNEK6:Adýnýzý 1-10 arasý rastgele üretilen sayý adedince alt alta yazdýran programý FONKSÝYON kullanarak yazalým?
	function yazdir($t,$ad)
	{
		
		for ($i=1;$i<=$t;$i++)
		{
		echo $i."-".$ad."<BR>";
		}
	}
	$isim="SEYHAN";	
	$t=rand(1,10);
	yazdir($t,$isim);

//ÖRNEK5:1-100 rastgele üretilen 3(ÜÇ) sayýdan hangisinin büyük olduðunu bulan programý FONKSÝYON kullanarak yazalým?

	function buyuksayibul($x,$y)
	{
        if   ($x>$y)
        echo "BÜYÜK SAYI=".$x."<BR>";
        else if ($x<$y)
        echo "BÜYÜK SAYI=".$y."<BR>";
	else
        echo "SAYILAR EÞÝT";	
	}
$A=rand(1,100);
$B=rand(1,100);
buyuksayibul($A,$B);
echo "1.SAYI:".$A."<BR>";
echo "2.SAYI:".$B."<BR>";

?>
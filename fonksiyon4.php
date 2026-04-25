<?php
//ÖRNEK4:1-100 rastgele üretilen 2(iki) sayýdan hangisinin büyük olduðunu bulan programý FONKSÝYON kullanarak yazalým?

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
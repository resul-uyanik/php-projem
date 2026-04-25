<?php
//ÖRNEK4:1-100 rastgele üretilen 2(iki) sayýdan hangisinin büyük olduðunu bulan programý FONKSÝYON kullanarak yazalým?

	function buyuksayibul($x,$y)
	{
        if   ($x>$y)
        echo "BÜYÜK SAYI=".$x;
        else if ($x<$y)
        echo "BÜYÜK SAYI=".$y;
	else
        echo "SAYILAR EÞÝT";	
	}
$A=rand(1,100);
$B=rand(1,100);
echo "1.sayý:".$A;
echo "2.sayý:".$B;

?>
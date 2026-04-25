<?php
$toplam=0;$adet=0;
	while($toplam<1000)
	{
		$x=rand(0,100);
		$adet++;
		$toplam+=$x;
		echo $x."<BR>";
	}
echo $adet."sayi üretildi.<br>";
echo "TOPLAM=".$toplam;
?>
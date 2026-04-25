<?php
$birler=0;$onlar=0;$yuzler=0;$adet=0;$toplam=0;
for($i=100;$i<=999;$i++)
{
	$birler=$i%10;
	$onlar=(($i%100)-$birler)/10;
	$yuzler=($i-$i%100)/100;
	$toplam=$birler+$onlar+$yuzler;
	if($toplam==10)
		{ echo $i."<br>";
		  $adet++;
		}
}
echo $adet."tane sayi kurala uygundur.";
?>

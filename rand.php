<?php
//0-100 aralýðýnda 10 adet sayýyý ekrana yazdýralým VE yanlarýna TEK/ÇÝFT ifadesi eklensin.Toplamý da hesaplayalým ve yazdýralým? ÇÝFTLERÝN ADETÝ ve TEKLERÝN ADETÝ yazdýralým? (FOR)
	$tek=0;
	$cift=0;
	$top=0;
	for($i=1;$i<=10;$i++)
{
	$x=rand(0, 100);
	$top+=$x;
	if($x%2==0)
	{
	$cift++;
	echo $x."-CÝFT"."<br>";
	}
	else
	{
	$tek++;
	echo $x."-TEK"."<br>";	
	}
}
	echo "TOPLAM=".$top."<BR>";
	echo "TEKLERÝN ADEDÝ=".$tek."<BR>";
	echo "CÝFTLERÝN ADEDÝ=".$cift."<BR>";
?>
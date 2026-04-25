<?php
//ÖRNEK3: 1-100 rastgele üretilen sayýnýn  TEK-ÇÝFT kontrolünü yapan programý FONKSÝYON kullanarak yazalým?

	function tekcift($x)
	{
	if ($x%2==0)
	echo $x." sayýsý ÇÝFT";
	else
	echo $x." sayýsý TEK";
	}

$A=rand(1,100);
tekcift($A);
?>
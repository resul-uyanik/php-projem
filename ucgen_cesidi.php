<?php
//üçgenin kenar uzunluklarýna göre çeþidini yazan program?(eþkenar-çeþitkenar-ikizkenar)
$a=4;
$b=4;
$c=4;
if ($a==$b && $b==$c)
echo "EÞKENAR";
else if ($a==$b || $b==$c || $a==$c)
echo "ÝKÝZKENAR";
else if ($a!=$b && $b!=$c && $a!=$c)
echo "ÇEÞÝTKENAR";
?>
 
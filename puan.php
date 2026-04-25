<?php
//ödev:Dönem sonu notuna göre "KALDI"-"GEÇTİ"-"TEŞEKKÜR"-"TAKDİR" durumlarını inceleyen PHP programını yazınız?

$puan=101;
if ($puan<50 && $puan>=0)
echo "kaldı";
else if($puan>=50 && $puan<70)
echo "geçti";
else if($puan>=70 && $puan<85)
echo "teşekkür";
else if ($puan<0 || $puan>100)
echo "HATALI GİRİŞ";
else
echo "takdir";
?>

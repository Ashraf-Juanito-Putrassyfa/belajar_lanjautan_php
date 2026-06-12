<?php
//operator logika and, or, not
//yaitu dan. atau & bukan

$benar = true;
$salah = false;

$hasildan = $benar && $salah;//hasilnya 0 atau nol yaitu false(true jika keduanya benar) 
$hasilatau = $benar || $salah;//hasilnya 1 yaitu true(true salah satu ada yg benar)
$hasilbukan = !$benar; //hasilnya 1 yaitu benar

echo "hasil dan :" . $hasildan . "<br/>";
echo "hasil atau :" . $hasilatau . "<br/>";
echo "hasil bukan :" . $hasilbukan . "<br/>";
?>
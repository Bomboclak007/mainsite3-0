<?php

$arr = [1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12, 13, 14, 15, 16, 17];


$sum_odd = 0;
foreach ($arr as $num) {
    if ($num % 2 != 0) {
        $sum_odd += $num;
    }
}

// Заменяем элементы кратные трем
foreach ($arr as &$num) {
    if ($num % 3 == 0) {
        $num = $sum_odd;
    }
}
unset($num); // раз сылк


echo "Сумма нечетных: $sum_odd\n";
echo "Результат: ";
print_r($arr);
?>
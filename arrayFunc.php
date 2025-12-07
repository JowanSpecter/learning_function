<?php
#1. count()
#ترجع عدد العناصر داخل المصفوفة
$arr = [10, 20, 30];
echo count($arr); 

?>

<?php
#2. array_push()
#إضافة عنصر إلى نهاية المصفوفة

$arr = [1, 2];
array_push($arr, 3);
?>

<?php
#3. array_pop()
#حذف آخر عنصر في المصفوفة
$arr = [1, 2, 3];
array_pop($arr);
?>

<?php
#4. array_shift()
#حذف أول عنصر في المصفوفة
$arr = [1, 2, 3];
array_shift($arr);
?>

<?php
#5. array_unshift()
#إضافة عنصر في بداية المصفوفة
$arr = [2, 3];
array_unshift($arr, 1);
?>

<?php
#6. array_merge()
#دمج مصفوفات
$a = [1, 2];
$b = [3, 4];
$c = array_merge($a, $b);
?>

<?php
#7. in_array()
#التحقق إذا كان عنصر موجود
$arr = ["apple", "banana"];
echo in_array("banana", $arr); 
?>

<?php

#8. array_search()
#البحث عن قيمة وإرجاع موقعها
$arr = ["a", "b", "c"];
echo array_search("b", $arr); 
?>
<?php
#9. array_keys()
#إرجاع جميع المفاتيح
$arr = ["name" => "Raghad", "age" => 20];
print_r(array_keys($arr));

?>

<?php
#10. array_values()
#إرجاع جميع القيم
$arr = ["name" => "Raghad", "age" => 20];
print_r(array_values($arr));
?>

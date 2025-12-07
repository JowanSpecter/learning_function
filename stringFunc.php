<?php

/***********************
 *  دوال النصوص (Strings)
 ***********************/

// 1. حساب طول النص
function textLength($text) {
    return strlen($text);
}
?>
<?php
// 2. عدد الكلمات
function wordCount($text) {
    return str_word_count($text);
}
?>
<?php
// 3. عكس النص
function reverseText($text) {
    return strrev($text);
}
?>

<?php
// 4. تحويل لأحرف كبيرة
function toUpper($text) {
    return strtoupper($text);
}
?>
<?php
// 5. تحويل لأحرف صغيرة
function toLower($text) {
    return strtolower($text);
}
?>
<?php
// 6. أول حرف كبير
function firstUpper($text) {
    return ucfirst($text);
}
?>
<?php
// 7. جعل أول حرف في كل كلمة كبير
function wordsUpper($text) {
    return ucwords($text);
}
?>
<?php
// 8. حذف المسافات من الطرفين
function trimText($text) {
    return trim($text);
}
?>
<?php

// 9. حذف المسافات من البداية
function leftTrim($text) {
    return ltrim($text);
}
?>
<?php
// 10. حذف المسافات من النهاية
function rightTrim($text) {
    return rtrim($text);
}
?>

<?php

// 11. استبدال نص داخل نص
function replaceText($search, $replace, $text) {
    return str_replace($search, $replace, $text);
}
?>
<?php
// 12. إيجاد أول ظهور لنص داخل نص
function findFirst($text, $word) {
    return strpos($text, $word);
}
?>

<?php
// 13. إيجاد آخر ظهور لنص داخل نص
function findLast($text, $word) {
    return strrpos($text, $word);
}
?>

<?php
// 14. قص جزء من النص
function cutText($text, $start, $length) {
    return substr($text, $start, $length);
}
?>

<?php

// 15. تقسيم النص لمصفوفة
function splitText($text, $separator) {
    return explode($separator, $text);
}
?>

<?php
// 16. دمج مصفوفة إلى نص
function joinArray($array, $separator) {
    return implode($separator, $array);
}
?>

